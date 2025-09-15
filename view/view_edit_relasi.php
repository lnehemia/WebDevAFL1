<?php
include("../controller/controller_murid.php");

$murid_id = $_GET['murid_id'];
$murid    = getMuridById($conn, $murid_id);
$guruList = getAllGuru($conn);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Relasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h3>Edit Relasi untuk Murid: <?= $murid['nama'] ?></h3>
        <form action="../controller/controller_murid.php" method="POST">
            <input type="hidden" name="update_relasi" value="1">
            <input type="hidden" name="murid_id" value="<?= $murid['id'] ?>">
            <div class="mb-2">
                <label>Pilih Guru</label>
                <select class="form-control" name="guru_id" required>
                    <?php while ($g = $guruList->fetch_assoc()): ?>
                        <option value="<?= $g['id'] ?>" <?= ($murid['guru_id'] == $g['id']) ? 'selected' : '' ?>>
                            <?= $g['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="view_relasi.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>