<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Hasil Panen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?= view('navbar') ?>

    <div class="container mt-4">
        <div class="card p-4 shadow-sm">
            <h3>Edit Data Hasil Panen</h3>
            <form action="/panen/update/<?= $panen['id_panen']; ?>" method="post">
                <div class="mb-3">
                    <label>Tanggal Panen</label>
                    <input type="date" name="tanggal_panen" class="form-control" value="<?= $panen['tanggal_panen']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Kode Kebun</label>
                    <input type="text" name="kode_kebun" class="form-control" value="<?= $panen['kode_kebun']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Kode Blok</label>
                    <input type="text" name="kode_blok" class="form-control" value="<?= $panen['kode_blok']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Panen</label>
                    <input type="number" step="0.01" name="jumlah_panen" class="form-control" value="<?= $panen['jumlah_panen']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="/panen" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</body>
</html>