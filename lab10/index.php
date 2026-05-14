<?php
session_start();

session_unset();
session_destroy();

session_start();

// Инициализация истории
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

$result = '';
$error = '';
$expression = '';

/*
|--------------------------------------------------------------------------
| Проверка числа
|--------------------------------------------------------------------------
*/
function isNumberString($x)
{
    if ($x === '') return false;

    return is_numeric($x);
}

/*
|--------------------------------------------------------------------------
| Проверка скобок
|--------------------------------------------------------------------------
*/
function SqValidator($val)
{
    $open = 0;

    for ($i = 0; $i < strlen($val); $i++) {

        if ($val[$i] == '(') {
            $open++;
        }

        if ($val[$i] == ')') {
            $open--;

            if ($open < 0) {
                return false;
            }
        }
    }

    return $open == 0;
}

/*
|--------------------------------------------------------------------------
| Удаление пробелов
|--------------------------------------------------------------------------
*/
function removeSpaces($str)
{
    $res = '';

    for ($i = 0; $i < strlen($str); $i++) {

        if ($str[$i] != ' ') {
            $res .= $str[$i];
        }
    }

    return $res;
}

/*
|--------------------------------------------------------------------------
| Разбиение по оператору с учётом:
| - скобок
| - унарного минуса
|--------------------------------------------------------------------------
*/
function splitByOperator($string, $operator)
{
    $result = [];
    $current = '';

    $depth = 0;

    for ($i = 0; $i < strlen($string); $i++) {

        $char = $string[$i];

        if ($char == '(') $depth++;
        if ($char == ')') $depth--;

        // Разделяем только вне скобок
        if ($char == $operator && $depth == 0) {

            // Унарный минус
            if ($operator == '-') {

                if ($i == 0) {
                    $current .= $char;
                    continue;
                }

                $prev = $string[$i - 1];

                if (
                    $prev == '+' ||
                    $prev == '-' ||
                    $prev == '*' ||
                    $prev == '/' ||
                    $prev == '('
                ) {
                    $current .= $char;
                    continue;
                }
            }

            $result[] = $current;
            $current = '';
        } else {
            $current .= $char;
        }
    }

    $result[] = $current;

    return $result;
}

/*
|--------------------------------------------------------------------------
| Красивый вывод числа
|--------------------------------------------------------------------------
*/
function numberToString($num)
{
    if ((int)$num == $num) {
        return (string)((int)$num);
    }

    return rtrim(rtrim((string)$num, '0'), '.');
}

/*
|--------------------------------------------------------------------------
| Основной калькулятор
|--------------------------------------------------------------------------
*/
function calculate($val)
{
    $val = removeSpaces($val);

    if ($val == '') {
        return 'Пустое выражение';
    }

    // Замена ":" на "/"
    $new_val = '';

    for ($i = 0; $i < strlen($val); $i++) {

        if ($val[$i] == ':') {
            $new_val .= '/';
        } else {
            $new_val .= $val[$i];
        }
    }

    $val = $new_val;

    /*
    |--------------------------------------------------------------------------
    | Если число
    |--------------------------------------------------------------------------
    */
    if (isNumberString($val)) {
        return $val;
    }

    /*
    |--------------------------------------------------------------------------
    | Скобки
    |--------------------------------------------------------------------------
    */
    if ($val[0] == '(' && $val[strlen($val)-1] == ')') {

        $depth = 0;
        $ok = true;

        for ($i = 0; $i < strlen($val)-1; $i++) {

            if ($val[$i] == '(') $depth++;
            if ($val[$i] == ')') $depth--;

            if ($depth == 0) {
                $ok = false;
                break;
            }
        }

        if ($ok) {
            return calculate(substr($val, 1, -1));
        }
    }

    /*
    |--------------------------------------------------------------------------
    | +
    |--------------------------------------------------------------------------
    */
    $args = splitByOperator($val, '+');

    if (count($args) > 1) {

        $sum = 0;

        foreach ($args as $arg) {

            $res = calculate($arg);

            if (!isNumberString($res)) {
                return $res;
            }

            $sum += (float)$res;
        }

        return numberToString($sum);
    }

    /*
    |--------------------------------------------------------------------------
    | -
    |--------------------------------------------------------------------------
    */
    $args = splitByOperator($val, '-');

    if (count($args) > 1) {

        $first = calculate($args[0]);

        if (!isNumberString($first)) {
            return $first;
        }

        $sub = (float)$first;

        for ($i = 1; $i < count($args); $i++) {

            $res = calculate($args[$i]);

            if (!isNumberString($res)) {
                return $res;
            }

            $sub -= (float)$res;
        }

        return numberToString($sub);
    }

    /*
    |--------------------------------------------------------------------------
    | *
    |--------------------------------------------------------------------------
    */
    $args = splitByOperator($val, '*');

    if (count($args) > 1) {

        $mul = 1;

        foreach ($args as $arg) {

            $res = calculate($arg);

            if (!isNumberString($res)) {
                return $res;
            }

            $mul *= (float)$res;
        }

        return numberToString($mul);
    }

    /*
    |--------------------------------------------------------------------------
    | /
    |--------------------------------------------------------------------------
    */
    $args = splitByOperator($val, '/');

    if (count($args) > 1) {

        $first = calculate($args[0]);

        if (!isNumberString($first)) {
            return $first;
        }

        $div = (float)$first;

        for ($i = 1; $i < count($args); $i++) {

            $res = calculate($args[$i]);

            if (!isNumberString($res)) {
                return $res;
            }

            if ((float)$res == 0) {
                return 'Деление на ноль';
            }

            $div /= (float)$res;
        }

        return numberToString($div);
    }

    return 'Ошибка в выражении';
}

/*
|--------------------------------------------------------------------------
| POST
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $expression = trim($_POST['val']);

    if (!SqValidator($expression)) {

        $error = 'Неправильная расстановка скобок';

    } else {

        $res = calculate($expression);

        if (isNumberString($res)) {

            $result = $res;

            $_SESSION['history'][] =
                $expression . ' = ' . $result;

        } else {

            $error = $res;

            $_SESSION['history'][] =
                $expression . ' = ERROR (' . $error . ')';
        }
    }
}
?>

<!doctype html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>

    <style>

        body{
            font-family: Arial;
            background:#f5f5f5;
            margin:0;
            padding:40px;
            text-align:center;
        }

        .box{
            background:white;
            max-width:700px;
            margin:auto;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

        input{
            width:80%;
            padding:12px;
            font-size:18px;
            border-radius:8px;
            border:1px solid #ccc;
        }

        button{
            margin-top:15px;
            padding:12px 20px;
            font-size:18px;
            border:none;
            background:#0a2f1f;
            color:white;
            border-radius:8px;
            cursor:pointer;
        }

        .result{
            margin-top:20px;
            padding:15px;
            border-radius:8px;
            background:#e8ffe8;
            color:#006600;
            font-size:20px;
        }

        .error{
            margin-top:20px;
            padding:15px;
            border-radius:8px;
            background:#ffe8e8;
            color:#cc0000;
            font-size:20px;
        }

        .history{
            text-align:left;
            margin-top:30px;
        }

        .history-item{
            padding:8px;
            border-bottom:1px solid #ddd;
        }

    </style>
</head>

<body>

<div class="box">

    <h1>Арифметический калькулятор</h1>

    <form method="POST">

        <input
            type="text"
            name="val"
            placeholder="Например: -3+24*(-3)"
            value="<?php echo htmlspecialchars($expression); ?>"
            required
        >

        <br>

        <button type="submit">
            Вычислить
        </button>

    </form>

    <?php if($result != ''): ?>

        <div class="result">

            <?php
                echo htmlspecialchars($expression)
                    . ' = '
                    . htmlspecialchars($result);
            ?>

        </div>

    <?php endif; ?>

    <?php if($error != ''): ?>

        <div class="error">

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php endif; ?>

    <?php if(!empty($_SESSION['history'])): ?>

        <div class="history">

            <h2>История вычислений</h2>

            <?php for($i = count($_SESSION['history']) - 1; $i >= 0; $i--): ?>

                <div class="history-item">

                    <?php
                        echo htmlspecialchars($_SESSION['history'][$i]);
                    ?>

                </div>

            <?php endfor; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>