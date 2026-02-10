<?php
require "dummy.php";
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
        <img src="images/logo.png" width="70px" alt="Logo" width="150">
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

  <!-- Banner -->
  <section class="banner" id="home">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h1 class="mt-5">Forget Busy Work, <br />Start a stylish motorbike for you.</h1>
          <p class="mt-3">We provide what you need to enjoy your <br />riding with family and friends. Time to make another <br />memorable moments.</p>
          <a href="#content" class="btn btn-primary-custom mt-3 px-4 shadow">Show Me Now</a>
        </div>
        <div class="col-lg-6 text-center">
          <img src="images/banner.jpg" style="border-radius: 10px;" alt="Banner" class="img-fluid mt-5">
        </div>
      </div>
    </div>
  </section>
  <!-- End Banner -->

  <!-- Content -->
  <section class="content" id="content">
    <div class="container">
      <h3 class="mb-4">We're Product!!</h3>

      <div class="list_room">
        <div class="row">
          <?php
          foreach ($product as $produk) :
          ?>
            <div class="col-lg-3 mb-3">
              <img src="<?= $produk['gambar'] ?>" alt="standard" class="img-fluid mb-2">
              <h5><?= $produk['tipe'] ?></h5>
              <p><?= $produk['harga'] ?></p>
              <a href="booking.php?id=<?= $produk['id'] ?>" class="btn btn-primary-custom-sm shadow">Buy Now</a>
            </div>
          <?php endforeach;
          ?>
        </div>
      </div>
    </div>
  </section>
  <!-- End Content -->

  <!-- Story -->
  <section class="story" id="story">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <img src="images/footer.jpg" alt="story" class="img-fluid">
        </div>
        <div class="col-lg-8">
          <h4>Happy Buyer</h4>
          <h3>What a great Sorum <br />You are guys should try again next time soon ...</h3>

          <a href="#" class="btn btn-primary-custom px-4 mt-5 shadow">Read Their Story</a>
        </div>
      </div>
    </div>
  </section>
  <!-- End Story -->

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-3">
          <img src="images/logo.png" alt="Logo" width="150" class="mb-2">
          <p>We kaboom your beauty holiday <br />instantly and memorable.</p>
        </div>
        <div class="col-lg-3">
          <h5>For Beginners</h5>
          <ul>
            <li><a href="#">New Account</a></li>
            <li><a href="#">Start Booking a Room</a></li>
            <li><a href="#">Use Payments</a></li>
          </ul>
        </div>
        <div class="col-lg-3">
          <h5>Explore Us</h5>
          <ul>
            <li><a href="#">Our Careers</a></li>
            <li><a href="#">Privacy</a></li>
            <li><a href="#">Terms & Conditions</a></li>
          </ul>
        </div>
        <div class="col-lg-3">
          <h5>Connect Us</h5>
          <ul>
            <li><a href="#">support@staycation.id</a></li>
            <li><a href="#">021 - 2208 - 1996</a></li>
            <li><a href="#">Staycation, Kemang, Jakarta</a></li>
          </ul>
        </div>
      </div>

      <p class="mt-3 mb-5 text-center">2024 Copyright by Staycation. All rights reserved.</p>
    </div>
  </footer>
  <!-- End Footer -->

  <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>