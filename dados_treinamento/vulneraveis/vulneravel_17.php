<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="text" name="test">
        <input type="submit">
    </form>
    <?php // Vulnerable if URL is crafted: /index.php/"><script>alert(1)</script> ?>