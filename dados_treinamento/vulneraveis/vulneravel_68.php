<?php
    $messageId = $_GET['msg_id'];
    // Vulnerable: Allows deleting any message if ID is known
    deleteMessage($messageId);
    ?>