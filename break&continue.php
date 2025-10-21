<?php
// Penggunaan break dan continue
for ($i = 1; $i <= 10; $i++) {
    if ($i == 3) {
        continue; // Lewati iterasi ke-3
    }
    if ($i == 7) {
        break;    // Hentikan loop saat i = 7
    }
    echo "Iterasi ke: " . $i . "\n";
}
?>