<section class="container py-5">
  <h1 class="h3 text-navy mb-3">Contact Us</h1>
  <?php if (!empty($_GET['sent'])): ?>
    <div class="alert alert-success">Thank you. We will get back to you shortly.</div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h2 class="h5 text-navy mb-3"><i class="bi bi-chat-left-text me-1"></i> Send us a message</h2>
          <form method="post" action="<?= BASE_URL ?>/contact/submit" novalidate>
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea name="message" rows="5" class="form-control" required><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
              <button class="btn btn-primary"><i class="bi bi-send me-1"></i>Send Message</button>
            </div>
          </form>
          <div class="mt-3 p-3 border rounded bg-light">
            <h3 class="h6 text-navy">Prefer a call?</h3>
            <p class="small mb-0">Email or phone us and we’ll arrange a call at your convenience.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h2 class="h5 text-navy mb-3"><i class="bi bi-geo-alt me-1"></i> Offices</h2>
          <ul class="list-unstyled small mb-0">
            <li class="mb-2"><i class="bi bi-pin-map me-2 text-primary"></i><strong>Regional Center:</strong> Apex School Lane, Near Prasad Hospital, Brahmpura, Muzaffarpur, Bihar‑842003</li>
            <li class="mb-2"><i class="bi bi-building me-2 text-primary"></i><strong>Corporate Headquater:</strong> Pillar No‑817, Near Gurudwara, Dwarka Metro Station, Delhi‑110078</li>
            <li><i class="bi bi-geo me-2 text-primary"></i><strong>Headquater:</strong> SR. NO.25/3/5, Ganesha Angan, Lohegaon, Pune City, Pune, Maharashtra‑411047</li>
          </ul>
        </div>
      </div>
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 text-navy mb-3"><i class="bi bi-telephone me-1"></i> Contact</h2>
          <ul class="list-unstyled small">
            <li class="mb-2"><i class="bi bi-globe me-2 text-primary"></i>Web: <a href="https://www.cybotronicstech.com" target="_blank" rel="noopener">www.cybotronicstech.com</a></li>
            <li class="mb-2"><i class="bi bi-envelope me-2 text-primary"></i>Email: <a href="mailto:contact@cybotronicstech.com">contact@cybotronicstech.com</a></li>
            <li><i class="bi bi-telephone me-2 text-primary"></i>Phone: <a href="tel:+918084604666">8084604666</a></li>
          </ul>
          <div class="ratio ratio-16x9 mt-3">
            <iframe title="Office location map" src="https://maps.google.com/maps?q=Dwarka%20Metro%20Station%20Delhi&t=&z=13&ie=UTF8&iwloc=&output=embed" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
