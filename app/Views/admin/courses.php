<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h5 text-navy m-0">Manage Courses</h1>
</div>
<div class="card mb-3">
  <div class="card-body">
    <form method="post" action="<?= BASE_URL ?>/admin/courses/save" class="row g-3" enctype="multipart/form-data" id="courseForm">
      <input type="hidden" name="id" value="">
      <input type="hidden" name="current_thumbnail" value="">
      <div class="col-md-4">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Duration</label>
        <input type="text" name="duration" class="form-control" placeholder="e.g., 4 weeks">
      </div>
      <div class="col-md-3">
        <label class="form-label">Tools</label>
        <input type="text" name="tools" class="form-control" placeholder="e.g., Arduino, ROS">
      </div>
      <div class="col-md-3">
        <label class="form-label">Thumbnail</label>
        <input type="file" name="thumbnail" class="form-control" accept="image/*">
        <div class="form-text">PNG/JPG/WebP. Optional.</div>
      </div>
      <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>
      <div class="col-12">
        <label class="form-label">Learning Outcomes</label>
        <textarea name="outcomes" class="form-control" rows="2"></textarea>
      </div>
      <div class="col-12">
        <button class="btn btn-primary" id="submitBtn">Add Course</button>
        <button type="button" class="btn btn-outline-secondary" id="resetBtn">Reset</button>
      </div>
    </form>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>Thumb</th><th>Title</th><th>Duration</th><th>Tools</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($courses as $c): ?>
        <tr>
          <td>
            <?php if (!empty($c['thumbnail'])): ?>
              <img src="<?= BASE_URL . '/' . htmlspecialchars($c['thumbnail']) ?>" alt="" style="width:56px;height:36px;object-fit:cover;border-radius:4px;">
            <?php else: ?>
              <span class="text-muted small">—</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td><?= htmlspecialchars($c['duration']) ?></td>
          <td><?= htmlspecialchars($c['tools']) ?></td>
          <td>
            <button
              class="btn btn-sm btn-outline-primary me-1 edit-btn"
              data-id="<?= (int)$c['id'] ?>"
              data-title="<?= htmlspecialchars($c['title']) ?>"
              data-duration="<?= htmlspecialchars($c['duration']) ?>"
              data-tools="<?= htmlspecialchars($c['tools']) ?>"
              data-description="<?= htmlspecialchars($c['description']) ?>"
              data-outcomes="<?= htmlspecialchars($c['outcomes']) ?>"
              data-thumbnail="<?= htmlspecialchars($c['thumbnail'] ?? '') ?>"
            >Edit</button>
            <a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>/admin/courses/delete?id=<?= (int)$c['id'] ?>" onclick="return confirm('Delete this course?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($courses)): ?>
        <tr><td colspan="5" class="text-muted small">No courses added yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('courseForm');
  const btn = document.getElementById('submitBtn');
  const resetBtn = document.getElementById('resetBtn');
  function setValue(name, value){ const el = form.querySelector('[name="'+name+'"]'); if(el){ if(el.tagName==='TEXTAREA'||el.tagName==='INPUT'){ el.value = value || ''; } } }
  document.querySelectorAll('.edit-btn').forEach(b=>{
    b.addEventListener('click', function(){
      setValue('id', this.dataset.id);
      setValue('title', this.dataset.title);
      setValue('duration', this.dataset.duration);
      setValue('tools', this.dataset.tools);
      setValue('description', this.dataset.description);
      setValue('outcomes', this.dataset.outcomes);
      setValue('current_thumbnail', this.dataset.thumbnail || '');
      if(btn){ btn.textContent = 'Save Changes'; }
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });
  resetBtn?.addEventListener('click', function(){
    form.reset();
    setValue('id',''); setValue('current_thumbnail','');
    if(btn){ btn.textContent = 'Add Course'; }
  });
});
</script>
