<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h5 text-navy m-0">Student Applications</h1>
  <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/admin/applications/export">Export CSV</a>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Program</th><th>College</th><th>Created</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($applications as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['name']) ?></td>
          <td><?= htmlspecialchars($a['email']) ?></td>
          <td><?= htmlspecialchars($a['phone']) ?></td>
          <td><?= htmlspecialchars($a['program']) ?></td>
          <td><?= htmlspecialchars($a['college']) ?></td>
          <td><?= htmlspecialchars($a['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($applications)): ?>
        <tr><td colspan="6" class="text-muted small">No applications submitted yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
