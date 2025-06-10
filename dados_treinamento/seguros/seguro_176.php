<?php

$comment = $_POST['comment'] ?? '';
$bad_words = ['inapropriado', 'ofensivo', 'proibido'];
$filtered_comment = $comment;
foreach ($bad_words as $word) {
    $filtered_comment = str_ireplace($word, '***', $filtered_comment);
}
echo "Comentário filtrado: " . htmlspecialchars($filtered_comment);
?>