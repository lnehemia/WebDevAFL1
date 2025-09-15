<?php
include("../controller/controller_murid.php");

$relasiList  = getAllRelasi($conn);
$guruList    = getAllGuru($conn);
$muridNoGuru = getMuridNoGuru($conn);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Relasi Guru - Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link" href="view_guru.php">Guru</a></li>
            <li class="nav-item"><a class="nav-link" href="view_murid.php">Murid</a></li>
            <li class="nav-item"><a class="nav-link active" href="view_relasi.php">Relasi</a></li>
        </ul>

        <div class="card mt-3">
            <div class="card-header">List Relasi</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Murid</th>
                            <th>Guru</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($relasiList->num_rows > 0): ?>
                            <?php while ($r = $relasiList->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $r['murid_nama'] ?></td>
                                    <td><?= $r['guru_nama'] ?></td>
                                    <td>
                                        <a href="view_edit_relasi.php?murid_id=<?= $r['murid_id'] ?>" class="btn btn-sm btn-warning">Update</a>
                                        <a href="../controller/controller_murid.php?hapus_relasi=<?= $r['murid_id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus relasi ini?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Belum ada relasi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Tambah Relasi Baru</div>
            <div class="card-body">
                <form action="../controller/controller_murid.php" method="POST">
                    <input type="hidden" name="tambah_relasi" value="1">
                    <div class="mb-2">
                        <label>Pilih Murid</label>
                        <select class="form-control" name="murid_id" required>
                            <option value="">-- Pilih Murid --</option>
                            <?php while ($m = $muridNoGuru->fetch_assoc()): ?>
                                <option value="<?= $m['id'] ?>"><?= $m['nama'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Pilih Guru</label>
                        <select class="form-control" name="guru_id" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php while ($g = $guruList->fetch_assoc()): ?>
                                <option value="<?= $g['id'] ?>"><?= $g['nama'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Tambah Relasi</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>