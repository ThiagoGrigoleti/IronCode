<?php

// 21. Iniciando uma Sessão de Forma Segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
