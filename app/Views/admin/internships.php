<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h5 text-navy m-0">Manage Internships</h1>
</div>
<div class="card mb-3">
  <div class="card-body">
    <form method="post" action="<?= BASE_URL ?>/admin/internships/save" class="row g-3">
      <input type="hidden" name="id" value="">
      <div class="col-md-4">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Type</label>
        <input type="text" name="type" class="form-control" placeholder="Summer / Winter / Online / Offline">
      </div>
      <div class="col-md-2">
        <label class="form-label">Duration</label>
        <input type="text" name="duration" class="form-control" placeholder="e.g., 6 weeks">
      </div>
      <div class="col-md-3">
        <label class="form-label">Eligibility</label>
        <input type="text" name="eligibility" class="form-control" placeholder="e.g., B.Tech / M.Tech">
      </div>
      <div class="col-12">
        <label class="form-label">Certification</label>
        <input type="text" name="certification" class="form-control" placeholder="e.g., Completion certificate">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Add Internship</button>
      </div>
    </form>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>Title</th><th>Type</th><th>Duration</th><th>Eligibility</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($internships as $i): ?>
        <tr>
          <td><?= htmlspecialchars($i['title']) ?></td>
          <td><?= htmlspecialchars($i['type']) ?></td>
          <td><?= htmlspecialchars($i['duration']) ?></td>
          <td><?= htmlspecialchars($i['eligibility']) ?></td>
          <td>
            <a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>/admin/internships/delete?id=<?= (int)$i['id'] ?>" onclick="return confirm('Delete this internship?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($internships)): ?>
        <tr><td colspan="5" class="text-muted small">No internships added yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
