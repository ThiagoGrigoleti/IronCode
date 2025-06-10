<?php

// 45. Enviando um cabeçalho Content-Security-Policy (CSP)
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://trusted.cdn.com;");
