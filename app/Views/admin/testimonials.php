<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h5 text-navy m-0">Manage Testimonials</h1>
</div>
<div class="card mb-3">
  <div class="card-body">
    <form method="post" action="<?= BASE_URL ?>/admin/testimonials/save" class="row g-3">
      <input type="hidden" name="id" value="">
      <div class="col-md-4">
        <label class="form-label">Author</label>
        <input type="text" name="author" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Role</label>
        <input type="text" name="role" class="form-control" placeholder="Student / Faculty / Coordinator">
      </div>
      <div class="col-12">
        <label class="form-label">Content</label>
        <textarea name="content" class="form-control" rows="3" required></textarea>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Add Testimonial</button>
      </div>
    </form>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr><th>Author</th><th>Role</th><th>Content</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($testimonials as $t): ?>
        <tr>
          <td><?= htmlspecialchars($t['author']) ?></td>
          <td><?= htmlspecialchars($t['role']) ?></td>
          <td class="small"><?= nl2br(htmlspecialchars($t['content'])) ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>/admin/testimonials/delete?id=<?= (int)$t['id'] ?>" onclick="return confirm('Delete this testimonial?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($testimonials)): ?>
        <tr><td colspan="4" class="text-muted small">No testimonials added yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
