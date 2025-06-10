<?php

session_start();
$max_attempts = 5;
$lockout_time = 300;
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt'] = 0;
}
if ($_SESSION['login_attempts'] >= $max_attempts && time() - $_SESSION['last_attempt'] < $lockout_time) {
    die("Muitas tentativas. Aguarde " . ($lockout_time - (time() - $_SESSION['last_attempt'])) . " segundos.");
}
$_SESSION['login_attempts']++;
$_SESSION['last_attempt'] = time();
echo "Tentativa registrada.";
?>