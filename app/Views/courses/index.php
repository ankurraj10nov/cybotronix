<section class="container py-5">
  <h1 class="display-6 icon-title mb-2"><i class="bi bi-book-half"></i> Courses & Training</h1>
  <p class="section-lead text-center mb-4">Industry‑oriented programs with hands‑on modules. Select a course and register on the right.</p>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="row g-3">
        <?php foreach ($courses as $c): ?>
          <div class="col-md-6">
            <?php
              $thumb = isset($c['thumbnail']) ? trim($c['thumbnail']) : '';
              if ($thumb !== '') {
                $img = strpos($thumb, 'http') === 0 ? $thumb : (BASE_URL . '/' . ltrim($thumb, '/'));
              } else {
                $tt = strtolower($c['title']);
                $img = (strpos($tt,'robot')!==false) ? BASE_URL.'/assets/images/course-robotics.svg'
                    : ((strpos($tt,'embed')!==false) ? BASE_URL.'/assets/images/course-embedded.svg'
                    : ((strpos($tt,'iot')!==false) ? BASE_URL.'/assets/images/course-iot.svg'
                    : BASE_URL.'/assets/images/course-default.svg'));
              }
            ?>
            <div class="card course-card h-100 shadow-sm">
              <img src="<?= $img ?>" class="card-img-top" alt="Course image">
              <div class="card-body">
                <h6 class="card-title"><?= htmlspecialchars($c['title']) ?></h6>
                <span class="badge text-bg-light border mb-2">Duration: <?= htmlspecialchars($c['duration']) ?></span>
                <p class="small mb-1 text-muted">Tools: <?= htmlspecialchars($c['tools']) ?></p>
                <p class="card-text small"><?= nl2br(htmlspecialchars(substr($c['description'],0,140))) ?>...</p>
                <details class="small mt-2">
                  <summary class="link-primary">Learning outcomes</summary>
                  <div class="mt-1"><?= nl2br(htmlspecialchars($c['outcomes'])) ?></div>
                </details>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($courses)): ?>
          <p class="text-muted small">No courses available yet.</p>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm position-sticky" style="top:84px">
        <div class="card-body">
          <h2 class="h5 text-navy mb-2"><i class="bi bi-pencil-square me-1"></i> Register your interest</h2>
          <p class="small text-muted mb-3">We’ll contact you with the next available batch schedule.</p>
          <form method="post" action="<?= BASE_URL ?>/contact/submit">
            <div class="mb-2">
              <label class="form-label">Your Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">Course</label>
              <select class="form-select" name="message" required>
                <?php foreach ($courses as $c): ?>
                  <option value="Interested in course: <?= htmlspecialchars($c['title']) ?>"><?= htmlspecialchars($c['title']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <button class="btn btn-primary w-100 mt-2">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
