<?php
include("../controller/controller_murid.php");
$muridList = getAllMurid($conn);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link" href="view_guru.php">Guru</a></li>
            <li class="nav-item"><a class="nav-link active" href="view_murid.php">Murid</a></li>
            <li class="nav-item"><a class="nav-link" href="view_relasi.php">Relasi</a></li>
        </ul>

        <div class="card mt-3">
            <div class="card-header">List Murid</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($muridList->num_rows > 0): ?>
                            <?php while ($m = $muridList->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $m['nama'] ?></td>
                                    <td><?= $m['nisn'] ?></td>
                                    <td><?= $m['alamat'] ?></td>
                                    <td><?= $m['telepon'] ?></td>
                                    <td><?= $m['email'] ?></td>
                                    <td>
                                        <a href="view_edit_murid.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Update</a>
                                        <a href="../controller/controller_murid.php?hapus=<?= $m['id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus murid ini?');">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data murid</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Tambah Murid</div>
            <div class="card-body">
                <form action="../controller/controller_murid.php" method="POST">
                    <input type="hidden" name="tambah_murid" value="1">
                    <div class="mb-2"><input class="form-control" name="nama" placeholder="Nama" required></div>
                    <div class="mb-2"><input class="form-control" name="nisn" placeholder="NISN" required></div>
                    <div class="mb-2"><input class="form-control" name="alamat" placeholder="Alamat" required></div>
                    <div class="mb-2"><input class="form-control" name="telepon" placeholder="Telepon" required></div>
                    <div class="mb-2"><input class="form-control" name="email" placeholder="Email" required></div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>