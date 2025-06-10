<?php

// 70. Verificação de tipo estrito
declare(strict_types=1);
function sum(int $a, int $b) : int {
    return $a + $b;
}
// sum(5, '5'); // Lançará um TypeError
