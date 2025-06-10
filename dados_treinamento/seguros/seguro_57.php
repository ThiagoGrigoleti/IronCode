<?php

// 57. Deserialização segura
// Evite unserialize() em dados fornecidos pelo usuário. Se for absolutamente necessário:
$data = unserialize($userInput, ['allowed_classes' => ['MySafeClass']]);
