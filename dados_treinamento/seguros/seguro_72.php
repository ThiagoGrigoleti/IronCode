<?php

// 72. Validando uma chave de array
$config = ['db_host' => 'localhost', 'db_user' => 'root'];
$key = $_GET['key'];
if (array_key_exists($key, $config)) {
    // echo $config[$key]; // Cuidado, ainda pode vazar informação.
}
