<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../../css/CalcStyle.css">
    <title>Калькулятор</title>
</head>
<body>
<?php
$result = "";
$num1 = $_POST["num1"];
$num2 = $_POST["num2"];
$operation = $_POST["operation"];

?>
<h2>Kалькулятор</h2>
<form method="post" action="">
    <label>Введите первое число</label>
    <label id="second">Введите второе число</label>
    <br/>
    <input type="number" name="num1">
    <select name="operation">
        <option value="+">"+"</option>
        <option value="-">"-"</option>
        <option value="*">"*"</option>
        <option value="/">"/"</option>
        <option value="2²">"2²"</option>
        <option value="√">"√"</option>
    </select>
    <input type="number" name="num2">
    <button type="submit" value="Вычислить">Результат</button>
    <p>Ответ: <?php switch ($operation){
            case "+":
                $result = $num1 + $num2;
                break;
            case "-":
                $result = $num1 - $num2;
                break;
            case "*":
                $result = $num1 * $num2;
                break;
            case "/":
                $result = $num1 / $num2;
                break;
            case "2²":
                $result = 1;
                for ($i = 1; $i <= $num2; $i++)
                {
                    $result = $result * $num1;
                }
                break;
            case "√":
                $result = sqrt($num1);
                break;
            default:
                $result = "Неверная операция";
                break;
        }
        echo $result?> </p>
    <p>История</p>
    <?php
    $historyFile = 'history.txt';
    $historyDate = date("Y-m-d H:i:s". "- $num1 $operation $num2 = $result\n");
    file_put_contents($historyFile, $historyDate, FILE_APPEND);

    $history = file_get_contents('history.txt');
    echo "<pre> $history<pre>";
    ?>
</form>
</body>
</html>
