<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator (eval)</title>
    <style>
        body {font-family: Arial; background: #f4f4f4; padding: 30px;}
        form {background: white; padding: 20px; width: 300px; border-radius: 8px;}
        input[type=text] {width: 100%; padding: 8px; margin-bottom: 10px;}
        button {padding: 10px; width: 100%; background: green; color: white; border: none; border-radius: 5px;}
    </style>
</head>
<body>

<h2>Kalkulator (eval)</h2>
<form method="post">
    <input type="text" name="ekspresi" placeholder="Contoh: 2+3*4" required>
    <button type="submit">Hitung</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ekspresi = $_POST['ekspresi'];
    // Hanya izinkan angka dan operator dasar
    if (preg_match('/^[0-9+\-*/(). ]+$/', $ekspresi)) {
        $hasil = eval("return $ekspresi;");
        echo "<h3>Hasil: $hasil</h3>";
    } else {
        echo "<h3 style='color:red;'>Ekspresi tidak valid!</h3>";
    }
}
?>

</body>
</html>
