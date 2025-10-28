<?php // tabs/location.php ?>
<h2>Location Data Generator</h2>
<p>Generate random location information.</p>

<button class="btn btn-primary" id="btn-generate-location">
    <span class="fa fa-refresh"></span> Generate Location
</button>

<hr>

<h4>Details:</h4>
<ul class="list-group">
    <li class="list-group-item">
        <strong>Street Address:</strong> <span id="location-street">-</span>
        <button class="btn btn-xs btn-default pull-right btn-copy" data-target="location-street" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
    <li class="list-group-item">
        <strong>City:</strong> <span id="location-city">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy" data-target="location-city" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
     <li class="list-group-item">
        <strong>State:</strong> <span id="location-state">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy" data-target="location-state" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
     <li class="list-group-item">
        <strong>Zip Code:</strong> <span id="location-zip">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy" data-target="location-zip" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
     <li class="list-group-item">
        <strong>Country:</strong> <span id="location-country">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy" data-target="location-country" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
</ul>

<input type="text" id="copy-temp-location" style="position: absolute; left: -9999px;">