<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/dashboard">Sistem Perkebunan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/kebun">Data Kebun</a></li>
        <li class="nav-item"><a class="nav-link" href="/blok">Data Blok Kebun</a></li>
        <li class="nav-item"><a class="nav-link" href="/panen">Data Hasil Panen</a></li>
      </ul>
      <span class="navbar-text text-white me-3">Halo, <?= session()->get('username') ?></span>
      <a href="/auth/logout" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>