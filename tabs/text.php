<?php
// tabs/text.php - Content for the Text Generator Tab
?>
<h2>Text (Lorem Ipsum) Generator</h2>
<p>Buat teks palsu (dummy) untuk mengisi konten Anda.</p>

<form class="form-inline" id="text-generator-form">
    <div class="form-group">
        <label for="text-type">Tipe:</label>
        <select id="text-type" class="form-control">
            <option value="paragraphs">Paragraf</option>
            <option value="sentences">Kalimat</option>
            <option value="words">Kata</option>
            <option value="lines">Baris</option>       <option value="characters">Karakter</option> </select>
    </div>
    <div class="form-group">
        <label for="text-amount">Jumlah:</label>
        <input type="number" class="form-control" id="text-amount" value="50" min="1" style="width: 80px;"> </div>
    <button type="submit" class="btn btn-primary">
        <span class="fa fa-magic"></span> Generate
    </button>
</form>

<hr>

<h4>Hasil:</h4>
<textarea id="text-result" class="form-control" rows="10" placeholder="Hasil teks akan muncul di sini..."></textarea>
<br>
<button class="btn btn-success" id="btn-copy-text">
    <span class="fa fa-clipboard"></span> Copy to Clipboard
</button>
<button class="btn btn-danger" id="btn-clear-text" type="button"> <span class="fa fa-trash"></span> Clear
</button>