<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$nama_hewan   = $_POST['nama_hewan'];
$jenis        = $_POST['jenis'];
$ras          = $_POST['ras'];
$umur         = $_POST['umur'];
$nama_pemilik = $_POST['nama_pemilik'];

$sql = "INSERT INTO hewan (nama_hewan, jenis, ras, umur, nama_pemilik) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssis", $nama_hewan, $jenis, $ras, $umur, $nama_pemilik);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . $conn->error;
}
?>
