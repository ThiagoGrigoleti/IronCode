<?php

// 22. Regenerando o ID da Sessão após Login
session_regenerate_id(true);
$_SESSION['user_id'] = $userId;
$_SESSION['logged_in'] = true;
