<?php
    $data = ['name' => $_GET['name']]; // e.g. <script>alert(1)</script>
    ?>
    <script>
        var userData = <?php echo json_encode($data); ?>; // Vulnerable if not properly handled in JS
        document.write(userData.name);
    </script>