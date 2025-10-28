// js/location-generator.js

$(document).ready(function() {
    console.log("DEBUG: location-generator.js - Document Ready");

    const $btnGenerate = $('#btn-generate-location');
    const $streetSpan = $('#location-street');
    const $citySpan = $('#location-city');
    const $stateSpan = $('#location-state');
    const $zipSpan = $('#location-zip');
    const $countrySpan = $('#location-country');
    const $copyTempInput = $('#copy-temp-location');

    function generateLocationData() {
        console.log("DEBUG: generateLocationData function called");
        if (typeof window.faker === 'undefined') {
            console.error("Faker library not loaded!");
            return;
        }
        const fakerInstance = window.faker;
        fakerInstance.locale = 'en_US'; // Use a specific locale with rich address data

        try {
            const street = fakerInstance.address.streetAddress();
            const city = fakerInstance.address.city();
            const state = fakerInstance.address.state();
            const zip = fakerInstance.address.zipCode();
            const country = fakerInstance.address.country();

            $streetSpan.text(street);
            $citySpan.text(city);
            $stateSpan.text(state);
            $zipSpan.text(zip);
            $countrySpan.text(country);

            console.log("DEBUG: Location data generated");

        } catch (error) {
            console.error("Error generating location data:", error);
        }
    }

    // Generate button click
    $btnGenerate.on('click', function() {
        console.log("DEBUG: Generate Location button clicked!");
        generateLocationData();
    });

    // Universal copy button click handler for this tab
    $('.list-group').on('click', '.btn-copy[data-target^="location-"]', function() { // More specific selector
        const targetId = $(this).data('target');
        const textToCopy = $('#' + targetId).text();
        console.log(`DEBUG: Copying text from #${targetId}: ${textToCopy}`);

        if (!textToCopy || textToCopy === '-') return;

        $copyTempInput.val(textToCopy).select();

        try {
            document.execCommand('copy');
            // Feedback
            const originalIcon = $(this).html();
            $(this).html('<span class="fa fa-check"></span>');
            setTimeout(() => {
                $(this).html(originalIcon);
            }, 1500);
        } catch (err) {
            console.error(`Gagal menyalin ${targetId}: `, err);
        }
        $copyTempInput.val('');
        window.getSelection().removeAllRanges();
    });

    // Generate initial data on load
    generateLocationData();

});