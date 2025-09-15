<?php
include("../controller/controller_guru.php");
$id = $_GET['id'];
$guru = getGuruById($conn, $id);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h3>Edit Guru</h3>
        <form action="../controller/controller_guru.php" method="POST">
            <input type="hidden" name="update_guru" value="1">
            <input type="hidden" name="id" value="<?= $guru['id'] ?>">
            <div class="mb-2"><input class="form-control" name="nama" value="<?= $guru['nama'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="nuptk" value="<?= $guru['nuptk'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="alamat" value="<?= $guru['alamat'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="telepon" value="<?= $guru['telepon'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="email" value="<?= $guru['email'] ?>" required></div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="view_guru.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>