<?php // tabs/image.php ?>
<h2>Custom Placeholder Image Generator</h2>
<p>Buat gambar placeholder kustom dengan teks dan warna.</p>

<form id="image-generator-form">
    <div class="row">
        <div class="col-md-4">
            <h4>Ukuran & Format</h4>
            <div class="form-group">
                <label for="img-width">Lebar (px):</label>
                <input type="number" class="form-control" id="img-width" name="width" value="600" min="10" max="2000" required>
            </div>
            <div class="form-group">
                <label for="img-height">Tinggi (px):</label>
                <input type="number" class="form-control" id="img-height" name="height" value="400" min="10" max="2000" required>
            </div>
             <div class="form-group">
                <label for="img-format">Format Output:</label>
                <select id="img-format" name="format" class="form-control">
                    <option value="png" selected>PNG</option>
                    <option value="jpeg">JPG</option> <option value="webp">WebP</option>
                </select>
            </div>

            <hr>
            <h4>Latar Belakang</h4>
            <div class="radio">
                <label><input type="radio" name="bg_type" value="solid" checked> Warna Solid</label>
            </div>
            <div class="form-group" id="bg-solid-group">
                <label for="bg-color-solid">Pilih Warna:</label>
                <input type="color" class="form-control" id="bg-color-solid" name="bg_color1" value="#CCCCCC">
            </div>

            <div class="radio">
                <label><input type="radio" name="bg_type" value="gradient"> Gradient</label>
            </div>
            <div id="bg-gradient-group" style="display: none;">
                <div class="form-group">
                    <label for="bg-color-gradient1">Warna A:</label>
                    <input type="color" class="form-control" id="bg-color-gradient1" name="bg_color2" value="#AAAAAA" disabled>
                </div>
                 <div class="form-group">
                    <label for="bg-color-gradient2">Warna B:</label>
                    <input type="color" class="form-control" id="bg-color-gradient2" name="bg_color3" value="#DDDDDD" disabled>
                 </div>
                 <div class="form-group">
                     <label>Arah:</label> <br>
                     <label class="radio-inline"><input type="radio" name="gradient_direction" value="horizontal" checked disabled> Horizontal</label>
                     <label class="radio-inline"><input type="radio" name="gradient_direction" value="vertical" disabled> Vertikal</label>
                     </div>
            </div>
        </div>

        <div class="col-md-4">
            <h4>Teks Tengah</h4>
             <div class="radio">
                <label><input type="radio" name="text_type" value="size" checked> Tampilkan Ukuran (Otomatis)</label>
            </div>
            <div class="radio">
                <label><input type="radio" name="text_type" value="custom"> Teks Kustom</label>
            </div>
            <div class="form-group" id="text-custom-group" style="display: none;">
                <label for="text-custom-content">Teks Anda:</label>
                <input type="text" class="form-control" id="text-custom-content" name="text_content" placeholder="Masukkan teks..." disabled>
            </div>

            <hr>
            <div id="font-options-group" style="display: none;"> <h4>Opsi Font</h4>
                 <div class="form-group">
                    <label for="font-family">Jenis Font:</label>
                    <select id="font-family" name="font_family" class="form-control" disabled>
                        <option value="roboto">Roboto</option>
                        <option value="montserrat">Montserrat</option>
                        <option value="poppins">Poppins</option>
                        <option value="cinzel">Cinzel</option>
                        <option value="bebasneue">Bebas Neue</option>
                        </select>
                </div>
                 <div class="form-group">
                    <label for="font-size">Ukuran Font (px):</label>
                    <input type="number" class="form-control" id="font-size" name="font_size" value="48" min="8" max="500" disabled>
                </div>
                 <div class="form-group">
                    <label for="font-color">Warna Teks:</label>
                    <input type="color" class="form-control" id="font-color" name="font_color" value="#333333" disabled>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <h4>Preview & Download</h4>
             <div class="form-group">
                 <label>Preview:</label>
                 <div id="image-preview-container" style="border: 1px dashed #ccc; min-height: 150px; display: flex; align-items: center; justify-content: center; background-color: #f8f8f8; margin-bottom: 15px;">
                     <span id="preview-placeholder">Tekan "Preview Gambar"</span>
                     <img id="image-preview" src="" alt="Image Preview" style="max-width: 100%; max-height: 200px; display: none;">
                 </div>
                 <button type="button" class="btn btn-info" id="btn-preview-image">
                     <span class="fa fa-eye"></span> Preview Gambar
                 </button>
            </div>

            <hr>
            <button type="submit" class="btn btn-success btn-lg" id="btn-download-image"> <span class="fa fa-download"></span> Download Gambar
            </button>
             <p id="download-status" style="margin-top: 10px;"></p> </div>
    </div> </form>