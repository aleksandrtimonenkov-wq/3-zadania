<?php
function calculator($a, $b, $operation) {
    $allowedOperations = ['+', '-', '*', '/', '**'];

    if ($a === '' || $b === '' || !is_numeric($a) || !is_numeric($b)) {
        return 'Ошибка: введите корректные числа.';
    }

    if (!in_array($operation, $allowedOperations, true)) {
        return 'Ошибка: неподдерживаемая операция.';
    }

    $a = (float)$a;
    $b = (float)$b;

    if ($operation === '/' && $b == 0) {
        return 'Ошибка: деление на ноль недопустимо.';
    }

    return match ($operation) {
        '+' => $a + $b,
        '-' => $a - $b,
        '*' => $a * $b,
        '/' => $a / $b,
        '**' => $a ** $b,
    };
}

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = trim($_POST['a'] ?? '');
    $b = trim($_POST['b'] ?? '');
    $operation = $_POST['operation'] ?? '';

    $result = calculator($a, $b, $operation);
}

require 'calculator_form.php';
