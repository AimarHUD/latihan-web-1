<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoCity - Informasi Kota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-S8t7LdYtTavP7s7Jl4YHjJ/tLftv7RlDg1mWExCJr3K3wF7Np1e+AiBsmLGx1I5h" crossorigin="anonymous">
</head>
<body class="bg-light">

    <header class="text-white text-center py-5" style="background: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)), url('https://images.unsplash.com/photo-1555881400-74d7acaacd8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">IndoCity</h1>
            <form class="mx-auto" style="max-width: 680px;">
                <div class="input-group shadow-sm rounded-pill overflow-hidden">
                    <input type="text" class="form-control border-0 py-3 px-4" placeholder="Mau cari kota apa hari ini?" aria-label="Cari kota">
                    <button class="btn btn-primary px-4" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </header>

    <main class="container py-5">
        <div class="row gx-4 gy-4">
            <aside class="col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="h5 mb-3">Kategori Populer</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#" class="text-decoration-none text-primary">Wisata Alam</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-primary">Pusat Perbelanjaan</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-primary">Kuliner Khas</a></li>
                            <li><a href="#" class="text-decoration-none text-primary">Sejarah & Budaya</a></li>
                        </ul>
                    </div>
                </div>
            </aside>

            <section class="col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h4 mb-4">Formulir Data</h2>
                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" id="nama" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">Nomer HP</label>
                                <input type="text" id="no_hp" name="no_hp" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="ttl" class="form-label">TTL</label>
                                <input type="text" id="ttl" name="ttl" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="tugas1" class="form-label">Nilai Tugas 1</label>
                                <input type="text" id="tugas1" name="tugas1" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="tugas2" class="form-label">Nilai Tugas 2</label>
                                <input type="text" id="tugas2" name="tugas2" class="form-control" required>
                            </div>
                            <button type="submit" name="kirim" class="btn btn-primary">Kirim</button>
                        </form>

                        <?php if (isset($_POST['kirim'])): ?>
                            <div class="mt-4 px-3 py-3 bg-light rounded">
                                <p class="mb-2"><strong>Nama:</strong> <?php echo ($_POST['nama']) ? $_POST['nama']: 'Nama tidak diisi'; ?></p>
                                <p class="mb-2"><strong>Nomer HP:</strong> <?php echo ($_POST['no_hp']) ? $_POST['no_hp']: 'Nomer HP tidak diisi'; ?></p>
                                <p class="mb-2"><strong>TTL:</strong> <?php echo ($_POST['ttl']) ? $_POST['ttl']: 'TTL tidak diisi'; ?></p>
                                <p class="mb-2"><strong>Nilai Tugas 1:</strong> <?php echo ($_POST['tugas1']) ? $_POST['tugas1']: 'Nilai Tugas 1 tidak diisi';?></p>
                                <p class="mb-0"><strong>Nilai Tugas 2:</strong> <?php echo ($_POST['tugas2']) ? $_POST['tugas2']: 'Nilai Tugas 2 tidak diisi';?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p class="mb-2">&copy; 2026 IndoCity - Penjelajah Kota Indonesia Terbaik.</p>
            <p class="mb-0"><a href="#" class="text-decoration-none text-info">Info Selengkapnya</a> | <a href="#" class="text-decoration-none text-info">Kontak Kami</a> | <a href="#" class="text-decoration-none text-info">Syarat & Ketentuan</a></p>
        </div>
    </footer>

</body>
</html>