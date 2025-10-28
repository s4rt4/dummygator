// js/username-generator.js

$(document).ready(function() {
    console.log("DEBUG: username-generator.js - Document Ready");

    // UI Element Selectors
    const $btnGenerate = $('#btn-generate-username');
    const $btnCopyAll = $('#btn-copy-username-all');
    const $resultsList = $('#username-results'); // Target the UL
    const $copyTempInput = $('#copy-temp-username');
    const $copyTempTextarea = $('#copy-temp-username-all');

    // Span Selectors (cached for performance)
    const $fullNameSpan = $('#username-fullname');
    const $unameSpan = $('#username-uname');
    const $emailSpan = $('#username-email');
    const $passwordSpan = $('#username-password');
    const $hintSpan = $('#username-hint');

    function generateUsernameData() {
        console.log("DEBUG: generateUsernameData function called");
        if (typeof window.faker === 'undefined') {
            console.error("Faker library not loaded!");
            $resultsList.html('<li class="list-group-item text-danger">ERROR: Faker library not loaded.</li>');
            return;
        }
        const fakerInstance = window.faker;
        fakerInstance.locale = 'en'; // Use 'en' for consistency

        try {
            // Generate data
            const firstName = fakerInstance.name.firstName();
            const lastName = fakerInstance.name.lastName();
            const fullName = `${firstName} ${lastName}`;
            const username = fakerInstance.internet.userName(firstName, lastName); // Generate username based on name
            const email = fakerInstance.internet.email(firstName, lastName);
            const password = fakerInstance.internet.password(10, true); // 10 chars, memorable=true
            const hint = fakerInstance.lorem.word(); // Simple hint: a random word

            // Update UI
            $fullNameSpan.text(fullName);
            $unameSpan.text(username);
            $emailSpan.text(email);
            $passwordSpan.text(password);
            $hintSpan.text(hint);

            // Prepare text for Copy All
            const copyAllText = `Full Name: ${fullName}\nUsername: ${username}\nEmail: ${email}\nPassword: ${password}\nPassword Hint: ${hint}`;
            $copyTempTextarea.val(copyAllText);

            console.log("DEBUG: Username data generated");

        } catch (error) {
            console.error("Error generating username data:", error);
            $resultsList.html('<li class="list-group-item text-danger">Error during data generation. Check console.</li>');
        }
    }

    // Generate button click
    $btnGenerate.on('click', function() {
        console.log("DEBUG: Generate Account Details button clicked!");
        generateUsernameData();
    });

    // Individual copy button click handler
    $resultsList.on('click', '.btn-copy-username', function() {
        const targetId = $(this).data('target');
        const textToCopy = $('#' + targetId).text();
        console.log(`DEBUG: Copying text from #${targetId}: ${textToCopy}`);

        if (!textToCopy || textToCopy === '-') return;

        $copyTempInput.val(textToCopy).select(); // Use hidden input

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
        $copyTempInput.val(''); // Clear hidden input
        window.getSelection().removeAllRanges(); // Deselect
    });

    // Copy All button click
    $btnCopyAll.on('click', function() {
        const textToCopy = $copyTempTextarea.val();
        if (!textToCopy) return;

        $copyTempTextarea.select();
        try {
            document.execCommand('copy');
            // Feedback
            const originalText = $(this).html();
            $(this).html('<span class="fa fa-check"></span> All Copied!');
            setTimeout(() => {
                $(this).html(originalText);
            }, 1500);
        } catch (err) {
            console.error('Gagal menyalin semua data username: ', err);
             alert('Gagal menyalin semua data.');
        }
        window.getSelection().removeAllRanges(); // Deselect
    });


    // Generate initial data on load
    generateUsernameData();

});