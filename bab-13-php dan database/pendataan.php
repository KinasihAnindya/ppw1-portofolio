<?php
$data   = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = htmlspecialchars($_POST['nama']);
    $nim      = htmlspecialchars($_POST['nim']);
    $prodi    = htmlspecialchars($_POST['prodi']);
    $ipk      = $_POST['ipk'];
    $semester = $_POST['semester'];

    if (!$nama)     $errors[] = "Nama wajib diisi.";
    if (!$nim)      $errors[] = "NIM wajib diisi.";
    if (!$prodi)    $errors[] = "Prodi wajib dipilih.";
    if ($ipk == "") $errors[] = "IPK wajib diisi.";
    if (!$semester) $errors[] = "Semester wajib diisi.";

    if (empty($errors)) {
        $data = ['nama'=>$nama, 'nim'=>$nim, 'prodi'=>$prodi, 'ipk'=>$ipk, 'semester'=>$semester];
    }
}

function getPredikat($ipk) {
    if ($ipk >= 3.51) return ["Cumlaude",          "success"];
    if ($ipk >= 3.01) return ["Sangat Memuaskan",  "primary"];
    if ($ipk >= 2.76) return ["Memuaskan",          "info"];
    if ($ipk >= 2.00) return ["Cukup",              "warning"];
    return                   ["Tidak Lulus",         "danger"];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Pendataan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:500px">
    <h2>Form Pendataan Mahasiswa</h2>

    <?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach($errors as $e) echo "<p class='mb-0'>$e</p>"; ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $_POST['nama'] ?? '' ?>" required>
        </div>
        <div class="mb-2">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" value="<?= $_POST['nim'] ?? '' ?>" required>
        </div>
        <div class="mb-2">
            <label>Prodi</label>
            <select name="prodi" class="form-select">
                <option value="">-- Pilih --</option>
                <option>Teknik Informatika</option>
                <option>Sistem Informasi</option>
                <option>Teknik Komputer</option>
                <option>Manajemen Informatika</option>
            </select>
        </div>
        <div class="mb-2">
            <label>IPK</label>
            <input type="number" name="ipk" class="form-control" step="0.01" min="0" max="4" value="<?= $_POST['ipk'] ?? '' ?>" required>
        </div>
        <div class="mb-2">
            <label>Semester</label>
            <input type="number" name="semester" class="form-control" min="1" max="14" value="<?= $_POST['semester'] ?? '' ?>" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Tampilkan</button>
        <a href="index.php" class="btn btn-secondary mt-2">Kembali</a>
    </form>

    <?php if ($data):
        [$predikat, $warna] = getPredikat($data['ipk']);
    ?>
    <div class="card mt-4 p-3">
        <h5>Hasil Data</h5>
        <table class="table table-bordered mb-0">
            <tr><th>Nama</th><td><?= $data['nama'] ?></td></tr>
            <tr><th>NIM</th><td><?= $data['nim'] ?></td></tr>
            <tr><th>Prodi</th><td><?= $data['prodi'] ?></td></tr>
            <tr><th>IPK</th><td><?= $data['ipk'] ?></td></tr>
            <tr><th>Semester</th><td><?= $data['semester'] ?></td></tr>
            <tr><th>Predikat</th><td><span class="badge bg-<?= $warna ?>"><?= $predikat ?></span></td></tr>
        </table>
    </div>
    <?php endif; ?>
</body>
</html>