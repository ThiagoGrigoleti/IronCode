<?php

// 69. Definindo o umask para novos arquivos
umask(0027); // (ex: rwxr-x---)
file_put_contents('sensitive.txt', 'data');
