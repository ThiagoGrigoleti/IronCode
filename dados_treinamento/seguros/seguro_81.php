<?php

// 81. Usando filter_var para validação
$int = "123";
if (filter_var($int, FILTER_VALIDATE_INT)) {
    // é um inteiro válido
}
