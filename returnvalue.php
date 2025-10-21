<?php
// Fungsi dengan nilai kembalian
function kali($angka1, $angka2) {
    $hasil = $angka1 * $angka2;
    return $hasil;
}

// Memanggil fungsi dan mendapatkan nilai kembalian
$hasilPerkalian = kali(5, 3);
echo "Hasil perkalian: " . $hasilPerkalian . "\n";
?>