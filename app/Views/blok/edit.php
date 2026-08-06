<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Blok Kebun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?= view('navbar') ?>

    <div class="container mt-4">
        <div class="card p-4 shadow-sm">
            <h3>Edit Data Blok Kebun</h3>
            <form action="/blok/update/<?= $blok['kode_blok']; ?>" method="post">
                <div class="mb-3">
                    <label>Kode Blok</label>
                    <input type="text" name="kode_blok" class="form-control" value="<?= $blok['kode_blok']; ?>" readonly>
                </div>
                <div class="mb-3">
                    <label>Nama Blok</label>
                    <input type="text" name="nama_blok" class="form-control" value="<?= $blok['nama_blok']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Kode Kebun</label>
                    <input type="text" name="kode_kebun" class="form-control" value="<?= $blok['kode_kebun']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Luas (Ha)</label>
                    <input type="number" step="0.01" name="luas_blok" class="form-control" value="<?= $blok['luas_blok']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Pohon</label>
                    <input type="number" name="jumlah_pohon" class="form-control" value="<?= $blok['jumlah_pohon']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Status Blok</label>
                    <input type="text" name="status_blok" class="form-control" value="<?= $blok['status_blok']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="/blok" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</body>
</html>