<?php
// Array data film (judul dan nama file gambar)
$filmData =[
        ["Avengers:Endgame", "avengers.jpg"],
        ["Spider-Man: No Way Home", "spiderman.jpg"],
        ["The Batman", "batman.jpg"]
];

// Mengambil index film dari URL (contoh: pesan.php?indexarray=0)
// Jika tidak ada, defaultnya string kosong
$film = $_GET['indexarray'] ?? '';

// Mengambil judul film berdasarkan index
$pilihanfilm = $filmData[$film][0];

// Mengambil nama gambar berdasarkan index
$gambar = $filmData[$film][1];

// ===============================
// Inisialisasi variabel awal
// ===============================
$metode = '';          // metode pembayaran
$admin = 2500;         // admin tambahan per tiket
$total = 0;            // total pembayaran
$jam = '';              // jam tayang
$ruangan_text = '';     // teks jenis ruangan (VIP/Reguler)
$jumlah = 0;            // jumlah tiket
$harga = 0;             // harga per tiket
$biaya_admin = 0;       // total biaya admin

// ===============================
// Proses saat tombol Hitung ditekan
// ===============================
if (isset($_POST['hitung'])) {

    // Ambil data dari form
    $jam = $_POST['jam'];           // jam tayang yang dipilih
    $harga = $_POST['ruangan'];     // harga berdasarkan jenis ruangan
    $jumlah = $_POST['jumlah'];     // jumlah tiket
    $metode = $_POST['metode'];     // metode pembayaran

    // Menentukan jenis ruangan berdasarkan harga
    // Jika harga 150000 berarti VIP, selain itu Reguler
    $ruangan_text = ($harga == 150000) ? 'VIP' : 'Reguler';

    // Menentukan biaya admin berdasarkan metode pembayaran
    if ($metode == 'DANA') {
        $bayaradmin = 2500; // admin DANA
    } else if ($metode == 'OVO') {
        $bayaradmin = 5000; // admin OVO
    }

    // Menghitung total biaya admin
    // biaya admin metode + admin per tiket
    $biaya_admin = $bayaradmin + $admin * $jumlah;

    // Menghitung total akhir
    $total = ($harga * $jumlah) + $biaya_admin;
}
?>

<!doctype html>
    <html lang="id">
    <head>
    <meta charset="utf-8">
    <title>Pesan Tiket</title>

    <!-- Menggunakan Bootstrap untuk tampilan -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <!-- Background abu muda -->
    <body class="bg-light">

    <div class="container py-5">

        <!-- Judul halaman + nama film -->
        <h3 class="text-center mb-4 ">Pesan Tiket - <?= $pilihanfilm ?></h3>

        <!-- Menampilkan gambar film -->
        <div class="text-center mb-4">
            <img src="img/<?= $gambar ?>" width="150">
        </div>

        <!-- Form pemesanan -->
        <form method="post">

            <!-- ================= Jam Tayang ================= -->
            <label class="fw-bold">Jam Tayang</label><br>

            <!-- Radio jam 12:00 -->
            <input type="radio" name="jam" value="12:00"
            <?= ($jam == '12:00') ? 'checked' : '' ?> required> 12:00
            
            <!-- Radio jam 16:00 -->
            <input type="radio" name="jam" value="16:00"
            <?= ($jam == '16:00') ? 'checked' : '' ?>> 16:00

            <!-- Radio jam 18:00 -->
            <input type="radio" name="jam" value="18:00"
            <?= ($jam == '18:00') ? 'checked' : '' ?>> 18:00
            <br><br>

            <!-- ================= Jenis Ruangan ================= -->
            <label class="fw-bold">Jenis Ruangan</label><br>

            <!-- VIP -->
            <input type="radio" name="ruangan" value="150000"
            <?= ($harga == 150000) ? 'checked' : '' ?> required>
            VIP - Rp 150.000
            <br>

            <!-- Reguler -->
            <input type="radio" name="ruangan" value="75000"
            <?= ($harga == 75000) ? 'checked' : '' ?>>
            Reguler - Rp 75.000
            <br><br>

            <!-- ================= Jumlah Tiket ================= -->
            <label class="fw-bold">Jumlah Tiket</label><br>

            <!-- Input jumlah tiket -->
            <input type="number" name="jumlah" class="form-control" min="1" value="<?= $jumlah ?>" required>

            <!-- ================= Metode Pembayaran ================= -->
            <label class="fw-bold mt-3">Metode Pembayaran</label><br>

            <!-- DANA -->
            <input type="radio" name="metode" value="DANA"
            <?= ($metode == 'DANA') ? 'checked' : '' ?> required>
            DANA (Admin Rp 2.500)
            <br>

            <!-- OVO -->
            <input type="radio" name="metode" value="OVO"
            <?= ($metode == 'OVO') ? 'checked' : '' ?>>
            OVO (Admin Rp 5.000)
            <br>

            <!-- Tombol untuk menghitung total -->
            <button name="hitung" class="btn btn-primary mt-3">Hitung</button>

            <?php if ($total > 0) { ?>
                <!-- Jika total sudah dihitung, tampilkan hasil -->
                <div class="alert alert-success mt-3">
                    Total (termasuk Biaya Admin):  
                    <b>Rp <?= number_format($total) ?></b>
                </div>

                <!-- Tombol Pesan -->
                <button type="button" class="btn btn-success"
                onclick="
                alert(
                'Pesanan Berhasil\n\n' +
                'Judul Film     : <?= $pilihanfilm ?>\n' +
                'Jam Tayang     : <?= $jam ?>\n' +
                'Ruangan        : <?= $ruangan_text ?>\n' +
                'Jumlah Tiket   : <?= $jumlah ?>\n' +
                'Metode Bayar   : <?= $metode ?>\n' +
                'Biaya Admin    : Rp <?= number_format($biaya_admin) ?>\n' +
                '------------------------------------\n' +
                'Total Bayar    : Rp <?= number_format($total) ?>'
                );

                // Setelah klik OK, kembali ke halaman index
                window.location.href = 'index.php';
                ">
                Pesan
                </button>

            <?php } ?>
        </form>
    </div>

    </body>
    </html>