<?php

session_start();
$session_timeout = 1800; 
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $session_timeout)) {
    session_unset();
    session_destroy();
    die("Sessão expirada.");
}
$_SESSION['last_activity'] = time();
$_SESSION['user_id'] = 123; 
echo "Sessão ativa para o usuário ID: " . $_SESSION['user_id'];
?>