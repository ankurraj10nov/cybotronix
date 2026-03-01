<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h5 text-navy m-0">Manage Gallery</h1>
</div>
<div class="card mb-3">
  <div class="card-body">
    <form method="post" action="<?= BASE_URL ?>/admin/gallery/upload" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Images</label>
        <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
        <div class="form-text">You can select multiple images.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" placeholder="workshops / training / internships">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary">Upload</button>
      </div>
    </form>
  </div>
</div>
<div class="row g-2">
  <?php foreach ($images as $img): ?>
    <div class="col-6 col-md-3">
      <div class="position-relative border rounded p-1">
        <img class="img-fluid rounded" src="<?= BASE_URL . '/' . htmlspecialchars($img['path']) ?>" alt="Gallery image">
        <a class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" href="<?= BASE_URL ?>/admin/gallery/delete?id=<?= (int)$img['id'] ?>" onclick="return confirm('Delete this image?')">Delete</a>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (empty($images)): ?>
    <p class="text-muted small">No images uploaded yet.</p>
  <?php endif; ?>
</div>
