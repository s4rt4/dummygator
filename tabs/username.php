<?php // tabs/username.php ?>
<h2>User Account Generator</h2>
<p>Generate random user account details.</p>

<button class="btn btn-primary" id="btn-generate-username">
    <span class="fa fa-refresh"></span> Generate Account Details
</button>
<button class="btn btn-info" id="btn-copy-username-all" style="margin-left: 10px;"> <span class="fa fa-clipboard"></span> Copy All
</button>

<hr>

<h4>Details:</h4>
<ul class="list-group" id="username-results">
    <li class="list-group-item">
        <strong>Full Name:</strong> <span id="username-fullname">-</span>
        <button class="btn btn-xs btn-default pull-right btn-copy-username" data-target="username-fullname" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
    <li class="list-group-item">
        <strong>Username:</strong> <span id="username-uname">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy-username" data-target="username-uname" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
     <li class="list-group-item">
        <strong>Email:</strong> <span id="username-email">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy-username" data-target="username-email" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
     <li class="list-group-item">
        <strong>Password:</strong> <span id="username-password">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy-username" data-target="username-password" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
    <li class="list-group-item">
        <strong>Password Hint:</strong> <span id="username-hint">-</span>
         <button class="btn btn-xs btn-default pull-right btn-copy-username" data-target="username-hint" title="Copy">
            <span class="fa fa-clipboard"></span>
        </button>
    </li>
</ul>

<input type="text" id="copy-temp-username" style="position: absolute; left: -9999px;">
<textarea id="copy-temp-username-all" style="position: absolute; left: -9999px; height: 1px; width: 1px;"></textarea>