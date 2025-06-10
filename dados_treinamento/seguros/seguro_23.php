<?php

// 23. Prevenção de CSRF (Cross-Site Request Forgery) com Tokens
// Em uma página de formulário:
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
// <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
