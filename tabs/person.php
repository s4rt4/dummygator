<?php // tabs/person.php ?>
<h2>Person Data Generator (Customizable)</h2>
<p>Pilih data personal yang ingin Anda generate:</p>

<form id="person-options-form">
    <div class="row">
        <div class="col-sm-4">
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="fullName" checked> Nama Lengkap</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="gender"> Jenis Kelamin</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="dob"> Tanggal Lahir / Umur</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="nationality"> Kewarganegaraan</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="religion"> Agama</label></div>

        </div>
        <div class="col-sm-4">
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="jobTitle" checked> Pekerjaan/Jabatan</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="companyName" checked> Nama Kantor</label></div>
             <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="workAddress"> Alamat Kantor</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="email" checked> Alamat Email</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="phone" checked> Nomor Telepon</label></div>
        </div>
        <div class="col-sm-4">
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="homeAddress" checked> Alamat Rumah</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="height"> Tinggi Badan (cm)</label></div>
            <div class="checkbox"><label><input type="checkbox" name="person_data[]" value="weight"> Berat Badan (kg)</label></div>
        </div>
    </div>
</form>

<button class="btn btn-primary" id="btn-generate-person" style="margin-top: 15px;">
    <span class="fa fa-refresh"></span> Generate Person Data
</button>
<button class="btn btn-info" id="btn-copy-person-all" style="margin-top: 15px; margin-left: 10px;"> <span class="fa fa-clipboard"></span> Copy All
</button>

<hr>

<h4>Generated Data:</h4>
<div id="person-results">
    <p><em>Hasil akan muncul di sini setelah menekan tombol Generate...</em></p>
    </div>

<textarea id="copy-temp-person-all" style="position: absolute; left: -9999px; height: 1px; width: 1px;"></textarea>