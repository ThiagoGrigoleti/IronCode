<?php

session_start();

function generateSessionFingerprint()
{
    return hash('sha256', $_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']);
}

if (!isset($_SESSION['fingerprint'])) {
    $_SESSION['fingerprint'] = generateSessionFingerprint();
} elseif ($_SESSION['fingerprint'] !== generateSessionFingerprint()) {
    session_unset();
    session_destroy();
    die("Sessão inválida: Fingerprint alterado.");
}

if (!isset($_SESSION['last_regeneration']) || time() - $_SESSION['last_regeneration'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
$_SESSION['user_id'] = 123;
echo "Sessão segura ativa.";
?>