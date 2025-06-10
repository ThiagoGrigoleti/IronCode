<?php

// 6. Usando Transações com PDO
try {
    $pdo->beginTransaction();
    $pdo->prepare("UPDATE contas SET saldo = saldo - 100 WHERE id = 1")->execute();
    $pdo->prepare("UPDATE contas SET saldo = saldo + 100 WHERE id = 2")->execute();
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Falha na transação: " . $e->getMessage());
}
