<?php
include("auth.php");
include("../config/db.php");

$page_title = 'Counseling Requests';

$result = $conn->query("
    SELECT counseling_sessions.*, clients.full_name
    FROM counseling_sessions
    JOIN clients ON counseling_sessions.client_id = clients.id
    ORDER BY counseling_sessions.created_at DESC
");

if (!$result) {
    die("Query error: " . htmlspecialchars($conn->error));
}

include("layout_header.php");

// Returns initials from a full name
function initials(string $name): string {
    $parts = explode(' ', trim($name));
    $out = '';
    foreach ($parts as $p) { $out .= strtoupper($p[0] ?? ''); }
    return substr($out, 0, 2);
}
?>

<div class="page">
  <div class="page-header">
    <h1>Counseling Requests</h1>
    <p>Client-submitted counseling session requests.</p>
  </div>

  <div class="card">
    <?php if ($result->num_rows === 0): ?>
      <div class="empty">
        <div class="empty-icon">💬</div>
        <p>No counseling requests yet.</p>
      </div>
    <?php else: ?>
      <?php while ($row = $result->fetch_assoc()): ?>
      <div class="msg-card">
        <div class="msg-avatar"><?= initials($row['full_name']) ?></div>
        <div>
          <div class="msg-name"><?= htmlspecialchars($row['full_name']) ?></div>
          <div class="msg-meta">
            Service area: <strong><?= htmlspecialchars($row['service_area']) ?></strong>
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
