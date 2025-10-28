// js/image-generator.js

$(document).ready(function() {
    console.log("DEBUG: image-generator.js - Document Ready");

    // --- Form Element Selectors ---
    const $form = $('#image-generator-form');
    const $radioBgType = $('input[name="bg_type"]');
    const $radioTextType = $('input[name="text_type"]');

    // Background Groups & Inputs
    const $bgSolidGroup = $('#bg-solid-group');
    const $bgColorSolid = $('#bg-color-solid');
    const $bgGradientGroup = $('#bg-gradient-group');
    const $bgColorGradient1 = $('#bg-color-gradient1');
    const $bgColorGradient2 = $('#bg-color-gradient2');
    const $gradientDirection = $('input[name="gradient_direction"]');

    // Text Groups & Inputs
    const $textCustomGroup = $('#text-custom-group');
    const $textCustomContent = $('#text-custom-content');
    const $fontOptionsGroup = $('#font-options-group');
    const $fontFamily = $('#font-family');
    const $fontSize = $('#font-size');
    const $fontColor = $('#font-color');

    // Preview & Action Elements
    const $previewContainer = $('#image-preview-container');
    const $previewPlaceholder = $('#preview-placeholder');
    const $previewImage = $('#image-preview');
    const $btnPreview = $('#btn-preview-image');
    const $btnDownload = $('#btn-download-image'); // Submit button
    const $downloadStatus = $('#download-status');

    // --- Event Listeners for UI Toggles ---

    // Toggle Background Options
    $radioBgType.on('change', function() {
        if ($(this).val() === 'solid') {
            $bgSolidGroup.show();
            $bgColorSolid.prop('disabled', false);
            $bgGradientGroup.hide();
            $bgColorGradient1.prop('disabled', true);
            $bgColorGradient2.prop('disabled', true);
            $gradientDirection.prop('disabled', true);
        } else { // Gradient
            $bgSolidGroup.hide();
            $bgColorSolid.prop('disabled', true);
            $bgGradientGroup.show();
            $bgColorGradient1.prop('disabled', false);
            $bgColorGradient2.prop('disabled', false);
            $gradientDirection.prop('disabled', false);
        }
    });

    // Toggle Text & Font Options
    $radioTextType.on('change', function() {
        if ($(this).val() === 'custom') {
            $textCustomGroup.show();
            $textCustomContent.prop('disabled', false);
            $fontOptionsGroup.show();
            $fontFamily.prop('disabled', false);
            $fontSize.prop('disabled', false);
            $fontColor.prop('disabled', false);
        } else { // Size
            $textCustomGroup.hide();
            $textCustomContent.prop('disabled', true);
            $fontOptionsGroup.hide();
            $fontFamily.prop('disabled', true);
            $fontSize.prop('disabled', true);
            $fontColor.prop('disabled', true);
        }
    });

    // --- Preview Button Logic ---
    $btnPreview.on('click', function() {
        console.log("DEBUG: Preview button clicked");
        $previewPlaceholder.text('Generating preview...').show();
        $previewImage.hide().attr('src', ''); // Hide old preview
        $downloadStatus.text(''); // Clear status

        // Serialize form data
        const formData = $form.serialize();
        console.log("DEBUG: Form data for preview:", formData);

        // AJAX request to backend for preview (using GET for simplicity here)
        // We'll create image_preview.php next
        $.ajax({
            url: 'image_preview.php', // Backend script for preview
            method: 'GET',
            data: formData,
            dataType: 'json', // Expect JSON response containing image data/URL
            success: function(response) {
                if (response && response.success && response.imageData) {
                    console.log("DEBUG: Preview generated successfully.");
                    $previewImage.attr('src', response.imageData).show(); // Display image data (e.g., base64)
                    $previewPlaceholder.hide();
                } else {
                    console.error("Preview Error:", response.error || "Invalid response");
                    $previewPlaceholder.text('Error: ' + (response.error || 'Failed to generate preview.')).show();
                     $previewImage.hide();
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error (Preview):", textStatus, errorThrown);
                 $previewPlaceholder.text('Error: Could not connect to server.').show();
                 $previewImage.hide();
            }
        });
    });

    // --- Download Button / Form Submit Logic ---
    $form.on('submit', function(e) {
        e.preventDefault(); // Prevent default form submission for now
        console.log("DEBUG: Download/Submit button clicked");
        $downloadStatus.text('Generating image for download...').removeClass('text-danger').addClass('text-info');

        // We will make the form submit directly to a PHP script
        // that forces download. Let's set the action and method here.
        $form.attr('action', 'image_download.php'); // Backend script for download
        $form.attr('method', 'POST'); // Use POST for potentially larger data

        // Optionally, add a slight delay or check preview first
        // For now, let's just submit the form.
        // The browser will handle the download initiated by the PHP script.
        this.submit(); // Submit the form programmatically

        // We can't easily detect when download starts/finishes via JS this way.
        // Clear status after a delay.
        setTimeout(() => {
             $downloadStatus.text('').removeClass('text-info');
        }, 5000); // Clear after 5 seconds
    });

    // Initial state trigger
    $radioBgType.filter(':checked').trigger('change');
    $radioTextType.filter(':checked').trigger('change');

}); // End document ready