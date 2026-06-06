<?php
include 'db.php';

if (isset($_POST['tambah'])) {
    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $prodi    = $_POST['prodi'];
    $ipk      = $_POST['ipk'];
    $semester = $_POST['semester'];
    mysqli_query($conn, "INSERT INTO mahasiswa (nama,nim,prodi,ipk,semester) VALUES ('$nama','$nim','$prodi','$ipk','$semester')");
}

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $prodi    = $_POST['prodi'];
    $ipk      = $_POST['ipk'];
    $semester = $_POST['semester'];
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama',nim='$nim',prodi='$prodi',ipk='$ipk',semester='$semester' WHERE id=$id");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
}

$edit = null;
if (isset($_GET['edit'])) {
    $id   = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id"));
}

$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>CRUD Mahasiswa</h2>

    <div class="card p-3 mb-4">
        <h5><?= $edit ? 'Edit Data' : 'Tambah Data' ?></h5>
        <form method="POST">
            <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= $edit['id'] ?>">
            <?php endif; ?>
            <div class="row g-2">
                <div class="col">
                    <input type="text" name="nama" class="form-control" placeholder="Nama" value="<?= $edit['nama'] ?? '' ?>" required>
                </div>
                <div class="col">
                    <input type="text" name="nim" class="form-control" placeholder="NIM" value="<?= $edit['nim'] ?? '' ?>" required>
                </div>
                <div class="col">
                    <select name="prodi" class="form-select">
                        <option>Teknik Informatika</option>
                        <option>Sistem Informasi</option>
                        <option>Teknik Komputer</option>
                        <option>Manajemen Informatika</option>
                    </select>
                </div>
                <div class="col">
                    <input type="number" name="ipk" class="form-control" placeholder="IPK" step="0.01" min="0" max="4" value="<?= $edit['ipk'] ?? '' ?>" required>
                </div>
                <div class="col">
                    <input type="number" name="semester" class="form-control" placeholder="Semester" min="1" max="14" value="<?= $edit['semester'] ?? '' ?>" required>
                </div>
                <div class="col-auto">
                    <?php if ($edit): ?>
                        <button type="submit" name="update" class="btn btn-warning">Update</button>
                    <?php else: ?>
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <table class="table table-bordered">
        <tr>
            <th>No</th><th>Nama</th><th>NIM</th><th>Prodi</th><th>IPK</th><th>Semester</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['nim'] ?></td>
            <td><?= $row['prodi'] ?></td>
            <td><?= $row['ipk'] ?></td>
            <td><?= $row['semester'] ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>