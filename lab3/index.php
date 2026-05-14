<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Нурыев М 241-353 ЛР-3</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
    date_default_timezone_set('Europe/Moscow');


    // Получаем текущее значение строки из GET-параметра 'store'
    // Если параметр не передан (первая загрузка) — делаем пустую строку
    $store = isset($_GET['store']) ? $_GET['store'] : '';

    // Проверяем, была ли нажата какая-либо кнопка
    if (isset($_GET['key'])) {

        if ($_GET['key'] === 'reset') {
            // Если нажата кнопка "СБРОС" — очищаем строку
            $store = '';
        } else {
            // Если нажата кнопка с цифрой — добавляем её к текущей строке
            $store .= $_GET['key'];
        }
    }

    // Счётчик всех нажатий кнопок
    // Берём значение из GET, если его нет — начинаем с 0
    $total_clicks = isset($_GET['clicks']) ? (int)$_GET['clicks'] : 0;

    // Если была нажата любая кнопка — увеличиваем счётчик
    if (isset($_GET['key'])) {
        $total_clicks++;
    }
?>

<header>
    <div class="header-inner">
        <img src="logo.png" alt="Логотип университета" class="logo">
        <div class="header-text">
            <div class="line1">Нурыев М, группа 241-353</div>
            <div class="line2">Лабораторная работа № А-3 • Виртуальная клавиатура</div>
        </div>
    </div>
</header>

<main>
    <h1>Виртуальная клавиатура</h1>
    
    <div class="calculator-container">
        
        <!-- Окно просмотра результата (по ТЗ — тег <div>) -->
        <div class="result-window <?php echo empty($store) ? 'empty' : ''; ?>">
            <?php 
                // Если строка пустая — показываем подсказку, иначе выводим введённые цифры
                echo empty($store) ? 'Ожидание ввода...' : htmlspecialchars($store); 
            ?>
        </div>

        <!-- Блок с кнопками -->
        <div class="buttons-grid">
            
            <?php 
            // Генерируем кнопки с цифрами от 1 до 9
            for ($i = 1; $i <= 9; $i++): 
            ?>
                <!-- При нажатии передаём:
                     key   — какая цифра нажата
                     store — текущее значение (чтобы не потерять предыдущие цифры)
                     clicks — счётчик нажатий -->
                <a href="?key=<?php echo $i; ?>&store=<?php echo urlencode($store); ?>&clicks=<?php echo $total_clicks; ?>" 
                   class="digit-btn"><?php echo $i; ?></a>
            <?php endfor; ?>

            <!-- Кнопка 0 -->
            <a href="?key=0&store=<?php echo urlencode($store); ?>&clicks=<?php echo $total_clicks; ?>" 
               class="digit-btn">0</a>

            <!-- Кнопка СБРОС -->
            <a href="?key=reset&store=&clicks=<?php echo $total_clicks; ?>" 
               class="reset-btn">СБРОС</a>

        </div>
    </div>
</main>

<footer>
    <div class="footer-inner">
        <div>Нурыев М, группа 241-353 • ЛР А-3</div>
        <div>Всего нажатий: <strong><?php echo $total_clicks; ?></strong></div>
    </div>
</footer>

</body>
</html>