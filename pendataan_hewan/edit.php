<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'];

$sql = "SELECT * FROM hewan WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$hewan = $result->fetch_assoc();

if (!$hewan) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Hewan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Edit Data Hewan Peliharaan</h2>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $hewan['id']; ?>">

            <label>Nama Hewan</label>
            <input type="text" name="nama_hewan" value="<?php echo htmlspecialchars($hewan['nama_hewan']); ?>" required>

            <label>Jenis Hewan</label>
            <select name="jenis" required>
                <?php
                $pilihan = ["Kucing", "Anjing", "Burung", "Kelinci", "Lainnya"];
                foreach ($pilihan as $opsi) {
                    $selected = ($hewan['jenis'] == $opsi) ? "selected" : "";
                    echo "<option value='$opsi' $selected>$opsi</option>";
                }
                ?>
            </select>

            <label>Ras</label>
            <input type="text" name="ras" value="<?php echo htmlspecialchars($hewan['ras']); ?>">

            <label>Umur (bulan)</label>
            <input type="number" name="umur" value="<?php echo $hewan['umur']; ?>" required>

            <label>Nama Pemilik</label>
            <input type="text" name="nama_pemilik" value="<?php echo htmlspecialchars($hewan['nama_pemilik']); ?>" required>

            <button type="submit">Update Data</button>
            <p class="link-bawah"><a href="index.php">&larr; Batal, kembali ke daftar</a></p>
        </form>
    </div>
</body>
</html>
