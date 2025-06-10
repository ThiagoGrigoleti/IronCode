<?php

// 61. Sanitizando output para dentro de um script JavaScript
$username = "O'Malley";
echo '<script>var username = ' . json_encode($username) . ';</script>';
