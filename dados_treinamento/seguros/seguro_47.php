<?php

// 47. Enviando o cabeçalho X-Frame-Options para prevenir Clickjacking
header("X-Frame-Options: DENY"); // ou SAMEORIGIN
