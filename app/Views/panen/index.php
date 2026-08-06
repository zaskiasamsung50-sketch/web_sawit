<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hasil Panen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?= view('navbar') ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Hasil Panen</h3>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Panen</button>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card p-3 shadow-sm">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Tanggal Panen</th>
                        <th>Kode Kebun</th>
                        <th>Kode Blok</th>
                        <th>Jumlah Panen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($panen as $p): ?>
                    <tr>
                        <td><?= $p['tanggal_panen'] ?></td>
                        <td><?= $p['kode_kebun'] ?></td>
                        <td><?= $p['kode_blok'] ?></td>
                        <td><?= $p['jumlah_panen'] ?></td>
                        <td>
                            <a href="/panen/edit/<?= $p['id_panen'] ?>" class="btn btn-warning btn-sm text-white me-1">Edit</a>
                            <a href="/panen/delete/<?= $p['id_panen'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Tambah Panen -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
      <div class="modal-dialog">
        <form action="/panen/store" method="post" class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Data Hasil Panen</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2"><label>Tanggal Panen</label><input type="date" name="tanggal_panen" class="form-control" required></div>
            <div class="mb-2"><label>Kode Kebun</label><input type="text" name="kode_kebun" class="form-control" required placeholder="KBN01"></div>
            <div class="mb-2"><label>Kode Blok</label><input type="text" name="kode_blok" class="form-control" required placeholder="BLK - A1"></div>
            <div class="mb-2"><label>Jumlah Panen</label><input type="number" step="0.01" name="jumlah_panen" class="form-control" required></div>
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