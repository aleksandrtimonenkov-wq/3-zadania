<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
</head>
<body>
    <form action="calculator.php" method="post">
        <input type="text" name="a" placeholder="Первое число" value="<?= htmlspecialchars($_POST['a'] ?? '') ?>">
        
        <select name="operation">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
            <option value="**">**</option>
        </select>
        
        <input type="text" name="b" placeholder="Второе число" value="<?= htmlspecialchars($_POST['b'] ?? '') ?>">
        <button type="submit">Вычислить</button>
    </form>

    <?php if (isset($result)): ?>
        <p><strong>Результат:</strong> <?= htmlspecialchars((string)$result) ?></p>
    <?php endif; ?>
</body>
</html>
