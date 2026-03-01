<section class="container py-5">
  <h1 class="display-6 icon-title mb-2"><i class="bi bi-info-circle"></i> About Us</h1>
  <p class="section-lead text-center mb-4">We build industry‑aligned robotics, embedded systems and IoT programs with a hands‑on pedagogy for colleges and government initiatives.</p>
  <div class="row g-4 align-items-center">
    <div class="col-lg-5">
      <img class="img-fluid rounded-4 shadow" src="<?= BASE_URL ?>/assets/images/about-robot.jpg" onerror="this.src='<?= BASE_URL ?>/assets/images/about-illustration.jpg'" alt="About Cybotronix">
    </div>
    <div class="col-lg-7">
      <div class="row g-3">
        <div class="col-sm-6">
          <div class="vsn-card">
            <span class="vsn-icon"><i class="bi bi-bullseye"></i></span>
            <div>
              <div class="fw-semibold mb-1">Mission</div>
              <div class="small">Enable practical learning that strengthens employability and research capability.</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="vsn-card">
            <span class="vsn-icon"><i class="bi bi-binoculars"></i></span>
            <div>
              <div class="fw-semibold mb-1">Vision</div>
              <div class="small">Establish high‑quality, scalable robotics education across institutions.</div>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="vsn-card">
            <span class="vsn-icon"><i class="bi bi-people"></i></span>
            <div>
              <div class="fw-semibold mb-1">Collaboration Focus</div>
              <div class="small">AICTE‑aligned modules, FDPs, lab setups, and tender‑ready execution with measurable outcomes.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-4">
  <h2 class="section-title mb-3"><i class="bi bi-award"></i> Our Affiliations</h2>
  <div class="row g-3">
    <div class="col-md-4">
      <div class="aff-card h-100">
        <img class="aff-img" src="<?= BASE_URL ?>/assets/images/affiliations/aicte.png" alt="AICTE">
        <div class="p-3 small">
          <div class="fw-semibold mb-1">AICTE</div>
          <div class="text-muted">Alignment with technical education standards and delivery practices for academic programs.</div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="aff-card h-100">
        <img class="aff-img" src="<?= BASE_URL ?>/assets/images/affiliations/nip.png" alt="National Internship Portal">
        <div class="p-3 small">
          <div class="fw-semibold mb-1">National Internship Portal</div>
          <div class="text-muted">Structured internship opportunities and streamlined student engagement under the portal framework.</div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="aff-card h-100">
        <img class="aff-img" src="<?= BASE_URL ?>/assets/images/affiliations/msme.png" alt="MSME">
        <div class="p-3 small">
          <div class="fw-semibold mb-1">MSME</div>
          <div class="text-muted">Collaboration for skill development and industry‑relevant training for micro, small and medium enterprises.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-4">
  <h2 class="section-title mb-3"><i class="bi bi-handshake"></i> Our Collaborations</h2>
  <div class="row g-3">
    <?php
      $collabs = [
        ['img' => BASE_URL.'/assets/images/college.svg', 'name' => 'College Partners', 'desc' => 'MoU‑based modules and on‑campus workshops.'],
        ['img' => BASE_URL.'/assets/images/workshop.svg', 'name' => 'Govt Programs', 'desc' => 'Tender‑ready planning and delivery for training initiatives.'],
        ['img' => BASE_URL.'/assets/images/lab.svg', 'name' => 'Robotics Labs', 'desc' => 'Planning, equipment, and mentoring for sustained outcomes.'],
      ];
    ?>
    <?php foreach ($collabs as $co): ?>
      <div class="col-6 col-md-4">
        <div class="logo-card h-100">
          <img src="<?= htmlspecialchars($co['img']) ?>" alt="<?= htmlspecialchars($co['name']) ?>">
          <div class="fw-semibold mt-2"><?= htmlspecialchars($co['name']) ?></div>
          <div class="small text-muted"><?= htmlspecialchars($co['desc']) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="py-5 bg-light mini-testimonials">
  <div class="container">
    <h2 class="section-title mb-3"><i class="bi bi-chat-quote"></i> Testimonials</h2>
    <div id="aboutTestimonials" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000" data-bs-touch="true">
      <div class="carousel-inner">
        <?php if (!empty($testimonials)): ?>
          <?php foreach ($testimonials as $i => $t): ?>
            <div class="carousel-item<?= $i===0 ? ' active' : '' ?>">
              <div class="p-3 testimonial rounded-4">
                <div class="small mb-2"><?= nl2br(htmlspecialchars($t['content'])) ?></div>
                <div class="small"><strong><?= htmlspecialchars($t['author']) ?></strong> <span class="text-muted">• <?= htmlspecialchars($t['role']) ?></span></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="carousel-item active">
            <div class="p-3 testimonial rounded-4">
              <div class="small mb-1">Hands‑on sessions strengthened my fundamentals and confidence.</div>
              <div class="small text-muted">— Student, Robotics Batch</div>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <?php if (!empty($testimonials)): ?>
        <div class="d-flex justify-content-center mt-2">
          <div class="carousel-indicators position-static">
            <?php for ($i = 0; $i < count($testimonials); $i++): ?>
              <button type="button" data-bs-target="#aboutTestimonials" data-bs-slide-to="<?= $i ?>"<?= $i===0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $i+1 ?>"></button>
            <?php endfor; ?>
          </div>
        </div>
      <?php endif; ?>
      <button class="carousel-control-prev" type="button" data-bs-target="#aboutTestimonials" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
      <button class="carousel-control-next" type="button" data-bs-target="#aboutTestimonials" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
    </div>
  </div>
</section>
