<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kebun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?= view('navbar') ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Kebun</h3>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Kebun</button>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card p-3 shadow-sm">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kebun</th>
                        <th>Lokasi</th>
                        <th>Luas (Ha)</th>
                        <th>Tahun Tanam</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($kebun as $k): ?>
                    <tr>
                        <td><b><?= $k['kode_kebun'] ?></b></td>
                        <td><?= $k['nama_kebun'] ?></td>
                        <td><?= $k['lokasi'] ?></td>
                        <td><?= $k['luas_lahan'] ?></td>
                        <td><?= $k['tahun_tanam'] ?></td>
                        <td><?= $k['keterangan'] ?></td>
                        <td>
                            <a href="/kebun/edit/<?= $k['kode_kebun'] ?>" class="btn btn-warning btn-sm text-white me-1">Edit</a>
                            <a href="/kebun/delete/<?= $k['kode_kebun'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Tambah Kebun -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
      <div class="modal-dialog">
        <form action="/kebun/store" method="post" class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Kebun</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2"><label>Kode Kebun</label><input type="text" name="kode_kebun" class="form-control" required placeholder="KBN01"></div>
            <div class="mb-2"><label>Nama Kebun</label><input type="text" name="nama_kebun" class="form-control" required></div>
            <div class="mb-2"><label>Lokasi</label><input type="text" name="lokasi" class="form-control" required></div>
            <div class="mb-2"><label>Luas Lahan (Ha)</label><input type="number" step="0.01" name="luas_lahan" class="form-control" required></div>
            <div class="mb-2"><label>Tahun Tanam</label><input type="number" name="tahun_tanam" class="form-control" required placeholder="2018"></div>
            <div class="mb-2"><label>Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Simpan Data</button>
          </div>
        </form>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>