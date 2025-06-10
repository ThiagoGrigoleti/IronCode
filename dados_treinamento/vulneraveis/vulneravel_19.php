<?php $username = $_GET['user']; ?>
    <p>User: <?= $username ?></p>
    <?php // Vulnerable if short_open_tag is on and input is malicious ?>