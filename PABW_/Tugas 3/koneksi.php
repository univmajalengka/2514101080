<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "db_pendaftaran";

$db = mysqli_connect(
    $server,
    $user,
    $password,
    $nama_database
);

if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi database berhasil!";

?>