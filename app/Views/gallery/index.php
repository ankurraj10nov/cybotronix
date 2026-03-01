<section class="container py-5">
  <h1 class="display-6 icon-title mb-2"><i class="bi bi-images"></i> Gallery</h1>
  <p class="text-center section-lead mb-4">A glimpse of our workshops, campus programs, labs, and student projects. Explore photos and short clips from recent sessions.</p>
  <div class="mb-3">
    <h2 class="h5 text-center icon-title mb-2"><i class="bi bi-collection"></i> Images</h2>
    <p class="text-center small text-muted mb-3">Curated snaps from our training and collaborations.</p>
    <div class="row g-2">
      <?php foreach ($images as $img): ?>
        <div class="col-6 col-md-3">
          <a href="#" class="gallery-item" data-img="<?= BASE_URL . '/' . htmlspecialchars($img['path']) ?>">
            <img class="img-fluid rounded shadow-sm gallery-thumb" src="<?= BASE_URL . '/' . htmlspecialchars($img['path']) ?>" alt="Gallery image">
            <span class="overlay-icon bi bi-zoom-in"></span>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (empty($images)): ?>
        <div class="col-6 col-md-3"><a href="#" class="gallery-item" data-img="<?= BASE_URL ?>/assets/images/workshop.svg"><img class="img-fluid rounded shadow-sm gallery-thumb" src="<?= BASE_URL ?>/assets/images/workshop.svg" alt="Workshop"><span class="overlay-icon bi bi-zoom-in"></span></a></div>
        <div class="col-6 col-md-3"><a href="#" class="gallery-item" data-img="<?= BASE_URL ?>/assets/images/college.svg"><img class="img-fluid rounded shadow-sm gallery-thumb" src="<?= BASE_URL ?>/assets/images/college.svg" alt="College"><span class="overlay-icon bi bi-zoom-in"></span></a></div>
        <div class="col-6 col-md-3"><a href="#" class="gallery-item" data-img="<?= BASE_URL ?>/assets/images/robotics.svg"><img class="img-fluid rounded shadow-sm gallery-thumb" src="<?= BASE_URL ?>/assets/images/robotics.svg" alt="Robotics"><span class="overlay-icon bi bi-zoom-in"></span></a></div>
        <div class="col-6 col-md-3"><a href="#" class="gallery-item" data-img="<?= BASE_URL ?>/assets/images/lab.svg"><img class="img-fluid rounded shadow-sm gallery-thumb" src="<?= BASE_URL ?>/assets/images/lab.svg" alt="Lab"><span class="overlay-icon bi bi-zoom-in"></span></a></div>
      <?php endif; ?>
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
  <div class="mt-4">
    <h2 class="h5 text-center icon-title mb-2"><i class="bi bi-camera-video"></i> Videos</h2>
    <p class="text-center small text-muted mb-3">Short highlights and student showcases. Click to play.</p>
    <div class="row g-3">
      <?php foreach ($videos as $v): ?>
        <div class="col-md-4">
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
        <p class="text-muted small">No videos added yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
