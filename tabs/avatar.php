<?php
// tabs/avatar.php - Content for the Avatar Generator Tab
?>
<h2>Avatar Generator (DiceBear Styles)</h2>
<p>Generate a random avatar image URL using Faker.js seed and DiceBear styles.</p>

<div class="form-group" style="margin-bottom: 15px;">
    <label for="avatar-style">Style:</label>
    <select id="avatar-style" class="form-control" style="width: auto; display: inline-block;">
        <option value="avataaars" selected>Avataaars (Orang)</option>
        <option value="initials">Initials (Huruf)</option>
        <option value="identicon">Identicon (Geometris)</option>
        <option value="bottts">Bottts (Robot)</option>
        <option value="jdenticon">Jdenticon (Bentuk Unik)</option>
        <option value="micah">Micah (Ilustrasi Orang)</option>
        <option value="pixel-art">Pixel Art</option>
        <option value="lorelei">Lorelei (Wanita)</option>
        <option value="adventurer">Adventurer (Fantasi)</option>
        </select>
</div>

<button class="btn btn-primary" id="btn-generate-avatar">
    <span class="fa fa-refresh"></span> Generate New Avatar
</button>

<hr>

<h4>Preview:</h4>
<div style="margin-bottom: 15px;">
    <img id="avatar-preview" src="img/avatar-tab.svg" alt="Avatar Preview" style="max-width: 128px; max-height: 128px; border: 1px solid #ccc; min-height: 50px; background-color: #f8f8f8;"> </div>

<h4>URL:</h4>
<div class="input-group">
    <input type="text" id="avatar-url-result" class="form-control" placeholder="Avatar URL will appear here..." readonly>
    <span class="input-group-btn">
        <button class="btn btn-success" id="btn-copy-avatar-url" type="button">
            <span class="fa fa-clipboard"></span> Copy
        </button>
    </span>
</div>