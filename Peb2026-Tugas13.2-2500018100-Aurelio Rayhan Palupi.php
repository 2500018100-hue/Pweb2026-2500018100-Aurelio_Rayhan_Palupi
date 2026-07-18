<?php
$mahasiswa = [
    "Andi" => 85,
    "Budi" => 70,
    "Citra" => 92,
    "Dewi" => 60,
    "Eka" => 78
];

function konversiHuruf($nilai) {
    if ($nilai >= 80 && $nilai <= 100) return "A";
    elseif ($nilai >= 65 && $nilai < 80) return "B";
    elseif ($nilai >= 50 && $nilai < 65) return "C";
    elseif ($nilai >= 25 && $nilai < 50) return "D";
    else return "E";
}

function hitungRataRata($arrayNilai) {
    return array_sum($arrayNilai) / count($arrayNilai);
}

function cariTertinggi($arrayNilai) {
    $nilaiMax = max($arrayNilai);
    $nama = array_search($nilaiMax, $arrayNilai);
    return "$nama ($nilaiMax)";
}

$rataRata = hitungRataRata($mahasiswa);
$terbaik = cariTertinggi($mahasiswa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        .card { background: white; padding: 20px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 0 10px #ccc; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #2c3e50; color: white; }
        .info { margin-top: 15px; padding: 10px; background: #eafaf1; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Rekap Nilai Mahasiswa</h2>
        <table>
            <tr><th>Nama</th><th>Nilai</th><th>Huruf</th></tr>
            <?php foreach ($mahasiswa as $nama => $nilai): ?>
            <tr>
                <td><?php echo $nama; ?></td>
                <td><?php echo $nilai; ?></td>
                <td><?php echo konversiHuruf($nilai); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="info">
            <p><b>Rata-rata Nilai:</b> <?php echo round($rataRata, 2); ?></p>
            <p><b>Nilai Tertinggi:</b> <?php echo $terbaik; ?></p>
        </div>
    </div>
</body>
</html>
