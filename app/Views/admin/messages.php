<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h5 text-navy m-0">Contact Messages</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Message</th><th>Created</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($messages as $m): ?>
        <tr>
          <td><?= htmlspecialchars($m['name']) ?></td>
          <td><?= htmlspecialchars($m['email']) ?></td>
          <td><?= htmlspecialchars($m['phone']) ?></td>
          <td class="small"><?= nl2br(htmlspecialchars($m['message'])) ?></td>
          <td><?= htmlspecialchars($m['created_at']) ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>/admin/messages/delete?id=<?= (int)$m['id'] ?>" onclick="return confirm('Delete this message?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($messages)): ?>
        <tr><td colspan="6" class="text-muted small">No messages.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
