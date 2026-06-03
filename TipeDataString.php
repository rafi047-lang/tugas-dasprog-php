<?php

echo 'nama : ';
echo 'Rafi Nugraha';
echo "\n";

echo "Name : ";
echo "Rafi\t Nugraha\n";

// Heredoc
echo <<<Rafi
Selamat belajar PHP
sekarang, kita belajar tipe data string
ini adalah cara ke-3 membuat string
bisa menggunakan heredoc
Rafi;

echo "\n";

// Nowdoc
echo <<<'Rafi'
Selamat belajar PHP
sekarang, kita belajar tipe data string
ini adalah cara ke-3 membuat string
bisa menggunakan nowdoc
Rafi;