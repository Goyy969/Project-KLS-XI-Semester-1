<?php
$db = mysqli_connect('localhost', 'root', '', 'crud-php');

// cek koneksi
if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}