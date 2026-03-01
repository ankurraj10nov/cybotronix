<section class="hero-section py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6 order-2 order-lg-1">
        <div class="d-flex gap-2 mb-3">
          <span class="badge-soft"><i class="bi bi-shield-check me-1"></i>AICTE aligned</span>
          <span class="badge-soft"><i class="bi bi-mortarboard me-1"></i>Govt & Academia</span>
          <span class="badge-soft"><i class="bi bi-gear-wide-connected me-1"></i>Hands-on</span>
        </div>
        <h1 class="display-5 fw-semibold headline">Industry-Oriented Robotics Training & Government-Ready Internships</h1>
        <div class="trust-line mt-2">Trusted by 25+ Colleges <span class="sep">|</span> 5000+ Students Trained</div>
        <p class="lead sub mt-2">Programs built with colleges and universities for practical, job-ready skills.</p>
        <ul class="feature-list mt-3">
          <li><i class="bi bi-check-circle me-2"></i>Certificate Included</li>
          <li><i class="bi bi-check-circle me-2"></i>Live Projects</li>
          <li><i class="bi bi-check-circle me-2"></i>Placement Support</li>
        </ul>
        <div class="mt-4 d-flex flex-wrap gap-2">
          <a class="btn btn-light btn-lg" href="<?= BASE_URL ?>/internship"><i class="bi bi-rocket-takeoff me-1"></i>Apply for Internship</a>
          <a class="btn btn-outline-light btn-lg btn-partner" href="<?= BASE_URL ?>/partnerships"><i class="bi bi-people me-1"></i>Partner with Us</a>
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2 text-center">
        <img src="<?= BASE_URL ?>/assets/images/hero image.png" alt="Students learning robotics" class="img-fluid rounded shadow-sm hero-illustration parallax-slow" width="680" height="420">
      </div>
    </div>
  </div>
  <span class="glow-line"></span>
</section>

<section class="py-5 bg-light fade-in">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-5">
        <img src="<?= BASE_URL ?>/assets/images/about-illustration.jfif" data-fallback="<?= BASE_URL ?>/assets/images/about-illustration.jfif" alt="About Cybotronix" class="rounded-4 shadow-lg img-fluid rounded shadow-sm about-photo shadow parallax-slow">
      </div>
      <div class="col-lg-7">
        <h2 class="section-title"><i class="bi bi-info-circle"></i> About</h2>
        <p class="small mb-3">We deliver structured robotics, embedded systems, and IoT programs that are aligned with academic and government requirements, with a strong emphasis on hands‑on learning.</p>
        <div class="row g-3">
          <div class="col-sm-6">
            <div class="trust-tile"><i class="bi bi-shield-check"></i><span>Curriculum aligned</span></div>
          </div>
          <div class="col-sm-6">
            <div class="trust-tile"><i class="bi bi-people"></i><span>Experienced mentors</span></div>
          </div>
          <div class="col-sm-6">
            <div class="trust-tile"><i class="bi bi-patch-check"></i><span>Certification</span></div>
          </div>
          <div class="col-sm-6">
            <div class="trust-tile"><i class="bi bi-building"></i><span>College partnerships</span></div>
          </div>
        </div>
        <div class="mt-3">
          <a class="btn btn-outline-primary" href="<?= BASE_URL ?>/about">Learn more</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-5 fade-in">
  <h2 class="section-title mb-3"><i class="bi bi-book-half"></i> Featured Courses</h2>
  <div class="row g-3">
    <?php foreach ($courses as $c): ?>
      <div class="col-md-4">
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
            <p class="card-text small"><?= nl2br(htmlspecialchars(substr($c['description'],0,120))) ?>...</p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($courses)): ?>
      <p class="text-muted small">Courses will appear here once added by admin.</p>
    <?php endif; ?>
  </div>
  <div class="mt-3">
    <a class="btn btn-outline-primary" href="<?= BASE_URL ?>/courses">View all courses</a>
  </div>
</section>

<section class="py-5 bg-light fade-in">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="section-title m-0"><i class="bi bi-images"></i> Training Gallery</h2>
      <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/gallery">Open gallery</a>
    </div>
    <?php
      $items = $gallery;
      if (empty($items)) {
        $items = [
          ['path' => 'assets/images/workshop.svg', 'alt' => 'Workshop'],
          ['path' => 'assets/images/college.svg', 'alt' => 'College session'],
          ['path' => 'assets/images/robotics.svg', 'alt' => 'Robotics'],
          ['path' => 'assets/images/lab.svg', 'alt' => 'Lab'],
          ['path' => 'assets/images/students-hero.svg', 'alt' => 'Students'],
          ['path' => 'assets/images/about-illustration.svg', 'alt' => 'About'],
        ];
      }
      $chunks = array_chunk($items, 3);
    ?>
    <div id="homeGalleryCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php foreach ($chunks as $i => $chunk): ?>
          <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
            <div class="row g-3">
              <?php foreach ($chunk as $img): ?>
                <?php
                  $p = isset($img['path']) ? $img['path'] : '';
                  $src = strpos($p, 'http') === 0 ? $p : (BASE_URL . '/' . $p);
                  $alt = isset($img['alt']) ? $img['alt'] : 'Training image';
                ?>
                <div class="col-4">
                  <a href="#" class="gallery-item" data-img="<?= htmlspecialchars($src) ?>">
                    <img class="img-fluid rounded shadow-sm gallery-thumb" src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($alt) ?>">
                    <span class="overlay-icon bi bi-zoom-in"></span>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#homeGalleryCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#homeGalleryCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
      <div class="d-flex justify-content-center mt-3">
        <div class="carousel-indicators position-static">
          <?php for ($i = 0; $i < count($chunks); $i++): ?>
            <button type="button" data-bs-target="#homeGalleryCarousel" data-bs-slide-to="<?= $i ?>"<?= $i===0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $i+1 ?>"></button>
          <?php endfor; ?>
        </div>
      </div>
    </div>
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark">
          <div class="modal-body p-0">
            <img id="galleryModalImg" class="w-100" src="" alt="Image">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-5 fade-in">
  <h2 class="section-title mb-3"><i class="bi bi-camera-video"></i> Hands-on Learning in Action</h2>
  <div class="row g-3">
    <?php foreach ($videos as $v): ?>
      <div class="col-md-6">
        <?php
          $plat = strtolower($v['platform'] ?? '');
          $url = $v['url'] ?? '';
          $origHref = $url;
          if ($plat === 'facebook') {
            if (strpos($url, 'facebook.com/plugins/video.php') !== false) {
              $parts = parse_url($url);
              $q = [];
              if (!empty($parts['query'])) { parse_str($parts['query'], $q); }
              $origHref = $q['href'] ?? $url;
            }
          }
        ?>
        <?php if ($plat === 'facebook'): ?>
          <div class="ratio ratio-16x9 d-flex align-items-center">
            <div class="fb-video w-100" data-href="<?= htmlspecialchars($origHref) ?>" data-show-text="false" data-allowfullscreen="true"></div>
          </div>
          <p class="small mt-2"><?= htmlspecialchars($v['title']) ?> · <a class="link-secondary" href="<?= htmlspecialchars($origHref) ?>" target="_blank" rel="noopener">Watch on Facebook</a></p>
        <?php else: ?>
          <div class="ratio ratio-16x9">
            <?php
              if ($plat === 'youtube' && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_\-]{6,})~', $url, $m)) {
                $url = 'https://www.youtube.com/embed/' . $m[1];
              } elseif ($plat === 'vimeo' && preg_match('~vimeo\.com/(\d+)~', $url, $m)) {
                $url = 'https://player.vimeo.com/video/' . $m[1];
              }
            ?>
            <iframe title="<?= htmlspecialchars($v['title']) ?>" src="<?= htmlspecialchars($url) ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen frameborder="0"></iframe>
          </div>
          <p class="small mt-2"><?= htmlspecialchars($v['title']) ?></p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <?php if (empty($videos)): ?>
      <div class="col-md-6">
        <div class="ratio ratio-16x9">
          <img class="img-fluid rounded shadow-sm" src="<?= BASE_URL ?>/assets/images/video.svg" alt="Video placeholder">
        </div>
        <p class="small mt-2">Workshop Highlights</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="py-5 bg-navy text-white">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-6 col-md-3">
        <div class="stat">
          <div class="h2 fw-bold">500+</div>
          <div class="small text-light">Students Trained</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat">
          <div class="h2 fw-bold">30+</div>
          <div class="small text-light">College Partners</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat">
          <div class="h2 fw-bold">100+</div>
          <div class="small text-light">Workshops Conducted</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat">
          <div class="h2 fw-bold">Govt</div>
          <div class="small text-light">Tender-ready</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-5 fade-in">
  <h2 class="section-title mb-3"><i class="bi bi-stars"></i> Why Choose Us</h2>
  <div class="row g-3">
    <div class="col-md-3"><div class="trust-tile"><i class="bi bi-shield-check"></i><span>Govt-ready curriculum</span></div></div>
    <div class="col-md-3"><div class="trust-tile"><i class="bi bi-people"></i><span>Industry mentors</span></div></div>
    <div class="col-md-3"><div class="trust-tile"><i class="bi bi-patch-check"></i><span>Certification</span></div></div>
    <div class="col-md-3"><div class="trust-tile"><i class="bi bi-graph-up-arrow"></i><span>Proven delivery</span></div></div>
  </div>
</section>

<section class="py-5 bg-light fade-in">
  <div class="container">
    <h2 class="section-title mb-3"><i class="bi bi-chat-quote"></i> Testimonials</h2>
    <div class="row g-3">
      <?php foreach ($testimonials as $t): ?>
        <div class="col-md-6">
          <div class="p-3 testimonial h-100">
            <p class="mb-2 small"><?= nl2br(htmlspecialchars($t['content'])) ?></p>
            <div class="small text-muted">— <?= htmlspecialchars($t['author']) ?>, <?= htmlspecialchars($t['role']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($testimonials)): ?>
        <div class="col-md-6">
          <div class="p-3 testimonial h-100">
            <p class="mb-2 small">The hands-on sessions strengthened my fundamentals and confidence.</p>
            <div class="small text-muted">— Student, Robotics Batch</div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
