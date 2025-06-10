<?php

// 88. Usando `is_uploaded_file` para confirmar a origem do arquivo
if (!is_uploaded_file($_FILES['user_photo']['tmp_name'])) {
    die("Ataque potencial de upload de arquivo!");
}
