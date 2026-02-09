<?php
$filmData =[
        ["Avengers:Endgame", "avengers.jpg"],
        ["Spider-Man: No Way Home", "spiderman.jpg"],
        ["The Batman", "batman.jpg"]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Bioskop Modern</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                    <!--menampilkan disebelah kanan-->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                        <a class="nav-link" href="#produk">Lihat Film</a>
                        </li>
                    </ul>
        </div>
    </nav>
  

    <section class="hero-plain d-flex align-items-center">
        <div class="container text-center text-white">
            <h1 class="display-5 fw-bold mb-2">Selamat datang di Bioskop Modern</h1>
            <p>Tempat terbaik untuk menikmati film terbaik anda</p>
            <div class="d-flex justify-content-center gap-2">
            <a href="#produk" class="btn btn-primary btn-lg">Lihat Film</a>
            </div>
        </div>
    </section>

    <div class="container mt-5  ">
        <section id="produk">
            <h3 class="text-center">Daftar Film</h3>
                <div class="row">
                    <?php foreach ($filmData as $indexarray => $nilai) { ?>
                <div class="col-md-4">
                <div class="product-card">
                    <img src="img/<?= $nilai[1] ?>" alt="<?= $nilai[1] ?>">
                    <h6 class="mt-2"><?= $nilai[0] ?></h6>
                    <a href="pesan.php?indexarray=<?= $indexarray ?>" 
                        class="btn btn-primary mt-2">
                        Pesan
                    </a>
                </div>
                </div>
                    <?php } ?>
                </div>
        </section>
    </div>

    <!--bagian footer-->
    <footer class="text-center py-2 border-top">
        <small>© 2026 TiketBioskop</small>
    </footer>
</body>
</html>