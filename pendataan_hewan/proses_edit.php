<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id           = $_POST['id'];
$nama_hewan   = $_POST['nama_hewan'];
$jenis        = $_POST['jenis'];
$ras          = $_POST['ras'];
$umur         = $_POST['umur'];
$nama_pemilik = $_POST['nama_pemilik'];

$sql = "UPDATE hewan SET
            nama_hewan = ?,
            jenis = ?,
            ras = ?,
            umur = ?,
            nama_pemilik = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssisi", $nama_hewan, $jenis, $ras, $umur, $nama_pemilik, $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal update data: " . $conn->error;
}
?>
