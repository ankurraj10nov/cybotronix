<section class="container py-5">
  <h1 class="display-6 icon-title mb-2"><i class="bi bi-people"></i> Government & College Partnerships</h1>
  <p class="section-lead text-center mb-4">Structured engagement models for tenders, on‑campus delivery and long‑term capability building.</p>
  <div class="row g-3">
    <?php
      $items = [
        ['img'=>BASE_URL.'/assets/images/workshop.svg','title'=>'On‑campus Training','desc'=>'Structured workshops and semester‑integrated modules focused on hands‑on outcomes.','more'=>'Customizable durations, faculty co‑delivery, and lab integration.'],
        ['img'=>BASE_URL.'/assets/images/college.svg','title'=>'Faculty Development Programs','desc'=>'Enable faculty to deliver robotics and IoT curricula effectively.','more'=>'Aligned with AICTE guidelines; outcome‑oriented lesson plans and kits.'],
        ['img'=>BASE_URL.'/assets/images/lab.svg','title'=>'Robotics Lab Setup','desc'=>'Planning, equipment and training for sustained lab outcomes.','more'=>'Procurement support, safety guidelines, and maintenance workflows.'],
        ['img'=>BASE_URL.'/assets/images/robotics.svg','title'=>'MoU‑based Collaborations','desc'=>'Long‑term partnerships with measurable milestones.','more'=>'Joint events, minor/major projects, and training calendars.'],
      ];
    ?>
    <?php foreach ($items as $i => $it): ?>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($it['img']) ?>" class="card-img-top" alt="<?= htmlspecialchars($it['title']) ?>" style="aspect-ratio:16/9;object-fit:cover;background:#0b1e3c">
          <div class="card-body">
            <h6 class="card-title"><?= htmlspecialchars($it['title']) ?></h6>
            <p class="small mb-2"><?= htmlspecialchars($it['desc']) ?></p>
            <a class="small" data-bs-toggle="collapse" href="#pMore<?= $i ?>" role="button" aria-expanded="false" aria-controls="pMore<?= $i ?>">Read more</a>
            <div class="collapse mt-2" id="pMore<?= $i ?>">
              <p class="small text-muted mb-0"><?= htmlspecialchars($it['more']) ?></p>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="mt-4 text-center">
    <a class="btn btn-primary" href="#">Download Brochure (PDF)</a>
  </div>
</section>
