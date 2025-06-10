<?php

// 28. Usando escapeshellcmd
$command = escapeshellcmd('ls -la ' . $_GET['dir']);
// exec($command);
