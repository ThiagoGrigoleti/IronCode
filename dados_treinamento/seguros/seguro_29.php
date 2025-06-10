<?php

// 29. Evitando Inclusão de Arquivos Remotos/Dinâmicos (LFI/RFI)
$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'about', 'contact'];
if (in_array($page, $allowedPages)) {
    include($page . '.php');
} else {
    include('404.php');
}
