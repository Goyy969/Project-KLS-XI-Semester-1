<?php
// barcode.php - pembuat barcode Code128 sederhana (satu file, tanpa library, memakai ekstensi GD)
//
// Contoh pemakaian (sama seperti di modul):
//   barcode.php?codetype=Code128&size=40&text=123456&print=true
//
// Parameter:
//   text       = isi barcode
//   size       = tinggi garis barcode dalam piksel (default 40)
//   sizefactor = lebar tiap garis terkecil (default 2)
//   print      = true  -> tampilkan teks di bawah barcode
//   codetype   = diabaikan (selalu Code128)

if (!function_exists('imagecreatetruecolor')) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "Ekstensi GD belum aktif. Aktifkan extension=gd di php.ini lalu restart Apache.";
    exit;
}

$text   = isset($_GET['text']) ? trim((string)$_GET['text']) : '';
$height = isset($_GET['size']) ? (int)$_GET['size'] : 40;
$factor = isset($_GET['sizefactor']) ? (int)round((float)$_GET['sizefactor']) : 2;
$print  = isset($_GET['print']) && strtolower((string)$_GET['print']) === 'true';

// batasi nilai supaya wajar
if ($height < 10)  { $height = 10; }
if ($height > 300) { $height = 300; }
if ($factor < 1)   { $factor = 1; }
if ($factor > 8)   { $factor = 8; }

// hanya karakter ASCII 32-126 yang boleh (Code128 set B)
$text = preg_replace('/[^\x20-\x7E]/', '', $text);

// jika kosong, tampilkan gambar kecil berisi keterangan
if ($text === '') {
    $img   = imagecreatetruecolor(160, 24);
    $white = imagecolorallocate($img, 255, 255, 255);
    $red   = imagecolorallocate($img, 200, 0, 0);
    imagefilledrectangle($img, 0, 0, 159, 23, $white);
    imagestring($img, 2, 6, 5, 'Barcode kosong', $red);
    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    exit;
}

// pola Code128: urutan lebar garis, ruang, garis, ruang, ... (nilai 0-106)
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

// susun kode: semua angka (jumlah genap, minimal 4) memakai Code C, selain itu Code B
$codes = array();
if (ctype_digit($text) && strlen($text) % 2 === 0 && strlen($text) >= 4) {
    $codes[] = 105; // Start C
    for ($i = 0; $i < strlen($text); $i += 2) {
        $codes[] = (int)substr($text, $i, 2);
    }
} else {
    $codes[] = 104; // Start B
    for ($i = 0; $i < strlen($text); $i++) {
        $codes[] = ord($text[$i]) - 32;
    }
}

// hitung checksum
$sum = $codes[0];
for ($i = 1; $i < count($codes); $i++) {
    $sum += $i * $codes[$i];
}
$codes[] = $sum % 103;
$codes[] = 106; // Stop

// hitung lebar gambar
$modules = 0;
foreach ($codes as $code) {
    $modules += array_sum(str_split($patterns[$code]));
}
$quiet      = 10 * $factor;                 // area kosong kiri dan kanan
$width      = $modules * $factor + 2 * $quiet;
$textHeight = $print ? 16 : 0;
$imgHeight  = $height + $textHeight;

$img   = imagecreatetruecolor($width, $imgHeight);
$white = imagecolorallocate($img, 255, 255, 255);
$black = imagecolorallocate($img, 0, 0, 0);
imagefilledrectangle($img, 0, 0, $width - 1, $imgHeight - 1, $white);

// gambar garis-garis barcode
$x = $quiet;
foreach ($codes as $code) {
    $widths = str_split($patterns[$code]);
    foreach ($widths as $index => $w) {
        $barWidth = (int)$w * $factor;
        if ($index % 2 === 0) { // indeks genap = garis hitam
            imagefilledrectangle($img, $x, 0, $x + $barWidth - 1, $height - 1, $black);
        }
        $x += $barWidth;
    }
}

// teks di bawah barcode
if ($print) {
    $font   = 2;
    $textW  = imagefontwidth($font) * strlen($text);
    $textX  = (int)max(0, ($width - $textW) / 2);
    imagestring($img, $font, $textX, $height + 1, $text, $black);
}

header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);