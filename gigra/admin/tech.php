<?php
include("auth.php");
include("../config/db.php");

$page_title = 'Tech Inquiries';

$result = $conn->query("
    SELECT tech_inquiries.*, clients.full_name
    FROM tech_inquiries
    JOIN clients ON tech_inquiries.client_id = clients.id
    ORDER BY tech_inquiries.created_at DESC
");

if (!$result) {
    die("Query error: " . htmlspecialchars($conn->error));
}

include("layout_header.php");

function initials(string $name): string {
    $parts = explode(' ', trim($name));
    $out = '';
    foreach ($parts as $p) { $out .= strtoupper($p[0] ?? ''); }
    return substr($out, 0, 2);
}
?>

<div class="page">
  <div class="page-header">
    <h1>Tech Inquiries</h1>
    <p>Technology support and service requests from clients.</p>
  </div>

  <div class="card">
    <?php if ($result->num_rows === 0): ?>
      <div class="empty">
        <div class="empty-icon">🖥️</div>
        <p>No tech inquiries yet.</p>
      </div>
    <?php else: ?>
      <?php while ($row = $result->fetch_assoc()): ?>
      <div class="msg-card">
        <div class="msg-avatar" style="background: linear-gradient(135deg, var(--warn), #ff8c4f)">
          <?= initials($row['full_name']) ?>
        </div>
        <div>
          <div class="msg-name"><?= htmlspecialchars($row['full_name']) ?></div>
          <div class="msg-meta">
            Service type: <strong><?= htmlspecialchars($row['service_type']) ?></strong>
            &nbsp;·&nbsp;
            <?= htmlspecialchars(date('d M Y, H:i', strtotime($row['created_at']))) ?>
          </div>
          <div class="msg-body"><?= nl2br(htmlspecialchars($row['message'])) ?></div>
        </div>
      </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
