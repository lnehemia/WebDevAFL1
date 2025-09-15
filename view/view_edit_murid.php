<?php
include("../controller/controller_murid.php");
$id = $_GET['id'];
$murid = getMuridById($conn, $id);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h3>Edit Murid</h3>
        <form action="../controller/controller_murid.php" method="POST">
            <input type="hidden" name="update_murid" value="1">
            <input type="hidden" name="id" value="<?= $murid['id'] ?>">
            <div class="mb-2"><input class="form-control" name="nama" value="<?= $murid['nama'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="nisn" value="<?= $murid['nisn'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="alamat" value="<?= $murid['alamat'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="telepon" value="<?= $murid['telepon'] ?>" required></div>
            <div class="mb-2"><input class="form-control" name="email" value="<?= $murid['email'] ?>" required></div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="view_murid.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>