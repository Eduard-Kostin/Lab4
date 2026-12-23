<?php
// Показуємо всі помилки під час розробки (тема з лекції)
error_reporting(E_ALL);

$filename = 'counter.txt'; // файл, де зберігається кількість показів
$count = 0;                // початкове значення лічильника

// Якщо файл існує і не порожній — читаємо з нього число
if (file_exists($filename)) {
    $size = filesize($filename);
    if ($size > 0) {
        $fp = fopen($filename, 'r');
        if ($fp !== false) {
            $content = fread($fp, $size);
            fclose($fp);
            $count = (int) trim($content);
        }
    }
}

// Збільшення лічильника на 1
$count++;

// Запис нового значення назад у файл
$fp = fopen($filename, 'w');
if ($fp !== false) {
    fwrite($fp, (string) $count);
    fclose($fp);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <title>Лабораторна робота №4. Варіант 1</title>
    <link rel="icon" href="data:,">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            text-align: center;
            padding-top: 60px;
        }
        .box {
            display: inline-block;
            background: #ffffff;
            border: 2px solid #ccc;
            border-radius: 8px;
            padding: 30px 45px;
        }
        .count {
            font-size: 48px;
            color: #1d4ed8;
            margin: 15px 0;
        }
        a {
            color: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Лічильник показів сторінки</h1>
        <p class="count"><?php echo $count; ?></p>
        <p>Оновіть сторінку (F5), щоб збільшити число на 1.</p>
        <p><a href="info.php">Перевірити роботу PHP (phpinfo)</a></p>
    </div>
</body>
</html>