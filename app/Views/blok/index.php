<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Blok Kebun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?= view('navbar') ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Blok Kebun</h3>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Blok</button>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card p-3 shadow-sm">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode Blok</th>
                        <th>Nama Blok</th>
                        <th>Kode Kebun</th>
                        <th>Luas (Ha)</th>
                        <th>Jumlah Pohon</th>
                        <th>Status Blok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($blok as $k): ?>
                    <tr>
                        <td><b><?= $k['kode_blok'] ?></b></td>
                        <td><?= $k['nama_blok'] ?></td>
                        <td><?= $k['kode_kebun'] ?></td>
                        <td><?= $k['luas_blok'] ?></td>
                        <td><?= $k['jumlah_pohon'] ?></td>
                        <td><?= $k['status_blok'] ?></td>
                        <td>
                            <a href="/blok/edit/<?= $k['kode_blok'] ?>" class="btn btn-warning btn-sm text-white me-1">Edit</a>
                            <a href="/blok/delete/<?= $k['kode_blok'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Tambah Blok Kebun -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
      <div class="modal-dialog">
        <form action="/blok/store" method="post" class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Blok Kebun</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2"><label>Kode Blok</label><input type="text" name="kode_blok" class="form-control" required placeholder="BLK - A1"></div>
            <div class="mb-2"><label>Nama Blok</label><input type="text" name="nama_blok" class="form-control" required></div>
            <div class="mb-2"><label>Kode Kebun</label><input type="text" name="kode_kebun" class="form-control" required placeholder="KBN01"></div>
            <div class="mb-2"><label>Luas (Ha)</label><input type="number" step="0.01" name="luas_blok" class="form-control" required></div>
            <div class="mb-2"><label>Jumlah Pohon</label><input type="number" name="jumlah_pohon" class="form-control" required></div>
            <div class="mb-2"><label>Status Blok</label><input type="text" name="status_blok" class="form-control" required placeholder="produktif"></div>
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