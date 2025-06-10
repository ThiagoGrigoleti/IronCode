<?php
    // Upload script
    if (isset($_FILES['plugin'])) {
        $plugin_name = $_FILES['plugin']['name']; // e.g., my_malicious_plugin.php
        move_uploaded_file($_FILES['plugin']['tmp_name'], "plugins/" . $plugin_name);
    }
    // Later, in another file:
    // include("plugins/" . $_GET['load_plugin']); // If load_plugin can be the uploaded filename
    ?>