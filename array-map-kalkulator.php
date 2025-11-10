<?php
// Contoh data angka
$angka1 = [10, 20, 30, 40, 50];
$angka2 = [2, 4, 6, 8, 10];

// Fungsi operasi menggunakan array_map
$penjumlahan = array_map(function($a, $b) {
    return $a + $b;
}, $angka1, $angka2);

$pengurangan = array_map(function($a, $b) {
    return $a - $b;
}, $angka1, $angka2);

$perkalian = array_map(function($a, $b) {
    return $a * $b;
}, $angka1, $angka2);

$pembagian = array_map(function($a, $b) {
    return $b != 0 ? $a / $b : "Error"; // hindari pembagian nol
}, $angka1, $angka2);

// Tampilkan hasil
echo "<h2>Kalkulator Array Map</h2>";

echo "<strong>Array 1:</strong> " . implode(", ", $angka1) . "<br>";
echo "<strong>Array 2:</strong> " . implode(", ", $angka2) . "<br><br>";

echo "<strong>Penjumlahan:</strong> " . implode(", ", $penjumlahan) . "<br>";
echo "<strong>Pengurangan:</strong> " . implode(", ", $pengurangan) . "<br>";
echo "<strong>Perkalian:</strong> " . implode(", ", $perkalian) . "<br>";
echo "<strong>Pembagian:</strong> " . implode(", ", $pembagian) . "<br>";
?>
