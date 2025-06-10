<?php

set_time_limit(30);
$start = microtime(true);
while (microtime(true) - $start < 25) {
    
}
echo "Tarefa concluída dentro do limite.";
?>