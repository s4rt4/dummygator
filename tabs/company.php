<?php // tabs/company.php ?>
<h2>Company Data Generator (Customizable)</h2>
<p>Pilih data perusahaan yang ingin Anda generate:</p>

<form id="company-options-form">
    <div class="row">
        <div class="col-sm-4">
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="companyName" checked> Nama Perusahaan</label></div>
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="industry"> Bidang Industri</label></div>
            
            <div class="checkbox form-inline"> 
                <label style="margin-right: 10px;">
                    <input type="checkbox" name="company_data[]" value="catchPhrase" checked> Deskripsi Singkat
                </label>
                <select id="catchphrase-type" class="form-control input-sm" style="width: auto; margin-right: 5px; display: inline-block;">
                    <option value="single">1 Slogan</option>
                    <option value="sentences">Kalimat</option> 
                    <option value="paragraphs">Paragraf</option> 
                </select>
                <input type="number" id="catchphrase-amount" class="form-control input-sm" value="3" min="1" style="width: 60px; display: inline-block;" disabled> 
            </div>
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="directorName"> Nama Direktur</label></div>

        </div>
        <div class="col-sm-4">
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="foundingYear"> Tahun Berdiri</label></div>
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="employeeCount"> Jumlah Karyawan</label></div>
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="regNumber"> Nomor Registrasi</label></div>
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="phone" checked> Nomor Telepon</label></div>
        </div>
        <div class="col-sm-4">
             <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="email" checked> Email Perusahaan</label></div>
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="website" checked> Website</label></div>
            <div class="checkbox"><label><input type="checkbox" name="company_data[]" value="address" checked> Alamat Kantor</label></div>
        </div>
    </div>
</form>

<button class="btn btn-primary" id="btn-generate-company" style="margin-top: 15px;">
    <span class="fa fa-refresh"></span> Generate Company Data
</button>
<button class="btn btn-info" id="btn-copy-company-all" style="margin-top: 15px; margin-left: 10px;">
    <span class="fa fa-clipboard"></span> Copy All
</button>

<hr>

<h4>Generated Data:</h4>
<div id="company-results">
    <p><em>Hasil akan muncul di sini setelah menekan tombol Generate...</em></p>
</div>

<textarea id="copy-temp-company-all" style="position: absolute; left: -9999px; height: 1px; width: 1px;"></textarea>