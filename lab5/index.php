<?php
// -----------------------------
// Определяем тип отображения (table / block)
// По умолчанию — табличный
// -----------------------------
$type = 'table';

if (isset($_GET['type'])) {
  if ($_GET['type'] == 'table') {
    $type = "table";
  } elseif ($_GET['type'] == 'block') {
    $type = "block";
  }
}

// -----------------------------
// Получаем число (num) из URL
// Приводим к integer для безопасности
// -----------------------------
$num = isset($_GET['num']) ? (int)$_GET['num'] : 0;

// Ограничиваем диапазон от 0 до 9
if ($num < 0 || $num > 9) $num = 0;

// -----------------------------
// Заголовок страницы
// -----------------------------
$menuTitle = $num == 0 
  ? 'Вся таблица умножения' 
  : "Таблица умножения на {$num}";


date_default_timezone_set('Europe/Moscow');

// Текущая дата и время
$currentDateTime = date('d.m.Y H:i:s');
?>

<!doctype html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Нурыев М 241-353 ЛР-5</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>

  <!-- ================= HEADER ================= -->
  <header>
    <div>
      <img src="./logo.png" alt="" width="90">
      <span>Нурыев М 241-353 ЛР-5</span>
    </div>

    <!-- Переключение типа верстки -->
    <div class="right">
      <h3>Тип вёрстки</h3>

      <a href="./index.php?type=table<?php echo $num ? "&num={$num}" : ''; ?>"
         <?php echo ($type == "table") ? "class='active'" : ""; ?>>
         Табличная
      </a>

      <a href="./index.php?type=block<?php echo $num ? "&num={$num}" : ''; ?>"
         <?php echo ($type == "block") ? "class='active'" : ""; ?>>
         Блочная
      </a>
    </div>
  </header>

  <!-- ================= MAIN ================= -->
  <main>

    <!-- ===== ЛЕВОЕ МЕНЮ ===== -->
    <div class="menu">
      <h3>Таблица умножения</h3>

      <!-- Показать всё -->
      <a href="./index.php?type=<?php echo $type; ?>"
         <?php echo $num == 0 ? "class='active'" : ""; ?>>
         Всё
      </a>

      <!-- Кнопки 2–9 -->
      <?php for ($i = 2; $i <= 9; $i++): ?>
        <a href="./index.php?<?php echo (isset($_GET['type'])) ? 'type=' . $type . '&num=' . $i : 'num=' . $i; ?>"
           <?php echo ($num == $i) ? 'class="active"' : ''; ?>>
           <?php echo $i; ?>
        </a>
      <?php endfor; ?>
    </div>

    <!-- ===== ТАБЛИЦА УМНОЖЕНИЯ ===== -->
    <div class="multiplication_table">
      <h2><?php echo $menuTitle; ?></h2>

      <!-- ================= TABLE VERSION ================= -->
      <?php if ($type == 'table'): ?>

        <table class="mult-table">

          <!-- Полная таблица -->
          <?php if ($num == 0): ?>

            <?php for ($i = 1; $i <= 8; $i++): ?>
              <tr>
                <?php for ($j = 2; $j <= 9; $j++): ?>
                  <td>
                    <a href="./index.php?num=<?php echo $j; ?>"><?php echo $j; ?></a> ×
                    <a href="./index.php?num=<?php echo $i; ?>"><?php echo $i; ?></a> =
                    <a href="./index.php?num=<?php echo $i * $j; ?>"><?php echo $i * $j; ?></a>
                  </td>
                <?php endfor; ?>
              </tr>
            <?php endfor; ?>

          <!-- Таблица конкретного числа -->
          <?php else: ?>

            <?php for ($i = 1; $i <= 10; $i++): ?>
              <tr>
                <td>
                  <a href="./index.php?num=<?php echo $num; ?>"><?php echo $num; ?></a> ×
                  <a href="./index.php?num=<?php echo $i; ?>"><?php echo $i; ?></a> =
                  <a href="./index.php?num=<?php echo $num * $i; ?>"><?php echo $num * $i; ?></a>
                </td>
              </tr>
            <?php endfor; ?>

          <?php endif; ?>

        </table>

      <!-- ================= BLOCK VERSION ================= -->
      <?php else: ?>

        <div class="block-table">

          <!-- Полная таблица -->
          <?php if ($num == 0): ?>

            <?php for ($i = 1; $i <= 8; $i++): ?>
              <div class="block-row">
                <?php for ($j = 2; $j <= 9; $j++): ?>
                  <div class="block-cell">
                    <a href="./index.php?num=<?php echo $j; ?>"><?php echo $j; ?></a> ×
                    <a href="./index.php?num=<?php echo $i; ?>"><?php echo $i; ?></a> =
                    <a href="./index.php?num=<?php echo $i * $j; ?>"><?php echo $i * $j; ?></a>
                  </div>
                <?php endfor; ?>
              </div>
            <?php endfor; ?>

          <!-- Таблица конкретного числа -->
          <?php else: ?>

            <?php for ($i = 1; $i <= 10; $i++): ?>
              <div class="block-row">
                <div class="block-cell large">
                  <a href="./index.php?num=<?php echo $num; ?>"><?php echo $num; ?></a> ×
                  <a href="./index.php?num=<?php echo $i; ?>"><?php echo $i; ?></a> =
                  <a href="./index.php?num=<?php echo $num * $i; ?>"><?php echo $num * $i; ?></a>
                </div>
              </div>
            <?php endfor; ?>

          <?php endif; ?>

        </div>

      <?php endif; ?>
    </div>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer>
    <span>Тип вёрстки: <?php echo $type == 'table' ? 'Табличная' : 'Блочная'; ?></span>
    <span><?php echo $menuTitle; ?></span>
    <span><?php echo $currentDateTime; ?></span>
  </footer>

</body>
</html>