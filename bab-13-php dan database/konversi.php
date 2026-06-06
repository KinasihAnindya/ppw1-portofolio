<?php
$grade = $deskripsi = $warna = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nilai = $_POST['nilai'];

    if ($nilai >= 85)      { $grade = "A"; $deskripsi = "Sangat Memuaskan"; $warna = "success"; }
    elseif ($nilai >= 70)  { $grade = "B"; $deskripsi = "Memuaskan";        $warna = "primary"; }
    elseif ($nilai >= 55)  { $grade = "C"; $deskripsi = "Cukup";            $warna = "warning"; }
    elseif ($nilai >= 40)  { $grade = "D"; $deskripsi = "Kurang";           $warna = "secondary"; }
    else                   { $grade = "E"; $deskripsi = "Tidak Lulus";      $warna = "danger"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Konversi Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:400px">
    <h2>Konversi Nilai</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nilai (0-100)</label>
            <input type="number" name="nilai" class="form-control" min="0" max="100" required>
        </div>
        <button type="submit" class="btn btn-primary">Konversi</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>

    <?php if ($grade): ?>
    <div class="alert alert-<?= $warna ?> text-center mt-4">
        <h1><?= $grade ?></h1>
        <p><?= $deskripsi ?></p>
    </div>
    <?php endif; ?>
</body>
</html>