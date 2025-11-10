<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator (If-Else)</title>
    <style>
        body {font-family: Arial; background: #eef; padding: 30px;}
        form {background: white; padding: 20px; width: 300px; border-radius: 8px;}
        input, select {width: 100%; padding: 8px; margin: 8px 0;}
        button {padding: 10px; background: purple; color: white; border: none; width: 100%; border-radius: 5px;}
    </style>
</head>
<body>

<h2>Kalkulator (If-Else)</h2>

<form method="post">
    <input type="number" name="angka1" placeholder="Angka 1" required>
    <select name="operator" required>
        <option value="+">+</option>
        <option value="-">−</option>
        <option value="*">×</option>
        <option value="/">÷</option>
    </select>
    <input type="number" name="angka2" placeholder="Angka 2" required>
    <button type="submit" name="hitung">Hitung</button>
</form>

<?php
if (isset($_POST['hitung'])) {
    $a = $_POST['angka1'];
    $b = $_POST['angka2'];
    $op = $_POST['operator'];
    $hasil = 0;

    if ($op == "+") {
        $hasil = $a + $b;
    } elseif ($op == "-") {
        $hasil = $a - $b;
    } elseif ($op == "*") {
        $hasil = $a * $b;
    } elseif ($op == "/") {
        $hasil = ($b != 0) ? $a / $b : "Error (bagi 0)";
    } else {
        $hasil = "Operator tidak valid";
    }

    echo "<h3>Hasil: $hasil</h3>";
}
?>

</body>
</html>
