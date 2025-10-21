<?php
// Penggunaan goto (sebaiknya dihindari)
echo "Mulai\n";
goto loncat;
echo "Baris ini tidak akan dieksekusi\n";

loncat:
echo "Melompat ke sini!\n";
?>