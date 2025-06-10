<?php

// 20. Configurações Seguras de Sessão
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // Apenas em HTTPS
ini_set('session.cookie_samesite', 'Lax');
