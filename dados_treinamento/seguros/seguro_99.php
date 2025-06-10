<?php

// 99. Usando `readonly` para propriedades imutáveis (PHP 8.1+)
class User {
    public readonly int $id;
    public function __construct(int $id) {
        $this->id = $id;
    }
}
