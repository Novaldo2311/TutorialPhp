<?php

$dataDiri = array(
    "nama" => "Eko Kurniawan",
    "umur" => 35,
    "alamat" => array(
        "jalan" => "Jl. Contoh No. 123",
        "kota" => "Jakarta",
        "negara" => "Indonesia"
    ),
    "keahlian" => array("PHP", "MySQL", "JavaScript")
);

var_dump($dataDiri);


echo "Nama: " . $dataDiri["nama"] . "\n";
echo "Kota: " . $dataDiri["alamat"]["kota"] . "\n";
echo "Keahlian pertama: " . $dataDiri["keahlian"][0] . "\n";

?>