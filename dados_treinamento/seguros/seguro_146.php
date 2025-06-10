<?php

$text = $_POST['comment'] ?? '';
$text_sanitized = filter_var($text, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);
echo "<div>" . htmlspecialchars($text_sanitized, ENT_QUOTES, 'UTF-8') . "</div>";
?>