// js/person-generator.js

$(document).ready(function() {
    console.log("DEBUG: person-generator.js - Document Ready");

    const $btnGenerate = $('#btn-generate-person');
    const $optionsForm = $('#person-options-form');
    const $resultsDiv = $('#person-results');
    const $btnCopyAll = $('#btn-copy-person-all');
    const $copyTempTextarea = $('#copy-temp-person-all'); // Hidden textarea for copy all

    // Data Kustom (karena tidak ada di Faker v3.1.0)
    const religions = ['Islam', 'Kristen Protestan', 'Kristen Katolik', 'Hindu', 'Buddha', 'Khonghucu', 'Lainnya'];
    const nationalities = ['WNI', 'WNA']; // Bisa diperluas

    function generatePersonData() {
        console.log("DEBUG: generatePersonData function called");
        if (typeof window.faker === 'undefined') {
            console.error("Faker library not loaded!");
            $resultsDiv.html('<p class="text-danger">ERROR: Faker library not loaded.</p>');
            return;
        }
        const fakerInstance = window.faker;
        // Gunakan locale id_ID untuk nama/alamat Indonesia jika memungkinkan
        try {
           fakerInstance.locale = 'id_ID'; 
        } catch(e) {
           console.warn("Locale id_ID not available in this Faker version, using default (en).");
           fakerInstance.locale = 'en'; // Fallback
        }


        // 1. Dapatkan pilihan checkbox yang dicentang
        const selectedFields = $optionsForm.find('input[name="person_data[]"]:checked').map(function() {
            return $(this).val();
        }).get(); // Hasilnya array: ['fullName', 'jobTitle', ...]

        console.log("DEBUG: Selected fields:", selectedFields);

        if (selectedFields.length === 0) {
            $resultsDiv.html('<p class="text-warning"><em>Pilih setidaknya satu data untuk digenerate.</em></p>');
            return;
        }

        // 2. Generate data berdasarkan pilihan
        let generatedData = {};
        let resultHtml = '<ul class="list-group">';
        let copyText = ''; // Teks untuk Copy All

        try {
            selectedFields.forEach(field => {
                let value = '-';
                let label = field; // Default label

                switch (field) {
                    case 'fullName':
                        label = 'Nama Lengkap';
                        value = fakerInstance.name.findName(); // findName() lebih variatif di v3
                        break;
                    case 'gender':
                        label = 'Jenis Kelamin';
                        // Faker v3 tidak punya gender spesifik, kita acak dari nama
                         value = (fakerInstance.random.number(1) === 0) ? 'Laki-laki' : 'Perempuan';
                         // Atau gunakan nama depan:
                         // let tempName = fakerInstance.name.firstName(); 
                         // value = (['Adi', 'Budi', 'Joko'].includes(tempName)) ? 'Laki-laki' : 'Perempuan'; // Contoh kasar
                        break;
                    case 'dob':
                        label = 'Tanggal Lahir / Umur';
                        let dob = fakerInstance.date.past(50, new Date('2005-01-01')); // Maks 50 thn lalu, min lahir 2005
                        let age = new Date().getFullYear() - dob.getFullYear();
                        value = `${dob.toLocaleDateString('id-ID')} (Umur ~${age} tahun)`;
                        break;
                    case 'nationality':
                        label = 'Kewarganegaraan';
                        value = fakerInstance.random.arrayElement(nationalities);
                        break;
                    case 'religion':
                        label = 'Agama';
                        value = fakerInstance.random.arrayElement(religions);
                        break;
                    case 'jobTitle':
                        label = 'Pekerjaan/Jabatan';
                        value = fakerInstance.name.jobTitle();
                        break;
                    case 'companyName':
                        label = 'Nama Kantor';
                        value = fakerInstance.company.companyName();
                        break;
                    case 'workAddress':
                        label = 'Alamat Kantor';
                         // Buat alamat generik kantor (Faker v3 tidak punya spesifik)
                         fakerInstance.locale = 'en_US'; // Ganti locale sementara untuk alamat US yg lebih lengkap
                         value = `${fakerInstance.address.streetAddress()}, ${fakerInstance.address.city()}, ${fakerInstance.address.stateAbbr()} ${fakerInstance.address.zipCode()}`;
                         fakerInstance.locale = 'id_ID'; // Kembalikan locale
                        break;
                    case 'email':
                        label = 'Alamat Email';
                        value = fakerInstance.internet.email();
                        break;
                    case 'phone':
                        label = 'Nomor Telepon';
                         // Coba format Indonesia jika locale id_ID ada
                        if (fakerInstance.definitions.phone_number && fakerInstance.definitions.phone_number.formats) {
                           value = fakerInstance.phone.phoneNumber();
                        } else {
                           fakerInstance.locale = 'en'; // Fallback ke format Inggris
                           value = fakerInstance.phone.phoneNumber();
                           fakerInstance.locale = 'id_ID'; // Kembalikan
                        }
                        break;
                    case 'homeAddress':
                        label = 'Alamat Rumah';
                         // Coba format Indonesia jika locale id_ID ada
                         if (fakerInstance.definitions.address && fakerInstance.definitions.address.street_address) {
                            value = `${fakerInstance.address.streetAddress()}, ${fakerInstance.address.city()}, ${fakerInstance.address.postcode()}`;
                         } else {
                             fakerInstance.locale = 'en_US'; // Fallback ke format US
                             value = `${fakerInstance.address.streetAddress()}, ${fakerInstance.address.city()}, ${fakerInstance.address.stateAbbr()} ${fakerInstance.address.zipCode()}`;
                             fakerInstance.locale = 'id_ID'; // Kembalikan
                         }
                        break;
                    case 'height':
                        label = 'Tinggi Badan (cm)';
                        value = fakerInstance.random.number({ min: 150, max: 195 });
                        break;
                    case 'weight':
                        label = 'Berat Badan (kg)';
                        value = fakerInstance.random.number({ min: 45, max: 110 });
                        break;
                }
                generatedData[field] = value; // Simpan ke objek (opsional)
                // Tambahkan ke HTML dan teks copy
                resultHtml += `<li class="list-group-item"><strong>${label}:</strong> ${value}</li>`;
                copyText += `${label}: ${value}\n`; // Tambahkan baris baru untuk copy
            }); // End forEach

            resultHtml += '</ul>';
            $resultsDiv.html(resultHtml); // Tampilkan hasil
            $copyTempTextarea.val(copyText.trim()); // Simpan teks ke textarea copy all

            console.log("DEBUG: Person data generated:", generatedData);

        } catch (error) {
            console.error("Error generating person data:", error);
            $resultsDiv.html('<p class="text-danger">Error during data generation. Check console.</p>');
        }
    }

    // Generate button click
    $btnGenerate.on('click', function() {
        console.log("DEBUG: Generate Person button clicked!");
        generatePersonData();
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
            console.error('Gagal menyalin semua data: ', err);
             alert('Gagal menyalin semua data.');
        }
        window.getSelection().removeAllRanges(); // Deselect
    });


    // Generate initial data on load (berdasarkan checkbox default)
    generatePersonData();

});