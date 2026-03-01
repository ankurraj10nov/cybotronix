<section class="container py-5">
  <h1 class="display-6 icon-title mb-2"><i class="bi bi-briefcase"></i> Internship Programs</h1>
  <p class="section-lead text-center mb-4">Professional, structured internships aligned to academic requirements and government programs.</p>
  <div class="row g-3">
    <?php foreach ($internships as $i): ?>
      <div class="col-md-4">
        <?php
          $tt = strtolower($i['title']);
          $img = (strpos($tt,'robot')!==false) ? BASE_URL.'/assets/images/course-robotics.svg'
              : ((strpos($tt,'embed')!==false) ? BASE_URL.'/assets/images/course-embedded.svg'
              : ((strpos($tt,'iot')!==false) ? BASE_URL.'/assets/images/course-iot.svg'
              : BASE_URL.'/assets/images/course-default.svg'));
        ?>
        <div class="card course-card h-100 shadow-sm">
          <img src="<?= $img ?>" class="card-img-top" alt="Internship image">
          <div class="card-body">
            <h6 class="card-title"><?= htmlspecialchars($i['title']) ?></h6>
            <span class="badge text-bg-light border mb-2">Duration: <?= htmlspecialchars($i['duration']) ?></span>
            <p class="small mb-1 text-muted">Type: <?= htmlspecialchars($i['type']) ?> · Eligibility: <?= htmlspecialchars($i['eligibility']) ?></p>
            <p class="small mb-0">Certification: <?= htmlspecialchars($i['certification']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($internships)): ?>
      <p class="text-muted small">No internships available yet.</p>
    <?php endif; ?>
  </div>

  <hr class="my-4">
  <h2 class="h5 text-navy mb-3"><i class="bi bi-pencil-square me-1"></i> Apply for Internship</h2>
  <?php if (!empty($_GET['submitted'])): ?>
    <div class="alert alert-success">Thank you. Your application has been received.</div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <form method="post" action="<?= BASE_URL ?>/internship/apply" class="row g-3" novalidate>
    <div class="col-md-6">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Program</label>
      <input type="text" name="program" class="form-control" value="<?= htmlspecialchars($old['program'] ?? '') ?>" placeholder="e.g., Summer / Winter" required>
    </div>
    <div class="col-12">
      <label class="form-label">College / University</label>
      <input type="text" name="college" class="form-control" value="<?= htmlspecialchars($old['college'] ?? '') ?>">
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Submit Application</button>
    </div>
  </form>
</section>
