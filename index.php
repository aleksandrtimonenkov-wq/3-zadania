<?php
$name = trim($_GET['name'] ?? '');

if ($name !== '') {
    echo "Привет, " . htmlspecialchars($name) . "!";
} else {
    echo "Привет, гость!";
}
