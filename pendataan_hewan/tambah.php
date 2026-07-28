<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Hewan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Tambah Data Hewan Peliharaan</h2>
        <form action="proses_tambah.php" method="POST">
            <label>Nama Hewan</label>
            <input type="text" name="nama_hewan" required>

            <label>Jenis Hewan</label>
            <select name="jenis" required>
                <option value="Kucing">Kucing</option>
                <option value="Anjing">Anjing</option>
                <option value="Burung">Burung</option>
                <option value="Kelinci">Kelinci</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <label>Ras</label>
            <input type="text" name="ras">

            <label>Umur (bulan)</label>
            <input type="number" name="umur" required>

            <label>Nama Pemilik</label>
            <input type="text" name="nama_pemilik" required>

            <button type="submit">Simpan</button>
            <p class="link-bawah"><a href="index.php">&larr; Batal, kembali ke daftar</a></p>
        </form>
    </div>
</body>
</html>
