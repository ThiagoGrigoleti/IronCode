<?php
    $docId = $_POST['document_id'];
    $content = $_POST['content'];
    // Vulnerable: Allows editing any document if ID is known, no ownership check
    saveDocument($docId, $content);
    ?>