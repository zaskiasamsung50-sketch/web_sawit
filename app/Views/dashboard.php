<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Perkebunan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

    <?= view('navbar') ?>

    <div class="container">
        <h3 class="mb-4">Dashboard Overview</h3>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white p-3 shadow-sm">
                    <h6>Total Kebun</h6>
                    <h2 class="fw-bold mb-0"><?= $total_kebun ?> Kebun</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white p-3 shadow-sm">
                    <h6>Total Luas Lahan</h6>
                    <h2 class="fw-bold mb-0"><?= number_format($total_luas, 2) ?> Ha</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark p-3 shadow-sm">
                    <h6>Total Produksi Bulan Ini</h6>
                    <h2 class="fw-bold mb-0"><?= number_format($panen_bulan_ini, 2) ?> Kg</h2>
                </div>
            </div>
        </div>

        <div class="card p-4 shadow-sm mb-5">
            <h5 class="card-title fw-bold">Grafik Hasil Panen</h5>
            <hr>
            <canvas id="grafikPanen" height="100"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('grafikPanen').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= $label_grafik ?>,
                datasets: [{
                    label: 'Jumlah Panen (Kg)',
                    data: <?= $data_grafik ?>,
                    backgroundColor: 'rgba(25, 135, 84, 0.6)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 1
                }]
            },
            options: { responsive: true }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>