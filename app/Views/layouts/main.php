<?php
// Main layout for public pages
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Cybotronix') ?></title>
  <meta name="description" content="Industry-oriented Robotics Training, Workshops, Internships, and Government-ready programs.">
  <meta name="keywords" content="Robotics, Training, Internship, Embedded Systems, IoT, Bihar, Government">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <header class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">Cybotronix</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <nav class="collapse navbar-collapse" id="mainNav" aria-label="Main navigation">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/courses">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/internship">Internship</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/partnerships">Government & College</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contact">Contact</a></li>
        </ul>
      </nav>
      <div class="header-affiliations d-none d-lg-flex" aria-label="Affiliations">
        <span class="aff-logo"><img src="<?= BASE_URL ?>/assets/images/affiliations/nip.png" data-fallback="<?= BASE_URL ?>/assets/images/college.svg" alt="National Internship Portal" loading="eager"></span>
        <span class="aff-logo"><img src="<?= BASE_URL ?>/assets/images/affiliations/msme.png" data-fallback="<?= BASE_URL ?>/assets/images/robotics.svg" alt="MSME" loading="eager"></span>
        <span class="aff-logo"><img src="<?= BASE_URL ?>/assets/images/affiliations/aicte.png" data-fallback="<?= BASE_URL ?>/assets/images/gear.svg" alt="AICTE" loading="eager"></span>
      </div>
    </div>
  </header>
  <div class="header-affiliations-bar d-lg-none">
    <div class="container d-flex justify-content-center gap-3 py-2">
      <span class="aff-logo sm"><img src="<?= BASE_URL ?>/assets/images/affiliations/nip.png" data-fallback="<?= BASE_URL ?>/assets/images/college.svg" alt="National Internship Portal"></span>
      <span class="aff-logo sm"><img src="<?= BASE_URL ?>/assets/images/affiliations/msme.png" data-fallback="<?= BASE_URL ?>/assets/images/robotics.svg" alt="MSME"></span>
      <span class="aff-logo sm"><img src="<?= BASE_URL ?>/assets/images/affiliations/aicte.png" data-fallback="<?= BASE_URL ?>/assets/images/gear.svg" alt="AICTE"></span>
    </div>
  </div>
  <main id="content">
    <?= $content ?>
  </main>
  <footer class="site-footer mt-5">
    <div class="footer-accent"></div>
    <div class="container py-5">
      <div class="row g-4 align-items-start">
        <div class="col-lg-4">
          <div class="brand-block">
            <div class="brand-name">Cybotronix</div>
            <p class="small mb-3">Industry‑oriented robotics training, internships, and academic collaborations aligned with government and college requirements.</p>
            <div class="d-flex gap-3">
              <a class="icon-link" href="<?= BASE_URL ?>/about" aria-label="About"><i class="bi bi-info-circle"></i></a>
              <a class="icon-link" href="<?= BASE_URL ?>/courses" aria-label="Courses"><i class="bi bi-book"></i></a>
              <a class="icon-link" href="<?= BASE_URL ?>/gallery" aria-label="Gallery"><i class="bi bi-images"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <h6 class="foot-title">Offices</h6>
          <ul class="list-unstyled small foot-list">
            <li><i class="bi bi-geo-alt me-2"></i><strong>Regional Center:</strong> Apex School Lane, Near Prasad Hospital, Brahmpura, Muzaffarpur, Bihar‑842003</li>
            <li class="mt-2"><i class="bi bi-geo-alt me-2"></i><strong>Corporate Headquater:</strong> Pillar No‑817, Near Gurudwara, Dwarka Metro Station, Delhi‑110078</li>
            <li class="mt-2"><i class="bi bi-geo-alt me-2"></i><strong>Headquater:</strong> SR. NO.25/3/5, Ganesha Angan, Lohegaon, Pune City, Pune, Maharashtra‑411047</li>
          </ul>
        </div>
        <div class="col-lg-4">
          <h6 class="foot-title">Contact</h6>
          <ul class="list-unstyled small foot-list">
            <li><i class="bi bi-globe me-2"></i>Web: <a class="link-light" href="https://www.cybotronicstech.com" target="_blank" rel="noopener">www.cybotronicstech.com</a></li>
            <li class="mt-2"><i class="bi bi-envelope me-2"></i>Email: <a class="link-light" href="mailto:contact@cybotronicstech.com">contact@cybotronicstech.com</a></li>
            <li class="mt-2"><i class="bi bi-telephone me-2"></i>Phone: <a class="link-light" href="tel:+918084604666">8084604666</a></li>
          </ul>
        </div>
      </div>
      <hr class="foot-divider">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small">
        <div>&copy; <?= date('Y') ?> Cybotronix</div>
        <ul class="nav small">
          <li class="nav-item"><a class="nav-link link-light px-2" href="<?= BASE_URL ?>/">Home</a></li>
          <li class="nav-item"><a class="nav-link link-light px-2" href="<?= BASE_URL ?>/courses">Courses</a></li>
          <li class="nav-item"><a class="nav-link link-light px-2" href="<?= BASE_URL ?>/internship">Internship</a></li>
          <li class="nav-item"><a class="nav-link link-light px-2" href="<?= BASE_URL ?>/contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
  <div id="fb-root"></div>
  <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0"></script>
</body>
</html>
