// js/ecommerce-generator.js

$(document).ready(function() {
    console.log("DEBUG: ecommerce-generator.js - Document Ready");

    const $btnGenerate = $('#btn-generate-ecommerce');
    const $optionsForm = $('#ecommerce-options-form');
    const $resultsDiv = $('#ecommerce-results');
    const $btnCopyAll = $('#btn-copy-ecommerce-all');
    const $copyTempTextarea = $('#copy-temp-ecommerce-all');

    // --- Elemen baru untuk deskripsi & harga ---
    const $descriptionCheckbox = $optionsForm.find('input[value="description"]');
    const $descriptionType = $('#description-type');
    const $descriptionAmount = $('#description-amount');
    const $priceCheckbox = $optionsForm.find('input[value="price"]');
    const $priceCurrency = $('#price-currency');
    // --- Akhir elemen baru ---

    // Data Kustom (Kategori, Simbol Mata Uang)
    const categories = ['Elektronik', 'Fashion Pria', 'Fashion Wanita', 'Kebutuhan Rumah', 'Olahraga', 'Otomotif', 'Mainan & Hobi', 'Buku & Alat Tulis', 'Makanan & Minuman'];
    const currencySymbols = {
        'IDR': 'Rp',
        'USD': '$',
        'EUR': '€',
        'GBP': '£'
    };

    // --- Fungsi untuk enable/disable input jumlah deskripsi ---
    function toggleDescriptionAmount() {
        if ($descriptionCheckbox.is(':checked')) {
            $descriptionAmount.prop('disabled', false);
            $descriptionType.prop('disabled', false);
        } else {
            $descriptionAmount.prop('disabled', true);
            $descriptionType.prop('disabled', true);
        }
    }
     // --- Fungsi untuk enable/disable input mata uang ---
     function togglePriceCurrency() {
         if ($priceCheckbox.is(':checked')) {
            $priceCurrency.prop('disabled', false);
         } else {
             $priceCurrency.prop('disabled', true);
         }
     }
    // Panggil saat load & saat checkbox berubah
    toggleDescriptionAmount();
    togglePriceCurrency();
    $descriptionCheckbox.on('change', toggleDescriptionAmount);
    $priceCheckbox.on('change', togglePriceCurrency);
    // --- Akhir fungsi enable/disable ---


    function generateEcommerceData() {
        console.log("DEBUG: generateEcommerceData function called");
        if (typeof window.faker === 'undefined') { /* ... (Error handling faker) ... */ return; }
        const fakerInstance = window.faker;
        fakerInstance.locale = 'en'; // Produk & warna lebih baik 'en'

        // 1. Dapatkan pilihan checkbox
        const selectedFields = $optionsForm.find('input[name="ecommerce_data[]"]:checked').map(function() { return $(this).val(); }).get();
        console.log("DEBUG: Selected ecommerce fields:", selectedFields);
        if (selectedFields.length === 0) { /* ... (Handling no selection) ... */ return; }

        // 2. Generate data
        let generatedData = {};
        let resultHtml = '<ul class="list-group">';
        let copyText = '';

        try {
            selectedFields.forEach(field => {
                let value = '-';
                let label = field;

                switch (field) {
                    case 'productName':
                        label = 'Nama Produk';
                        value = fakerInstance.commerce.productName();
                        break;
                    case 'description':
                        label = 'Deskripsi Produk';
                        const descType = $descriptionType.val();
                        const descAmount = parseInt($descriptionAmount.val(), 10) || 1;
                        if (descType === 'sentences') {
                            value = fakerInstance.lorem.sentences(descAmount);
                        } else if (descType === 'paragraphs') {
                            value = fakerInstance.lorem.paragraphs(descAmount, '\n\n');
                        }
                        break;
                    case 'price':
                        label = 'Harga';
                        const currencyCode = $priceCurrency.val();
                        const symbol = currencySymbols[currencyCode] || currencyCode; // Ambil simbol atau kode
                        // Generate harga sesuai mata uang (contoh rentang IDR vs USD)
                        let minPrice = (currencyCode === 'IDR') ? 10000 : 1;
                        let maxPrice = (currencyCode === 'IDR') ? 5000000 : 1000;
                        let decimals = (currencyCode === 'IDR') ? 0 : 2; // IDR tanpa desimal
                        let priceNum = fakerInstance.commerce.price(minPrice, maxPrice, decimals);
                        // Format IDR dengan pemisah ribuan
                        if (currencyCode === 'IDR') {
                           value = `${symbol} ${parseInt(priceNum).toLocaleString('id-ID')}`;
                        } else {
                           value = `${symbol} ${priceNum}`;
                        }
                        break;
                    case 'size':
                        label = 'Ukuran (PxL cm)';
                        let length = fakerInstance.random.number({ min: 10, max: 200 });
                        let width = fakerInstance.random.number({ min: 10, max: 150 });
                        value = `${length} x ${width} cm`;
                        break;
                    case 'color':
                        label = 'Warna';
                        value = fakerInstance.commerce.color();
                        break;
                    case 'category':
                        label = 'Kategori';
                        value = fakerInstance.random.arrayElement(categories);
                        break;
                }
                generatedData[field] = value;
                resultHtml += `<li class="list-group-item"><strong>${label}:</strong> ${String(value).replace(/\n/g, '<br>')}</li>`;
                copyText += `${label}: ${value}\n`;
            });

            resultHtml += '</ul>';
            $resultsDiv.html(resultHtml);
            $copyTempTextarea.val(copyText.trim());

            console.log("DEBUG: Ecommerce data generated:", generatedData);

        } catch (error) {
            console.error("Error generating ecommerce data:", error);
            $resultsDiv.html('<p class="text-danger">Error during data generation. Check console.</p>');
        }
    }

    // Generate button click
    $btnGenerate.on('click', function() {
        console.log("DEBUG: Generate Ecommerce button clicked!");
        generateEcommerceData();
    });

    // Copy All button click
    $btnCopyAll.on('click', function() {
        // ... (kode copy all sama seperti Tab Company) ...
         const textToCopy = $copyTempTextarea.val();
        if (!textToCopy) return;

        $copyTempTextarea.select();
        try {
            document.execCommand('copy');
            const originalText = $(this).html();
            $(this).html('<span class="fa fa-check"></span> All Copied!');
            setTimeout(() => {
                $(this).html(originalText);
            }, 1500);
        } catch (err) {
            console.error('Gagal menyalin semua data ecommerce: ', err);
             alert('Gagal menyalin semua data.');
        }
        window.getSelection().removeAllRanges();
    });

    // Generate initial data on load
    generateEcommerceData();
});