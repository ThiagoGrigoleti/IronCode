<?php

// 17. Gerando Hashes de Senha Seguros
$password = 'minhasenha_super_secreta';
$hash = password_hash($password, PASSWORD_ARGON2ID);
