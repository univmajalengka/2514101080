<?php

require_once "koneksi.php";

// Memastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Akses ditolak!");
}

// Mengambil dan membersihkan data
$nama = trim($_POST["nama"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$jk = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$sekolah = trim($_POST["sekolah_asal"] ?? "");

// Validasi data kosong
if (
    $nama === "" ||
    $alamat === "" ||
    $jk === "" ||
    $agama === "" ||
    $sekolah === ""
) {
    die("Semua data wajib diisi!");
}

// Validasi pilihan jenis kelamin
if (!in_array($jk, ["laki-laki", "perempuan"], true)) {
    die("Jenis kelamin tidak valid!");
}

// Validasi pilihan agama
$daftar_agama = [
    "Islam",
    "Kristen",
    "Hindu",
    "Budha",
    "Atheis"
];

if (!in_array($agama, $daftar_agama, true)) {
    die("Pilihan agama tidak valid!");
}

// Membuat query menggunakan prepared statement
$sql = "INSERT INTO calon_siswa
        (nama, alamat, jenis_kelamin, agama, sekolah_asal)
        VALUES (?, ?, ?, ?, ?)";

try {

    $stmt = $db->prepare($sql);

    // Mengikat parameter
    $stmt->bind_param(
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Menjalankan query
    $stmt->execute();

    $stmt->close();

    // Mengarahkan kembali ke formulir
    header("Location: form-daftar.php?status=sukses");
    exit;

} catch (mysqli_sql_exception $e) {

    // Mencatat error ke log server
    error_log($e->getMessage());

    die("Pendaftaran gagal disimpan. "
        . "Silakan periksa data atau coba kembali.");

}

?>