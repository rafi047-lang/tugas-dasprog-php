<?php

// Array biasa / indexed array
$nama = ["Rafi", "Nugraha"];

var_dump($nama);

echo "Nama pertama : ";
echo $nama[0];
echo "\n";


// Array campuran
$data = ["Rafi Nugraha", 17, true];

var_dump($data);


// Associative Array
$mahasiswa = [
    "nama" => "Rafi Nugraha",
    "umur" => 17,
    "jurusan" => "PPLG"
];

var_dump($mahasiswa);

echo "Nama Mahasiswa : ";
echo $mahasiswa["nama"];
echo "\n";