<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pendataan Hewan Peliharaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>🐾 Sistem Pendataan Hewan Peliharaan</h1>
        <p class="info-user">
            Halo, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>
            | <a href="logout.php" class="link-logout">Logout</a>
        </p>
    </header>

    <main class="container">
        <a href="tambah.php" class="btn-tambah">+ Tambah Data Hewan</a>

        <input type="text" id="cariHewan" placeholder="Cari nama hewan..." onkeyup="cariData()">

        <table id="tabelHewan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Hewan</th>
                    <th>Jenis</th>
                    <th>Ras</th>
                    <th>Umur (bulan)</th>
                    <th>Nama Pemilik</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $result = $conn->query("SELECT * FROM hewan ORDER BY id DESC");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$no}</td>
                            <td>" . htmlspecialchars($row['nama_hewan']) . "</td>
                            <td>" . htmlspecialchars($row['jenis']) . "</td>
                            <td>" . htmlspecialchars($row['ras']) . "</td>
                            <td>{$row['umur']}</td>
                            <td>" . htmlspecialchars($row['nama_pemilik']) . "</td>
                            <td>
                                <a href='edit.php?id={$row['id']}' class='aksi-edit'>Edit</a> |
                                <a href='hapus.php?id={$row['id']}' class='aksi-hapus' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='7'>Belum ada data hewan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
