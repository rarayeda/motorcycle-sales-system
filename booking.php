<?php
session_start();
require 'dummy.php'; // Pastikan file dummy.php sudah sesuai dengan kebutuhan Anda
$id = $_GET['id'];

// Inisialisasi array untuk menyimpan data booking
$data_booking = array();

// Cek apakah formulir telah di-submit (metode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Tangkap data yang dikirimkan dari formulir dan simpan ke dalam array
  $data_booking = array(
    'no_pembayaran' => $_POST['no'],
    'nama' => $_POST['nama'],
    'type_product' => $_POST['type'],
    'harga' => $_POST['harga'],
    'warna' => $_POST['warna']
  );

  // Simpan array data booking ke dalam session untuk digunakan di halaman invoice.php
  $_SESSION['data_booking'] = $data_booking;

  // Redirect ke halaman invoice.php
  header("Location: invoice.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Honde</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="images/logo.png" width="60px" alt="Logo" width="150">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav ms-auto">
          <a class="nav-link active" href="#">Home</a>
          <a class="nav-link" href="#">Browse By</a>
          <a class="nav-link" href="#">Stories</a>
        </div>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->

  <!-- Booking -->
  <section class="booking" id="booking">
    <div class="container">
      <h3 class="mb-5">Buying Information</h3>

      <div class="row gx-5">
        <div class="col-md-6">
          <img src="<?= $product[$id]['gambar'] ?>" alt="double-bad" class="img-fluid mb-2">

          <div class="information">
            <div class="row mb-2">
              <div class="col-md-6">
                <h5><?= $product[$id]['tipe'] ?></h5>
              </div>
              <div class="col-md-6 text-end">
                <h5>Rp. <?= $product[$id]['harga'] ?> <span>per item</span></h5>
              </div>
            </div>

            <h5>Description</h5>
            <p><?= $product[$id]['description'] ?></p>

          </div>
        </div>
        <div class="col-md-6">
          <form method="POST" action="invoice.php"> <!-- Ubah action ke invoice.php -->
            <div class="mb-3">
              <label for="no" class="form-label">No. Pembayaran</label>
              <input type="text" name="no" class="form-control" id="no" required>
            </div>
            <div class="mb-3">
              <label for="nama" class="form-label">Nama</label>
              <input type="text" name="nama" class="form-control" id="nama" required>
            </div>

            <div class="mb-3">
              <label for="type" class="form-label">Type Product</label>
              <input type="text" name="type" class="form-control" id="type" value="<?= $product[$id]['tipe'] ?>" required>
            </div>
            <div class="mb-3">
              <label for="" class="form-label">Warna</label><br>
              <input type="radio" id="warna1" name="warna" value="3000000">
              <label for="warna1">Hitam</label>
              <input type="radio" id="warna2" name="warna" value="6000">
              <label for="warna2">Merah</label>
              <input type="radio" id="warna2" name="warna" value="100000">
              <label for="warna3">Hijau</label><br>
            </div>

            <div class="mb-3">
              <label for="harga" class="form-label">Harga</label>
              <input type="text" name="harga" class="form-control" id="harga" value="<?= $product[$id]['harga'] ?>">
            </div>
            <div class="mb-3">
              <label for="warnaharga" class="form-label">Harga Warna</label>
              <input type="text" name="warnaharga" class="form-control" id="warnaharga" disabled>
            </div>
            <input type="hidden" id="harga" value="<?= $product[$id]['harga'] ?>" disabled>

            <div class="info-price mt-5">
              <div class="row">
                <div class="col-md-6">
                  <h5>Total Harga</h5>
                </div>
                <div class="col-md-6 text-end">
                  <h5 name="total" id="total">Rp. 0</h5>
                </div>
                <hr>
                <div class="col-md-6">
                  <h5>Harga Setelah PPN 10%</h5>
                </div>
                <div class="col-md-6 text-end">
                  <h5 name="ppn" id="ppn">Rp. 0</h5>
                </div>
              </div>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary-custom mt-3">Buy Now</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
  <!-- End Booking -->

  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script>
    // Mendapatkan referensi ke elemen radio warna
    let radioWarna = document.querySelectorAll('input[name="warna"]');
    // Mendapatkan referensi ke elemen input warnaharga
    let warnaharga = document.getElementById("warnaharga");
    // Ambil elemen-elemen yang dibutuhkan
    let hargaElement = document.getElementById("harga");
    let totalElement = document.getElementById("total");
    let viewPpn = document.getElementById('ppn');


    // Menambahkan event listener pada setiap elemen radio warna
    radioWarna.forEach(function(radio) {
      radio.addEventListener('change', function() {
        // Memeriksa apakah radio ini yang dipilih
        if (this.checked) {
          // Mengatur nilai warnaharga sesuai nilai radio yang dipilih
          warnaharga.value = this.value;
        }
      });
    });

    let harga = parseFloat(hargaElement.value);

    // Tambahkan event listener pada setiap tombol radio warna
    let radioButtons = document.getElementsByName("warna");
    radioButtons.forEach(function(radioButton) {
      radioButton.addEventListener("change", function() {
        // Hitung total harga berdasarkan harga tetap dan harga tambahan warna
        let hargaWarna = parseFloat(this.value);
        let totalHarga = harga + hargaWarna;
        let ppn = totalHarga * (10 / 100);
        let total = totalHarga + ppn;

        // Perbarui nilai total harga
        totalElement.textContent = "Rp. " + totalHarga.toLocaleString("id-ID");
        viewPpn.innerHTML = "Rp. " + total.toLocaleString("id-ID");
      });
    });
  </script>
</body>

</html>