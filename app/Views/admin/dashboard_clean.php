<div class="row g-3">
  <div class="col-md-3">
    <div class="p-3 border rounded bg-white h-100 text-center">
      <div class="h4 mb-0"><?= (int)$stats['courses'] ?></div>
      <div class="small text-muted">Courses</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 border rounded bg-white h-100 text-center">
      <div class="h4 mb-0"><?= (int)$stats['internships'] ?></div>
      <div class="small text-muted">Internships</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 border rounded bg-white h-100 text-center">
      <div class="h4 mb-0"><?= (int)$stats['applications'] ?></div>
      <div class="small text-muted">Applications</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 border rounded bg-white h-100 text-center">
      <div class="h4 mb-0"><?= (int)$stats['messages'] ?></div>
      <div class="small text-muted">Messages</div>
    </div>
  </div>
</div>

<div class="row g-3 mt-3">
  <div class="col-md-3">
    <a class="btn btn-outline-primary w-100" href="<?= BASE_URL ?>/admin/courses"><i class="bi bi-journal-text me-1"></i> Manage Courses</a>
  </div>
  <div class="col-md-3">
    <a class="btn btn-outline-primary w-100" href="<?= BASE_URL ?>/admin/internships"><i class="bi bi-briefcase me-1"></i> Manage Internships</a>
  </div>
  <div class="col-md-3">
    <a class="btn btn-outline-primary w-100" href="<?= BASE_URL ?>/admin/gallery"><i class="bi bi-images me-1"></i> Manage Gallery</a>
  </div>
  <div class="col-md-3">
    <a class="btn btn-outline-primary w-100" href="<?= BASE_URL ?>/admin/videos"><i class="bi bi-camera-video me-1"></i> Manage Videos</a>
  </div>
</div>
