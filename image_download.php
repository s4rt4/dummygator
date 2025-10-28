<?php
// image_download.php

// --- Temporarily suppress notices/warnings (REMOVE FOR PRODUCTION) ---
error_reporting(0);
@ini_set('display_errors', 0);

// --- Helper function hex2rgb (Same as preview) ---
function hex2rgb($hex) {
    $hex = ltrim($hex, '#');
    if (strlen($hex) == 3) { $r = hexdec(substr($hex,0,1).substr($hex,0,1)); $g = hexdec(substr($hex,1,1).substr($hex,1,1)); $b = hexdec(substr($hex,2,1).substr($hex,2,1)); }
    else { $r = hexdec(substr($hex,0,2)); $g = hexdec(substr($hex,2,2)); $b = hexdec(substr($hex,4,2)); }
    return ['r'=>$r, 'g'=>$g, 'b'=>$b];
}

// --- Get and Validate Parameters (Use INPUT_POST) ---
$width = filter_input(INPUT_POST, 'width', FILTER_VALIDATE_INT, ['options' => ['default' => 300, 'min_range' => 10, 'max_range' => 2000]]);
$height = filter_input(INPUT_POST, 'height', FILTER_VALIDATE_INT, ['options' => ['default' => 200, 'min_range' => 10, 'max_range' => 2000]]);
$format = filter_input(INPUT_POST, 'format', FILTER_SANITIZE_STRING) ?: 'png';
$bg_type = filter_input(INPUT_POST, 'bg_type', FILTER_SANITIZE_STRING) ?: 'solid';
$bg_color1_hex = filter_input(INPUT_POST, 'bg_color1', FILTER_SANITIZE_STRING) ?: '#CCCCCC';
$bg_color2_hex = filter_input(INPUT_POST, 'bg_color2', FILTER_SANITIZE_STRING) ?: '#AAAAAA';
$bg_color3_hex = filter_input(INPUT_POST, 'bg_color3', FILTER_SANITIZE_STRING) ?: '#DDDDDD';
$gradient_direction = filter_input(INPUT_POST, 'gradient_direction', FILTER_SANITIZE_STRING) ?: 'horizontal';
$text_type = filter_input(INPUT_POST, 'text_type', FILTER_SANITIZE_STRING) ?: 'size';
$text_content_custom = filter_input(INPUT_POST, 'text_content', FILTER_SANITIZE_STRING) ?: '';
$font_family_key = filter_input(INPUT_POST, 'font_family', FILTER_SANITIZE_STRING) ?: 'roboto'; // Default to roboto
$font_size = filter_input(INPUT_POST, 'font_size', FILTER_VALIDATE_INT, ['options' => ['default' => 48, 'min_range' => 8, 'max_range' => 500]]);
$font_color_hex = filter_input(INPUT_POST, 'font_color', FILTER_SANITIZE_STRING) ?: '#333333';

// Basic validation check
if (!$width || !$height) {
    header("HTTP/1.1 400 Bad Request");
    echo "Error: Invalid width or height provided.";
    exit;
}

// --- Image Generation Logic using GD ---
try {
    $image = imagecreatetruecolor($width, $height);
    if (!$image) throw new Exception('Cannot Initialize new GD image stream');

    // Allocate Colors
    $bg_col1_rgb = hex2rgb($bg_type === 'solid' ? $bg_color1_hex : $bg_color2_hex);
    $bg_color1 = imagecolorallocate($image, $bg_col1_rgb['r'], $bg_col1_rgb['g'], $bg_col1_rgb['b']);
    $bg_col2_rgb = hex2rgb($bg_color3_hex);
    $bg_color2 = imagecolorallocate($image, $bg_col2_rgb['r'], $bg_col2_rgb['g'], $bg_col2_rgb['b']);
    $font_col_rgb = hex2rgb($font_color_hex);
    $font_color = imagecolorallocate($image, $font_col_rgb['r'], $font_col_rgb['g'], $font_col_rgb['b']);

    // Draw Background
    if ($bg_type === 'solid') {
        imagefill($image, 0, 0, $bg_color1);
    } else { // Gradient
         if ($gradient_direction === 'vertical') { /* ... (vertical gradient logic) ... */
             for ($y = 0; $y < $height; $y++) { $ratio = $y / ($height - 1); $r = floor($bg_col1_rgb['r'] * (1 - $ratio) + $bg_col2_rgb['r'] * $ratio); $g = floor($bg_col1_rgb['g'] * (1 - $ratio) + $bg_col2_rgb['g'] * $ratio); $b = floor($bg_col1_rgb['b'] * (1 - $ratio) + $bg_col2_rgb['b'] * $ratio); $color = imagecolorallocate($image, $r, $g, $b); imageline($image, 0, $y, $width, $y, $color); }
         } else { /* ... (horizontal gradient logic) ... */
             for ($x = 0; $x < $width; $x++) { $ratio = $x / ($width - 1); $r = floor($bg_col1_rgb['r'] * (1 - $ratio) + $bg_col2_rgb['r'] * $ratio); $g = floor($bg_col1_rgb['g'] * (1 - $ratio) + $bg_col2_rgb['g'] * $ratio); $b = floor($bg_col1_rgb['b'] * (1 - $ratio) + $bg_col2_rgb['b'] * $ratio); $color = imagecolorallocate($image, $r, $g, $b); imageline($image, $x, 0, $x, $height, $color); }
         }
    }

    // Prepare Text
    $text_to_draw = ($text_type === 'custom') ? ($text_content_custom ?: "{$width}x{$height}") : "{$width} x {$height}";

    // --- Font Selection & Drawing using TrueType (imagettftext) ---
    // 1. Map font key from form to actual font file path
    $fontDir = __DIR__ . '/fonts/'; // Font directory relative to this PHP script
    $fontFiles = [
        'arial'     => $fontDir . 'Roboto-Regular.ttf',
        'verdana'   => $fontDir . 'verdana.ttf',
        'tahoma'    => $fontDir . 'Roboto-Regular.ttf',
        'times'     => $fontDir . 'times.ttf',
        'georgia'   => $fontDir . 'Cinzel-Regular.ttf',
        'monospace' => $fontDir . 'Montserrat-Regular.ttf',
        'bebasneue' => $fontDir . 'BebasNeue Regular.ttf', // Ensure filename matches
        'cinzel'    => $fontDir . 'Cinzel-Regular.ttf',
        'montserrat'=> $fontDir . 'Montserrat-Regular.ttf',
        'poppins'   => $fontDir . 'Poppins-Regular.ttf',
        'roboto'    => $fontDir . 'Roboto-Regular.ttf',
    ];

    // Determine font file, fallback to Roboto
    $defaultFont = $fontDir . 'Roboto-Regular.ttf';
    $font_file = $fontFiles[$font_family_key] ?? $defaultFont;

    // Check existence and fallback
    if (!file_exists($font_file)) {
        error_log("[Download] Font file specified ('" . ($fontFiles[$font_family_key] ?? 'N/A') . "') not found for key '" . $font_family_key . "'. Falling back.");
        $font_file = $defaultFont;
        if (!file_exists($font_file)) {
            error_log("[Download] Default font file not found: " . $defaultFont);
            $font_gd = 5;
            $text_width = imagefontwidth($font_gd) * strlen($text_to_draw);
            $text_height = imagefontheight($font_gd);
            $x = ($width - $text_width) / 2;
            $y = ($height - $text_height) / 2;
            imagestring($image, $font_gd, $x, $y, $text_to_draw . ' (FONT ERR)', $font_color);
            $font_file = null;
        }
    }

    // 2. If valid font file, use imagettftext
    if ($font_file) {
        try {
            $bbox = imagettfbbox($font_size, 0, $font_file, $text_to_draw);
            if ($bbox === false) { throw new Exception("Could not get bounding box for font: " . $font_file); }
            $text_width_ttf = $bbox[2] - $bbox[0];
            $text_height_ttf = $bbox[1] - $bbox[7];
            $x_ttf = ($width - $text_width_ttf) / 2;
            $y_ttf = ($height + $text_height_ttf) / 2;
            imagettftext($image, $font_size, 0, $x_ttf, $y_ttf, $font_color, $font_file, $text_to_draw);
        } catch (Exception $fontError) {
             error_log("[Download] imagettftext error: " . $fontError->getMessage() . " with font: " . $font_file);
             $font_gd = 5;
             $text_width = imagefontwidth($font_gd) * strlen($text_to_draw);
             $text_height = imagefontheight($font_gd);
             $x = ($width - $text_width) / 2;
             $y = ($height - $text_height) / 2;
             imagestring($image, $font_gd, $x, $y, $text_to_draw . ' (TTF ERR)', $font_color);
        }
    }
    // --- End Font Selection ---

    // --- Output Image with Download Headers ---
    $filename = "placeholder_{$width}x{$height}_" . time();
    $mime = '';
    $output_format = strtolower($format); // Use lowercase format for consistency

    // Determine mime type and extension
    switch ($output_format) {
        case 'jpeg':
        case 'jpg':
            $mime = 'image/jpeg';
            $filename .= '.jpg';
            break;
        case 'webp':
            if (function_exists('imagewebp')) {
                $mime = 'image/webp';
                $filename .= '.webp';
            } else { // Fallback to PNG
                $mime = 'image/png';
                $filename .= '.png';
                $output_format = 'png'; // Ensure GD outputs PNG
            }
            break;
        case 'png':
        default:
            $mime = 'image/png';
            $filename .= '.png';
            $output_format = 'png'; // Ensure default is PNG
            break;
    }

    // Send headers BEFORE any output
    header('Content-Type: ' . $mime);
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    // Prevent caching
    header('Pragma: public');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Cache-Control: private', false);


    // Output image data directly to browser
    switch ($output_format) {
        case 'jpeg':
        case 'jpg':
            imagejpeg($image);
            break;
        case 'webp':
            imagewebp($image);
            break;
        case 'png':
        default:
             imagepng($image);
            break;
    }

    // Free Memory
    imagedestroy($image);
    exit; // Stop script execution

} catch (Exception $e) {
    // Handle errors (send simple error message)
    header("HTTP/1.1 500 Internal Server Error");
    echo 'Image generation failed: ' . $e->getMessage();
    exit;
}

?>