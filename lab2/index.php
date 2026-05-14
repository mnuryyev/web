<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Нурыев М ЛР А-2 Вариант 6</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php
date_default_timezone_set('Europe/Moscow');
?>

<header>
    <div class="header-inner">
        <img src="img/logo.jpg" alt="Логотип университета">
        <div class="header-text">
            <div class="line1">Нурыев М, группа 241-353 · Лабораторная работа № А-2 · Вариант 6</div>
            <div class="line2">Циклы и условия. Табулирование функции (функция варианта 6)</div>
        </div>
    </div>
</header>

<main>
    <h1>Табулирование функции f(x)</h1>
    <p class="code-note">
        Результаты вычислений формируются PHP-кодом. Округление: до 3 знаков после запятой.
    </p>

    <?php

    $x = -10;          // начальное значение аргумента
    $encounting = 40;  // количество вычисляемых значений
    $step = 1;         // шаг изменения аргумента
    $min_value = -1000;
    $max_value = 1000;
    $type = 'E';       // A, B, C, D, E

    $sum = 0.0;
    $count_numeric = 0;
    $minF = null;
    $maxF = null;

    // Начало верстки
    if ($type == 'B') echo '<ul>';
    if ($type == 'C') echo '<ol>';
    if ($type == 'D') {
        echo '<table class="tableD">';
        echo '<tr><th>#</th><th>x</th><th>f(x)</th></tr>';
    }
    if ($type == 'E') echo '<div class="blocksE">';

    for ($i = 0; $i < $encounting; $i++, $x += $step) {

 

        if ($x <= 10) {
            $f = $x * $x * 0.33 + 4;
            $f = round($f, 3);
        } elseif ($x < 20) {
            $f = 18 * $x - 3;
            $f = round($f, 3);
        } else {
            if ($x == 20) {
                $f = 'error';
            } else {
                $f = 1 / ($x * 0.1 - 2) + 3;
                $f = round($f, 3);
            }
        }

        // Статистика только по числовым значениям
        if ($f !== 'error') {
            $sum += $f;
            $count_numeric++;

            if ($minF === null || $f < $minF) $minF = $f;
            if ($maxF === null || $f > $maxF) $maxF = $f;
        }

        // Вывод
        $line = "f($x) = $f";

        switch ($type) {
            case 'A':
                if ($i > 0) echo '<br>';
                echo $line;
                break;

            case 'B':
                echo '<li>' . $line . '</li>';
                break;

            case 'C':
                echo '<li>' . $line . '</li>';
                break;

            case 'D':
                echo '<tr><td>' . ($i + 1) . '</td><td>' . $x . '</td><td>' . $f . '</td></tr>';
                break;

            case 'E':
                echo '<div class="blockE">' . $line . '</div>';
                break;

            default:
                if ($i > 0) echo '<br>';
                echo $line;
        }

        // Остановка при выходе за пределы
        if ($f !== 'error') {
            if ($f >= $max_value || $f < $min_value) {
                break;
            }
        }
    }

    if ($type == 'B') echo '</ul>';
    if ($type == 'C') echo '</ol>';
    if ($type == 'D') echo '</table>';
    if ($type == 'E') echo '</div>';

    $avg = ($count_numeric > 0) ? round($sum / $count_numeric, 3) : 0;
    ?>

    <div class="stats">
        <strong>Статистика по числовым значениям функции</strong><br>
        Сумма: <?php echo round($sum, 3); ?><br>
        Среднее арифметическое: <?php echo $avg; ?><br>
        Минимум: <?php echo $minF ?? '—'; ?><br>
        Максимум: <?php echo $maxF ?? '—'; ?><br>
        Количество числовых значений: <?php echo $count_numeric; ?>
    </div>
</main>

<footer>
    <div class="footer-inner">
        <div>Нурыев М, группа 241-353</div>
        <div>
            <?php
            $typeName = match($type) {
                'A' => 'A — простая текстовая верстка',
                'B' => 'B — маркированный список',
                'C' => 'C — нумерованный список',
                'D' => 'D — табличная верстка',
                'E' => 'E — блочная верстка',
                default => 'Неизвестный тип верстки'
            };
            echo $typeName;
            ?>
        </div>
    </div>
</footer>

</body>
</html>