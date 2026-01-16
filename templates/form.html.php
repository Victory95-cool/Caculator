<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calc BMI</title>
</head>
<body>
    <h1>Caculator</h1>
    <form action="" method="post">
        Input 1: <input type="text" name="val1" size=10>
        Input 2: <input type="text" name="val2" size=10>
        <hr />
        Calculation:<br />

        <input type="radio" name="calc" value="add" checked>Add
        <input type="radio" name="calc" value="sub"> Subtract
        <input type="radio" name="calc" value="mul"> Multiply
        <input type="radio" name="calc" value="div"> Divide
        <input type="radio" name="calc" value="Area"> Area
        <input type="radio" name="calc" value="Perimeter"> Perimeter
        <input type="radio" name="calc" value="BMI"> BMI
        <input type="radio" name="calc" value="Total minutes"> Total minutes
        <input type="radio" name="calc" value="Average"> Average
        <input type="radio" name="calc" value="Max"> Max
        <br />

        <input type="submit" value="Calculate">
        <input type="reset" value="Clear">
    </form>
</body>
</html>
