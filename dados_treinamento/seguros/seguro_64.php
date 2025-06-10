<?php

// 64. Rate Limiting simples para proteger formulários
session_start();
$form_id = 'login_form';
$max_attempts = 5;
$decay = 60; // 1 minuto
if (!isset($_SESSION[$form_id])) {
    $_SESSION[$form_id] = ['attempts' => 0, 'time' => time()];
}
if (time() - $_SESSION[$form_id]['time'] > $decay) {
    $_SESSION[$form_id] = ['attempts' => 0, 'time' => time()]; // Reset
}
$_SESSION[$form_id]['attempts']++;
if ($_SESSION[$form_id]['attempts'] > $max_attempts) {
    die("Muitas tentativas. Tente novamente mais tarde.");
}
