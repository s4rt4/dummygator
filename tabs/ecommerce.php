<?php // tabs/ecommerce.php ?>
<h2>Ecommerce Data Generator (Customizable)</h2>
<p>Generate random product information with options.</p>

<form id="ecommerce-options-form">
    <div class="row">
        <div class="col-sm-6">
             <div class="checkbox"><label><input type="checkbox" name="ecommerce_data[]" value="productName" checked> Nama Produk</label></div>

             <div class="checkbox form-inline">
                <label style="margin-right: 10px;">
                    <input type="checkbox" name="ecommerce_data[]" value="description" checked> Deskripsi Produk
                </label>
                <select id="description-type" class="form-control input-sm" style="width: auto; margin-right: 5px; display: inline-block;">
                    <option value="sentences" selected>Kalimat</option>
                    <option value="paragraphs">Paragraf</option>
                </select>
                <input type="number" id="description-amount" class="form-control input-sm" value="2" min="1" style="width: 60px; display: inline-block;">
            </div>
            <div class="checkbox"><label><input type="checkbox" name="ecommerce_data[]" value="category"> Kategori</label></div>
        </div>
        <div class="col-sm-6">
            <div class="checkbox form-inline">
                 <label style="margin-right: 10px;">
                    <input type="checkbox" name="ecommerce_data[]" value="price" checked> Harga
                 </label>
                 <select id="price-currency" class="form-control input-sm" style="width: auto; display: inline-block;">
                    <option value="IDR">IDR (Rp)</option>
                    <option value="USD">USD ($)</option>
                    <option value="EUR">EUR (€)</option>
                    <option value="GBP">GBP (£)</option>
                    </select>
             </div>
             <div class="checkbox"><label><input type="checkbox" name="ecommerce_data[]" value="size"> Ukuran (PxL cm)</label></div>
            <div class="checkbox"><label><input type="checkbox" name="ecommerce_data[]" value="color"> Warna</label></div>
        </div>
    </div>
</form>

<button class="btn btn-primary" id="btn-generate-ecommerce" style="margin-top: 15px;">
    <span class="fa fa-refresh"></span> Generate Product Data
</button>
<button class="btn btn-info" id="btn-copy-ecommerce-all" style="margin-top: 15px; margin-left: 10px;">
    <span class="fa fa-clipboard"></span> Copy All
</button>

<hr>

<h4>Generated Data:</h4>
<div id="ecommerce-results">
    <p><em>Hasil akan muncul di sini setelah menekan tombol Generate...</em></p>
    </div>

<textarea id="copy-temp-ecommerce-all" style="position: absolute; left: -9999px; height: 1px; width: 1px;"></textarea>