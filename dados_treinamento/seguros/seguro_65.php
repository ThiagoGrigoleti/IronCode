<?php

// 65. Limpando a variável $_SERVER['PHP_SELF']
echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8');
