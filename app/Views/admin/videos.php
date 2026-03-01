<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h5 text-navy m-0">Manage Videos</h1>
</div>
<div class="card mb-3">
  <div class="card-body">
    <form method="post" action="<?= BASE_URL ?>/admin/videos/save" class="row g-3">
      <input type="hidden" name="id" value="">
      <div class="col-md-4">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Platform</label>
        <select name="platform" class="form-select">
          <option value="youtube" selected>YouTube</option>
          <option value="facebook">Facebook</option>
          <option value="vimeo">Vimeo</option>
        </select>
      </div>
      <div class="col-md-5">
        <label class="form-label">Video URL</label>
        <input type="text" name="url" class="form-control" placeholder="Paste video link (watch/share). We'll embed automatically." required>
        <div class="form-text">You can paste regular links. We’ll convert to the correct embed URL.</div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Add Video</button>
      </div>
    </form>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr><th>Title</th><th>Platform</th><th>URL</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($videos as $v): ?>
        <tr>
          <td><?= htmlspecialchars($v['title']) ?></td>
          <td><?= htmlspecialchars($v['platform']) ?></td>
          <td class="text-truncate" style="max-width:300px;"><?= htmlspecialchars($v['url']) ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>/admin/videos/delete?id=<?= (int)$v['id'] ?>" onclick="return confirm('Delete this video?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($videos)): ?>
        <tr><td colspan="4" class="text-muted small">No videos added yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
