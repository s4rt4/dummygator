<?php
// image_preview.php

// --- Temporarily suppress notices/warnings (REMOVE FOR PRODUCTION) ---
error_reporting(0);
@ini_set('display_errors', 0);

// --- Helper function to convert hex color to RGB array ---
function hex2rgb($hex) {
    $hex = ltrim($hex, '#');
    if (strlen($hex) == 3) { $r = hexdec(substr($hex,0,1).substr($hex,0,1)); $g = hexdec(substr($hex,1,1).substr($hex,1,1)); $b = hexdec(substr($hex,2,1).substr($hex,2,1)); }
    else { $r = hexdec(substr($hex,0,2)); $g = hexdec(substr($hex,2,2)); $b = hexdec(substr($hex,4,2)); }
    return ['r'=>$r, 'g'=>$g, 'b'=>$b];
}

// --- Get and Validate Parameters ---
$width = filter_input(INPUT_GET, 'width', FILTER_VALIDATE_INT, ['options' => ['default' => 300, 'min_range' => 10, 'max_range' => 2000]]);
$height = filter_input(INPUT_GET, 'height', FILTER_VALIDATE_INT, ['options' => ['default' => 200, 'min_range' => 10, 'max_range' => 2000]]);
$format = filter_input(INPUT_GET, 'format', FILTER_SANITIZE_STRING) ?: 'png';
$bg_type = filter_input(INPUT_GET, 'bg_type', FILTER_SANITIZE_STRING) ?: 'solid';
$bg_color1_hex = filter_input(INPUT_GET, 'bg_color1', FILTER_SANITIZE_STRING) ?: '#CCCCCC';
$bg_color2_hex = filter_input(INPUT_GET, 'bg_color2', FILTER_SANITIZE_STRING) ?: '#AAAAAA';
$bg_color3_hex = filter_input(INPUT_GET, 'bg_color3', FILTER_SANITIZE_STRING) ?: '#DDDDDD';
$gradient_direction = filter_input(INPUT_GET, 'gradient_direction', FILTER_SANITIZE_STRING) ?: 'horizontal';
$text_type = filter_input(INPUT_GET, 'text_type', FILTER_SANITIZE_STRING) ?: 'size';
$text_content_custom = filter_input(INPUT_GET, 'text_content', FILTER_SANITIZE_STRING) ?: '';
$font_family_key = filter_input(INPUT_GET, 'font_family', FILTER_SANITIZE_STRING) ?: 'roboto'; // Default to roboto
$font_size = filter_input(INPUT_GET, 'font_size', FILTER_VALIDATE_INT, ['options' => ['default' => 48, 'min_range' => 8, 'max_range' => 500]]);
$font_color_hex = filter_input(INPUT_GET, 'font_color', FILTER_SANITIZE_STRING) ?: '#333333';

// Basic validation check
if (!$width || !$height) {
    if (!headers_sent()) { header('Content-Type: application/json'); }
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid width or height.']);
    exit;
}

// --- Image Generation Logic using GD ---
$response = [];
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
        if ($gradient_direction === 'vertical') {
            for ($y = 0; $y < $height; $y++) { $ratio = $y / ($height - 1); $r = floor($bg_col1_rgb['r'] * (1 - $ratio) + $bg_col2_rgb['r'] * $ratio); $g = floor($bg_col1_rgb['g'] * (1 - $ratio) + $bg_col2_rgb['g'] * $ratio); $b = floor($bg_col1_rgb['b'] * (1 - $ratio) + $bg_col2_rgb['b'] * $ratio); $color = imagecolorallocate($image, $r, $g, $b); imageline($image, 0, $y, $width, $y, $color); }
        } else { // Horizontal (default)
             for ($x = 0; $x < $width; $x++) { $ratio = $x / ($width - 1); $r = floor($bg_col1_rgb['r'] * (1 - $ratio) + $bg_col2_rgb['r'] * $ratio); $g = floor($bg_col1_rgb['g'] * (1 - $ratio) + $bg_col2_rgb['g'] * $ratio); $b = floor($bg_col1_rgb['b'] * (1 - $ratio) + $bg_col2_rgb['b'] * $ratio); $color = imagecolorallocate($image, $r, $g, $b); imageline($image, $x, 0, $x, $height, $color); }
        }
    }

    // Prepare Text
    $text_to_draw = ($text_type === 'custom') ? ($text_content_custom ?: "{$width}x{$height}") : "{$width} x {$height}";

    // --- Font Selection & Drawing using TrueType (imagettftext) ---

    // 1. Map font key from form to actual font file path
    $fontDir = __DIR__ . '/fonts/'; // Font directory relative to this PHP script
    $fontFiles = [
        // Map HTML 'value' to your actual .ttf filename
        'arial'     => $fontDir . 'Roboto-Regular.ttf', // Fallback Arial ke Roboto
        'verdana'   => $fontDir . 'verdana.ttf',
        'tahoma'    => $fontDir . 'Roboto-Regular.ttf', // Fallback Tahoma ke Roboto
        'times'     => $fontDir . 'times.ttf',          // Times New Roman
        'georgia'   => $fontDir . 'Cinzel-Regular.ttf', // Fallback Georgia ke Cinzel
        'monospace' => $fontDir . 'Montserrat-Regular.ttf', // Fallback Monospace ke Montserrat
        // Your specific fonts (ensure HTML <option value="..."> matches keys here)
        'bebasneue' => $fontDir . 'BebasNeue Regular.ttf',
        'cinzel'    => $fontDir . 'Cinzel-Regular.ttf',
        'montserrat'=> $fontDir . 'Montserrat-Regular.ttf',
        'poppins'   => $fontDir . 'Poppins-Regular.ttf',
        'roboto'    => $fontDir . 'Roboto-Regular.ttf',
    ];

    // Determine the font file to use, fallback to Roboto
    $defaultFont = $fontDir . 'Roboto-Regular.ttf'; // Set Roboto as the primary default
    $font_file = $fontFiles[$font_family_key] ?? $defaultFont;

    // Double-check if the selected or default font file exists
    if (!file_exists($font_file)) {
        error_log("Font file specified ('" . ($fontFiles[$font_family_key] ?? 'N/A') . "') not found for key '" . $font_family_key . "'. Falling back to default.");
        $font_file = $defaultFont; // Fallback to Roboto again

        // If even the default doesn't exist, use built-in GD font
        if (!file_exists($font_file)) {
            error_log("Default font file not found: " . $defaultFont);
            $font_gd = 5;
            $text_width = imagefontwidth($font_gd) * strlen($text_to_draw);
            $text_height = imagefontheight($font_gd);
            $x = ($width - $text_width) / 2;
            $y = ($height - $text_height) / 2;
            imagestring($image, $font_gd, $x, $y, $text_to_draw . ' (FONT ERR)', $font_color);
            $font_file = null; // Mark that TTF was not used
        }
    }

    // 2. If a valid font file was found, use imagettftext
    if ($font_file) {
        try {
            // Calculate bounding box
            $bbox = imagettfbbox($font_size, 0, $font_file, $text_to_draw);
            if ($bbox === false) { throw new Exception("Could not get bounding box for font: " . $font_file); }

            // Calculate text width and height
            $text_width_ttf = $bbox[2] - $bbox[0];
            $text_height_ttf = $bbox[1] - $bbox[7];

            // Calculate coordinates for centering
            $x_ttf = ($width - $text_width_ttf) / 2;
            $y_ttf = ($height + $text_height_ttf) / 2;

            // Draw text
            imagettftext($image, $font_size, 0, $x_ttf, $y_ttf, $font_color, $font_file, $text_to_draw);
            error_log("Preview used font: " . $font_file); // Debug log

        } catch (Exception $fontError) {
             // Handle specific TTF errors
             error_log("imagettftext error: " . $fontError->getMessage() . " with font: " . $font_file);
             // Fallback to imagestring
             $font_gd = 5;
             $text_width = imagefontwidth($font_gd) * strlen($text_to_draw);
             $text_height = imagefontheight($font_gd);
             $x = ($width - $text_width) / 2;
             $y = ($height - $text_height) / 2;
             imagestring($image, $font_gd, $x, $y, $text_to_draw . ' (TTF ERR)', $font_color);
        }
    }
    // --- End Font Selection ---

    // --- Output Buffering ---
    if (ob_get_level() > 0) { ob_end_clean(); } // Clean existing buffers
    ob_start();
    switch (strtolower($format)) {
        case 'jpeg': case 'jpg':
            imagejpeg($image); $mime = 'image/jpeg'; break;
        case 'webp':
            if (function_exists('imagewebp')) { imagewebp($image); $mime = 'image/webp'; }
            else { imagepng($image); $mime = 'image/png'; } // Fallback
            break;
        case 'png': default:
            imagepng($image); $mime = 'image/png'; break;
    }
    $imageData = ob_get_contents();
    ob_end_clean();

    imagedestroy($image);

    $imageBase64 = 'data:' . $mime . ';base64,' . base64_encode($imageData);

    // Prepare JSON Response
    $response = [
        'success' => true,
        'imageData' => $imageBase64,
        'message' => 'Preview generated successfully.'
    ];

} catch (Exception $e) {
    if (ob_get_level() > 0) { ob_end_clean(); } // Clean buffer on error
    $response = [
        'success' => false,
        'error' => 'Image generation failed: ' . $e->getMessage()
    ];
    http_response_code(500);
}

// Send JSON Response
if (!headers_sent()) { header('Content-Type: application/json'); }
echo json_encode($response);
exit;

?>