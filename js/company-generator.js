// js/company-generator.js

$(document).ready(function() {
    console.log("DEBUG: company-generator.js - Document Ready");

    const $btnGenerate = $('#btn-generate-company');
    const $optionsForm = $('#company-options-form');
    const $resultsDiv = $('#company-results');
    const $btnCopyAll = $('#btn-copy-company-all');
    const $copyTempTextarea = $('#copy-temp-company-all');

    // --- Elemen baru untuk deskripsi ---
    const $catchPhraseCheckbox = $optionsForm.find('input[value="catchPhrase"]');
    const $catchPhraseType = $('#catchphrase-type');
    const $catchPhraseAmount = $('#catchphrase-amount');
    // --- Akhir elemen baru ---

    const industries = ['Teknologi Informasi', 'Keuangan', 'Manufaktur', 'Pendidikan', 'Kesehatan', 'Retail', 'Konstruksi', 'Transportasi', 'Pariwisata', 'Konsultasi'];
    const regNumberFormats = ['PT-######', 'CV-#####', 'UD-####', 'SIUP-#######']; 

    // --- Fungsi untuk enable/disable input jumlah deskripsi ---
    function toggleCatchPhraseAmount() {
        const type = $catchPhraseType.val();
        // Aktifkan input jumlah jika tipe bukan 'single' DAN checkbox dicentang
        if (type !== 'single' && $catchPhraseCheckbox.is(':checked')) {
            $catchPhraseAmount.prop('disabled', false);
        } else {
            $catchPhraseAmount.prop('disabled', true);
        }
    }
    // Panggil saat load & saat select/checkbox berubah
    toggleCatchPhraseAmount(); 
    $catchPhraseType.on('change', toggleCatchPhraseAmount);
    $catchPhraseCheckbox.on('change', toggleCatchPhraseAmount);
    // --- Akhir fungsi enable/disable ---


    function generateCompanyData() {
        console.log("DEBUG: generateCompanyData function called");
        if (typeof window.faker === 'undefined') { /* ... (Error handling faker) ... */ return; }
        const fakerInstance = window.faker;
        fakerInstance.locale = 'en'; 

        const selectedFields = $optionsForm.find('input[name="company_data[]"]:checked').map(function() { return $(this).val(); }).get();
        console.log("DEBUG: Selected company fields:", selectedFields);
        if (selectedFields.length === 0) { /* ... (Handling no selection) ... */ return; }

        let generatedData = {};
        let resultHtml = '<ul class="list-group">';
        let copyText = '';
        let companyDomain = ''; 

        try {
            if (selectedFields.includes('companyName')) {
                 generatedData['companyName'] = fakerInstance.company.companyName();
                 companyDomain = fakerInstance.internet.domainName(); 
            } else {
                 companyDomain = fakerInstance.internet.domainName();
            }

            selectedFields.forEach(field => {
                let value = '-';
                let label = field;

                switch (field) {
                    case 'companyName': /* ... (sama seperti sebelumnya) ... */ value = generatedData['companyName']; break;
                    case 'industry': /* ... (sama seperti sebelumnya) ... */ value = fakerInstance.random.arrayElement(industries); break;
                    
                    // --- Logika Deskripsi Singkat Diperbarui ---
                    case 'catchPhrase':
                        label = 'Deskripsi Singkat';
                        const cpType = $catchPhraseType.val();
                        const cpAmount = parseInt($catchPhraseAmount.val(), 10) || 1; 

                        if (cpType === 'single') {
                            value = fakerInstance.company.catchPhrase();
                        } else if (cpType === 'sentences') {
                            // Gunakan lorem.sentences sebagai fallback
                            value = fakerInstance.lorem.sentences(cpAmount);
                        } else if (cpType === 'paragraphs') {
                            // Gunakan lorem.paragraphs sebagai fallback
                            value = fakerInstance.lorem.paragraphs(cpAmount, '\n\n'); 
                        }
                        break;
                    // --- Akhir Logika Deskripsi Singkat ---

                    case 'directorName': /* ... (sama seperti sebelumnya) ... */ value = fakerInstance.name.findName(); break;
                    case 'foundingYear': /* ... (sama seperti sebelumnya) ... */ 
                        let pastDate = fakerInstance.date.past(50, new Date(new Date().setFullYear(new Date().getFullYear() - 2)));
                        value = pastDate.getFullYear();
                        break;
                    case 'employeeCount': /* ... (sama seperti sebelumnya) ... */ value = fakerInstance.random.number({ min: 5, max: 5000 }); break;
                    case 'regNumber': /* ... (sama seperti sebelumnya) ... */ 
                         let format = fakerInstance.random.arrayElement(regNumberFormats);
                         value = fakerInstance.helpers.replaceSymbolWithNumber(format, '#'); 
                         break;
                    case 'phone': /* ... (sama seperti sebelumnya) ... */ value = fakerInstance.phone.phoneNumber(); break;
                    case 'email': /* ... (sama seperti sebelumnya) ... */ value = `info@${companyDomain}`; break;
                    case 'website': /* ... (sama seperti sebelumnya) ... */ value = `https://${companyDomain}`; break;
                    case 'address': /* ... (sama seperti sebelumnya) ... */ 
                        fakerInstance.locale = 'en_US'; 
                        value = `${fakerInstance.address.streetAddress()}, ${fakerInstance.address.city()}, ${fakerInstance.address.stateAbbr()} ${fakerInstance.address.zipCode()}`;
                        fakerInstance.locale = 'en'; 
                        break;
                }
                generatedData[field] = value;
                resultHtml += `<li class="list-group-item"><strong>${label}:</strong> ${String(value).replace(/\n/g, '<br>')}</li>`;
                copyText += `${label}: ${value}\n`;
            }); 

            resultHtml += '</ul>';
            $resultsDiv.html(resultHtml);
            $copyTempTextarea.val(copyText.trim());

            console.log("DEBUG: Company data generated:", generatedData);

        } catch (error) {
            console.error("Error generating company data:", error);
            $resultsDiv.html('<p class="text-danger">Error during data generation. Check console.</p>');
        }
    }

    // Generate button click (Tetap sama)
    $btnGenerate.on('click', function() {
        console.log("DEBUG: Generate Company button clicked!");
        generateCompanyData();
    });

    // Copy All button click (Tetap sama)
    $btnCopyAll.on('click', function() {
        // ... (kode copy all tidak berubah) ...
    });

    // Generate initial data on load (Tetap sama)
    generateCompanyData();
});