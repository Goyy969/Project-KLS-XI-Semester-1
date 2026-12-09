<?php

/*
 * barcode.php - pembuat barcode Code 128 sederhana (memakai ekstensi GD)
 *
 * Contoh pemakaian:
 *   <img src="barcode.php?codetype=Code128&size=15&text=123456&print=true" alt="barcode">
 *
 * Parameter (GET):
 *   text        isi barcode (default "0")
 *   size        tinggi garis barcode dalam piksel (default 20)
 *   print       "true" untuk menampilkan teks di bawah barcode
 *   orientation "horizontal" (default) atau "vertical"
 *   sizefactor  pengali lebar garis, misalnya 2 (default 1)
 *   filepath    kalau diisi, gambar disimpan ke file itu dan tidak dikirim ke browser
 */

if (!function_exists('imagecreate')) {
    header('Content-Type: text/plain');
    die('Ekstensi GD belum aktif. Aktifkan extension=gd di php.ini lalu restart Apache.');
}

// ambil parameter
$filepath    = isset($_GET['filepath']) ? $_GET['filepath'] : '';
$text        = isset($_GET['text']) ? (string) $_GET['text'] : '0';
$size        = isset($_GET['size']) ? (int) $_GET['size'] : 20;
$orientation = isset($_GET['orientation']) ? strtolower($_GET['orientation']) : 'horizontal';
$print       = (isset($_GET['print']) && $_GET['print'] == 'true');
$sizeFactor  = isset($_GET['sizefactor']) ? (float) $_GET['sizefactor'] : 1;

if ($size < 5) {
    $size = 5;
}
if ($sizeFactor < 1) {
    $sizeFactor = 1;
}

// hanya karakter ASCII 32-126 yang bisa dipakai di Code 128 set B
$clean = '';
for ($i = 0; $i < strlen($text); $i++) {
    $ascii = ord($text[$i]);
    if ($ascii >= 32 && $ascii <= 126) {
        $clean .= $text[$i];
    }
}
if ($clean === '') {
    $clean = '0';
}
$text = $clean;

// pola garis dan spasi untuk 107 simbol Code 128 (angka = lebar modul)
$patterns = array(
    '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312',
    '132212', '221213', '221312', '231212', '112232', '122132', '122231', '113222',
    '123122', '123221', '223211', '221132', '221231', '213212', '223112', '312131',
    '311222', '321122', '321221', '312212', '322112', '322211', '212123', '212321',
    '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
    '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121',
    '313121', '211331', '231131', '213113', '213311', '213131', '311123', '311321',
    '331121', '312113', '312311', '332111', '314111', '221411', '431111', '111224',
    '111422', '121124', '121421', '141122', '141221', '112214', '112412', '122114',
    '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
    '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112',
    '421211', '212141', '214121', '412121', '111143', '111341', '131141', '114113',
    '114311', '411113', '411311', '113141', '114131', '311141', '411131', '211412',
    '211214', '211232', '2331112'
);

// susun urutan simbol: start B, karakter, checksum, stop
$codes    = array(104);
$checksum = 104;
for ($i = 0; $i < strlen($text); $i++) {
    $value    = ord($text[$i]) - 32;
    $codes[]  = $value;
    $checksum += $value * ($i + 1);
}
$codes[] = $checksum % 103;
$codes[] = 106;

// ubah simbol jadi deret modul (1 = hitam, 0 = putih)
$modules = '';
foreach ($codes as $code) {
    $pattern = $patterns[$code];
    for ($j = 0; $j < strlen($pattern); $j++) {
        $width    = (int) $pattern[$j];
        $modules .= str_repeat(($j % 2 == 0) ? '1' : '0', $width);
    }
}

// ruang kosong di kiri dan kanan
$quiet     = 10;
$modules   = str_repeat('0', $quiet) . $modules . str_repeat('0', $quiet);
$moduleW   = (int) round($sizeFactor);
$imgWidth  = strlen($modules) * $moduleW;
$textSpace = $print ? 14 : 0;
$imgHeight = $size + $textSpace;

$image = imagecreate($imgWidth, $imgHeight);
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
imagefill($image, 0, 0, $white);

// gambar garis
for ($i = 0; $i < strlen($modules); $i++) {
    if ($modules[$i] == '1') {
        imagefilledrectangle($image, $i * $moduleW, 0, ($i + 1) * $moduleW - 1, $size - 1, $black);
    }
}

// tulis teks di bawah barcode
if ($print) {
    $font   = 2;
    $textW  = imagefontwidth($font) * strlen($text);
    $textX  = (int) max(0, ($imgWidth - $textW) / 2);
    imagestring($image, $font, $textX, $size, $text, $black);
}

// putar kalau diminta vertikal
if ($orientation == 'vertical') {
    $rotated = imagerotate($image, 90, $white);
    imagedestroy($image);
    $image = $rotated;
}

// tampilkan ke browser atau simpan ke file
if ($filepath == '') {
    header('Content-Type: image/png');
    imagepng($image);
    imagedestroy($image);
} else {
    imagepng($image, $filepath);
    imagedestroy($image);
}