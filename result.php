<?php
$name = trim($_GET['name'] ?? '');
$city = trim($_GET['city'] ?? '');

if ($name !== '' && $city !== '') {
    echo htmlspecialchars($name) . ", ваш город — " . htmlspecialchars($city);
} else {
    echo 'Заполните имя и город. <a href="form.php">Вернуться к форме</a>';
}
