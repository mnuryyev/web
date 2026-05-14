<?php
$full_title = "Нурыев М, группа 241-353. Лабораторная работа № А-1. Футбол";

date_default_timezone_set('Europe/Moscow');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $full_title; ?></title>
    <style>
        body {margin:0; padding:90px 20px 70px; font-family:Arial,sans-serif; background:#f4f4f4; color:#333; line-height:1.6;}
        header {position:fixed; top:0; left:0; width:100%; height:70px; background:#006400; color:white; display:flex; align-items:center; justify-content:space-between; padding:0 30px; box-shadow:0 4px 10px rgba(0,0,0,0.3); z-index:1000;}
        header h1 {margin:0; font-size:26px;}
        nav {display:flex; gap:8px;}
        nav a {color:white; text-decoration:none; padding:12px 22px; font-size:18px; border-radius:6px; transition:0.3s;}
        nav a:hover {background:#228B22; color:#ffeb3b;}
        nav a.selected_menu {background:#228B22; color:#ffeb3b; font-weight:bold; box-shadow:0 0 10px #ffeb3b;}
        main {max-width:1100px; margin:0 auto;}
        h1,h2 {color:#006400;}
        table {width:100%; border-collapse:collapse; margin:25px 0; background:white;}
        th,td {border:2px solid #006400; padding:12px; text-align:center;}
        th {background:#006400; color:white;}
        img {max-width:100%; height:auto; display:block; margin:15px auto; border:4px solid #006400; border-radius:10px;}
        footer {position:fixed; bottom:0; left:0; width:100%; height:50px; background:#4d4d4d; color:#ddd; display:flex; align-items:center; justify-content:center; font-size:15px; z-index:1000;}
        p {text-align:justify; font-size:17px;}
    </style>
</head>
<body>

<header>
    <h1>Спортивный портал</h1>
    <nav>
        <a href="<?php $name='Главная'; $link='index.php'; $current_page=false; echo $link; ?>"<?php if($current_page) echo ' class="selected_menu"'; echo '>'; echo $name; ?></a>
        <a href="<?php $name='Футбол'; $link='football.php'; $current_page=true; echo $link; ?>"<?php if($current_page) echo ' class="selected_menu"'; echo '>'; echo $name; ?></a>
        <a href="<?php $name='Баскетбол'; $link='basketball.php'; $current_page=false; echo $link; ?>"<?php if($current_page) echo ' class="selected_menu"'; echo '>'; echo $name; ?></a>
    </nav>
</header>

<main>
    <h1>Футбол — король спорта!</h1>
    <p>Самый популярный вид спорта в мире. Более 250 миллионов человек играют в него регулярно.</p>
    <p>В России футбол — национальный вид спорта. РПЛ, сборная России, Лига Чемпионов — следи за главными матчами.</p>
    <p>Дополнительный текст для объёма (>1 Кб): Футбол учит командной игре, дисциплине и умению быстро принимать решения. Многие звёзды мирового футбола начинали свой путь с обычных дворовых матчей. На нашем портале ты всегда найдёшь свежие новости, результаты и статистику.</p>

    <h2>Топ-клубы РПЛ</h2>
    <table>
        <?php echo '<tr><th>Клуб</th><th>Город</th><th>Достижения</th></tr>'; ?>
        <tr>
            <td><?php echo 'Зенит'; ?></td>
            <td><?php echo 'Санкт-Петербург'; ?></td>
            <td><?php echo 'Многократный чемпион РПЛ'; ?></td>
        </tr>
    </table>

    <h2>Фотографии</h2>
    <p>Динамическая фотография (меняется каждую секунду):</p>
    <?php echo '<img src="fotos/foto'.(date('s')%2+1).'.jpg?v='.date('s').'" alt="Меняющаяся фотография футбола" width="480">'; ?>
    <p>Статическая фотография:</p>
    <img src="fotos/foto_static.jpg" alt="Статическая фотография футбола" width="480">
</main>

<footer>Сформировано <?php echo date('d.m.Y в H-i:s'); ?></footer>
</body>
</html>