<?php
if (!isset($_POST['val1'])) {
    include 'templates/form.html.php';
} else {
    $val1 = $_POST['val1'];
    $val2 = $_POST['val2'];
    $calc = $_POST['calc'];

    switch ($calc) {
    case "add":$result = $val1 + $val2;
        break;
    case "sub":$result = $val1 - $val2;
        break;
    case "mul":$result = $val1 * $val2;
        break;
    case "div":$result = $val1 / $val2;
        break;
    case "Area":$result = $val1 * $val2;
        break;
    case "BMI":$result = $val2 / (($val1/100) * ($val1/100));
        break;
    case "Perimeter":$result = 2 * ($val1 + $val2);
        break;
    case "Total minutes":$result = $val1 * 60 + $val2;
        break;
    case "Average":$result = ($val1 + $val2) / 2;
        break;
    case "Max":$result = max($val1, $val2);
        break;
    }
    $output = "Caculation result: " . 
    htmlspecialchars($result, ENT_QUOTES, 'UTF-8') . ".";
    
    include 'templates/result.html.php';
}
?>
