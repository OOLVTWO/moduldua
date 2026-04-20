<?php
/**
 * File operasi matematika
 * Berisi semua fungsi perhitungan kalkulator
 */

/**
 * Fungsi utama untuk menghitung dua bilangan
 *
 * @param float  $bil1  Bilangan pertama
 * @param float  $bil2  Bilangan kedua
 * @param string $op    Jenis operasi: tambah|kurang|kali|bagi
 * @return array        ['hasil', 'error', 'simbol', 'nama']
 */
function hitungBilangan(float $bil1, float $bil2, string $op): array {
    $hasil  = null;
    $error  = null;
    $simbol = '';
    $nama   = '';

    switch ($op) {
        case 'tambah':
            $hasil  = tambah($bil1, $bil2);
            $simbol = '+';
            $nama   = 'Penjumlahan';
            break;

        case 'kurang':
            $hasil  = kurang($bil1, $bil2);
            $simbol = '−';
            $nama   = 'Pengurangan';
            break;

        case 'kali':
            $hasil  = kali($bil1, $bil2);
            $simbol = '×';
            $nama   = 'Perkalian';
            break;

        case 'bagi':
            if ($bil2 == 0) {
                $error  = 'Pembagian dengan nol tidak diperbolehkan!';
                $simbol = '÷';
                $nama   = 'Pembagian';
            } else {
                $hasil  = bagi($bil1, $bil2);
                $simbol = '÷';
                $nama   = 'Pembagian';
            }
            break;

        default:
            $error = 'Operasi tidak dikenal.';
    }

    return compact('hasil', 'error', 'simbol', 'nama');
}

function tambah(float $a, float $b): float { return $a + $b; }
function kurang(float $a, float $b): float { return $a - $b; }
function kali(float $a, float $b): float   { return $a * $b; }
function bagi(float $a, float $b): float   { return $a / $b; }