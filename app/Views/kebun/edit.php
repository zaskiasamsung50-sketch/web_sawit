<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kebun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?= view('navbar') ?>

    <div class="container mt-4">
        <div class="card p-4 shadow-sm">
            <h3>Edit Data Kebun</h3>
            <form action="/kebun/update/<?= $kebun['kode_kebun']; ?>" method="post">
                <div class="mb-3">
                    <label>Kode Kebun</label>
                    <input type="text" name="kode_kebun" class="form-control" value="<?= $kebun['kode_kebun']; ?>" readonly>
                </div>
                <div class="mb-3">
                    <label>Nama Kebun</label>
                    <input type="text" name="nama_kebun" class="form-control" value="<?= $kebun['nama_kebun']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" value="<?= $kebun['lokasi']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Luas Lahan (Ha)</label>
                    <input type="number" step="0.01" name="luas_lahan" class="form-control" value="<?= $kebun['luas_lahan']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Tahun Tanam</label>
                    <input type="number" name="tahun_tanam" class="form-control" value="<?= $kebun['tahun_tanam']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"><?= $kebun['keterangan']; ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="/kebun" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</body>
</html>