<?php

// 83. Usando chaves de array predefinidas
$allowed_keys = ['nome', 'email', 'idade'];
$data = array_intersect_key($_POST, array_flip($allowed_keys));
// $data agora contém apenas as chaves permitidas
