// js/text-generator.js

$(document).ready(function() {
    // --- Logika khusus untuk Text Generator ---

    // Fungsi untuk generate teks
    function generateText() {
        // Cek dulu apakah Faker sudah dimuat
        if (typeof window.faker === 'undefined') {
            console.error("Faker library not loaded!");
            $('#text-result').val("ERROR: Faker library could not be loaded. Please check the script URL.");
            return; 
        }
        const fakerInstance = window.faker; // Gunakan instance global

        const type = $('#text-type').val();
        const amount = parseInt($('#text-amount').val(), 10);
        let result = '';

        try {
            switch (type) {
                case 'paragraphs':
                    result = fakerInstance.lorem.paragraphs(amount, '\n\n');
                    break;
                case 'sentences':
                    result = fakerInstance.lorem.sentences(amount, ' ');
                    break;
                case 'words':
                    result = fakerInstance.lorem.words(amount);
                    break;
                case 'lines':
                    result = fakerInstance.lorem.lines(amount);
                    break;
                case 'characters':
                    let baseText = fakerInstance.lorem.paragraphs(Math.ceil(amount / 150) || 1);
                    result = baseText.replace(/[\r\n]+/g, ' ').substring(0, amount);
                    break;
            }
        } catch (error) {
            console.error("Error generating text:", error);
            result = "Error during text generation. Check console.";
        }

        $('#text-result').val(result);
    }

    // Event listener untuk form submit
    $('#text-generator-form').on('submit', function(e) {
        e.preventDefault(); // Mencegah reload halaman
        generateText();     // Panggil fungsi generate
    });

    // Event listener untuk tombol Copy
    $('#btn-copy-text').on('click', function() {
        const resultText = $('#text-result');
        resultText.select(); // Pilih teks
        try {
            document.execCommand('copy'); // Copy ke clipboard
            // Feedback visual
            const originalText = $(this).html();
            $(this).html('<span class="fa fa-check"></span> Copied!');
            setTimeout(() => {
                $(this).html(originalText);
            }, 1500);
        } catch (err) {
            console.error('Gagal menyalin teks: ', err);
            // Anda bisa tambahkan alert atau feedback lain di sini
        }
    });

    // Event listener untuk tombol Clear
    $('#btn-clear-text').on('click', function() {
        $('#text-result').val(''); // Kosongkan textarea
    });

    // --- Akhir logika Text Generator ---
});