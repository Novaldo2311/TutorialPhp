<?php
$teks = "Belajar PHP Dasar";

// Manipulasi string
$panjang = strlen($teks);        // Menghitung panjang string
$posisi = strpos($teks, "PHP"); // Mencari posisi substring

echo "Panjang teks: " . $panjang . "\n";
echo "Posisi 'PHP': " . $posisi . "\n";
?>