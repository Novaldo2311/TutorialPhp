<?php
$hari = "Minggu";

// Memilih berdasarkan nilai dengan switch
switch ($hari) {
    case "Senin":
        echo "Hari kerja\n";
        break;
    case "Minggu":
        echo "Hari libur\n";
        break;
    default:
        echo "Hari lainnya\n";
}
?>