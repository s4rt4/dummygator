<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DummyGator - All-in-One Dummy App</title>
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> 
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="text-center" style="margin-bottom: 20px;"> 
        <a href="#">
            <img alt="DummyGator Logo" src="img/logo.svg" style="height: 40px;"> 
        </a>
    </div>

    <?php
        // Define Tabs
        $tabs = [
            'image'     => ['title' => 'Image', 'icon' => 'images-tab.svg'],
            'avatar'    => ['title' => 'Avatar', 'icon' => 'avatar-tab.svg'],
            'text'      => ['title' => 'Text', 'icon' => 'text-tab.svg'],
             
            'person'    => ['title' => 'Person', 'icon' => 'person-tab.svg'],
            'username'  => ['title' => 'Username', 'icon' => 'username-tab.svg'],
            'location'  => ['title' => 'Location', 'icon' => 'location-tab.svg'],
            'company'   => ['title' => 'Company', 'icon' => 'company-tab.svg'],
            'ecommerce' => ['title' => 'Ecommerce', 'icon' => 'ecommerce-tab.svg'],
        ];
        
        $default_active_tab = 'text'; // Default active tab
    ?>

    <section id="fancyTabWidget" class="tabs t-tabs">
        
        <ul class="nav nav-tabs fancyTabs" role="tablist">
            <?php foreach ($tabs as $key => $tab): ?>
                <li class="tab fancyTab <?php echo ($key === $default_active_tab) ? 'active' : ''; ?>">
                    <div class="arrow-down"><div class="arrow-down-inner"></div></div>    
                    <a id="tab-<?php echo $key; ?>" 
                       href="#content-<?php echo $key; ?>" 
                       role="tab" 
                       aria-controls="content-<?php echo $key; ?>" 
                       aria-selected="<?php echo ($key === $default_active_tab) ? 'true' : 'false'; ?>" 
                       data-toggle="tab" 
                       tabindex="0">
                        <img src="img/<?php echo htmlspecialchars($tab['icon']); ?>" class="tab-icon" alt="<?php echo htmlspecialchars($tab['title']); ?> icon">
                        <span class="tab-title"><?php echo htmlspecialchars($tab['title']); ?></span> 
                    </a>
                    <div class="whiteBlock"></div>
                </li>
            <?php endforeach; ?>
        </ul>

        <div id="myTabContent" class="tab-content fancyTabContent" aria-live="polite">
            <?php foreach ($tabs as $key => $tab): ?>
                <div class="tab-pane fade <?php echo ($key === $default_active_tab) ? 'active in' : ''; ?>" 
                     id="content-<?php echo $key; ?>" 
                     role="tabpanel" 
                     aria-labelledby="tab-<?php echo $key; ?>" 
                     aria-hidden="<?php echo ($key === $default_active_tab) ? 'false' : 'true'; ?>" 
                     tabindex="0">
                    <?php
                        // Load content from separate PHP files
                        $tab_file = "tabs/{$key}.php";
                        if (file_exists($tab_file)) {
                            include $tab_file;
                        } else {
                            // Placeholder if file doesn't exist
                            echo "<h2>" . htmlspecialchars($tab['title']) . " Generator</h2>";
                            echo "<p>Content for tab '" . htmlspecialchars($key) . "' not created yet (file: {$tab_file}).</p>";
                        }
                    ?>
                </div>
            <?php endforeach; ?>
        </div> </section> </div> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Faker/3.1.0/faker.min.js"></script>

<script src="app.js"></script>

<script src="js/text-generator.js"></script>
<script src="js/avatar-generator.js"></script>
<script src="js/person-generator.js"></script>    
<script src="js/username-generator.js"></script> 
<script src="js/location-generator.js"></script>  
<script src="js/company-generator.js"></script>  
 <script src="js/ecommerce-generator.js"></script>
 <script src="js/image-generator.js"></script>
 </body>
</html>