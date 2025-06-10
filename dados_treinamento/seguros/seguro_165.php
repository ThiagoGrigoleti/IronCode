<?php

$text = $_POST['input_text'] ?? '';
$clean_text = filter_var($text, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
echo "Texto sanitizado: " . htmlspecialchars($clean_text);
?>