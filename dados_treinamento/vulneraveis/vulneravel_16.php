<?php
    $defaultTab = $_GET['tab'];
    ?>
    <script>
        var initialTab = '<?php echo $defaultTab; ?>';
        document.getElementById(initialTab).style.display = 'block'; // If initialTab contains JS
    </script>