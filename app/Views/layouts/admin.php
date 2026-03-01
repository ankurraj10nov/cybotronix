<?php
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Admin | Cybotronix') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-navy">
    <div class="container">
      <a class="navbar-brand" href="<?= BASE_URL ?>/admin/dashboard">Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNav">
        <ul class="navbar-nav ms-auto">
          <?php if (!empty($_SESSION['admin_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/courses">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/internships">Internships</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/applications">Applications</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/videos">Videos</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/testimonials">Testimonials</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/messages">Messages</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/logout">Logout</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <main class="container py-4">
    <?= $content ?>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
