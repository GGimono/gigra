<?php
include("auth.php");
include("../config/db.php");

$page_title = 'Loan Applications';

$result = $conn->query("
    SELECT loan_applications.*, clients.full_name, clients.email
    FROM loan_applications
    JOIN clients ON loan_applications.client_id = clients.id
    ORDER BY loan_applications.created_at DESC
");

if (!$result) {
    die("Query error: " . htmlspecialchars($conn->error));
}

include("layout_header.php");

function status_badge(string $status): string {
    $map = [
        'approved'  => 'badge-green',
        'pending'   => 'badge-yellow',
        'rejected'  => 'badge-red',
        'review'    => 'badge-blue',
    ];
    $cls = $map[strtolower($status)] ?? 'badge-gray';
    return '<span class="badge ' . $cls . '">' . htmlspecialchars($status) . '</span>';
}
?>

<style>
.btn-approve {
    display: inline-block;
    padding: 5px 14px;
    background: rgba(79,255,176,.12);
    color: var(--accent);
    border: 1px solid rgba(79,255,176,.3);
    border-radius: 6px;
    font-family: var(--font);
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
    text-decoration: none;
    transition: background .15s, border-color .15s;
}
.btn-approve:hover {
    background: rgba(79,255,176,.22);
    border-color: var(--accent);
}
tr.is-approved .btn-approve {
    opacity: .3;
    pointer-events: none;
}
</style>

<div class="page">
  <div class="page-header">
    <h1>Loan Applications</h1>
    <p>All submitted loan requests — most recent first.</p>
  </div>

  <div class="card">
    <?php if ($result->num_rows === 0): ?>
      <div class="empty">
        <div class="empty-icon">📋</div>
        <p>No loan applications yet.</p>
      </div>
    <?php else: ?>
    <table class="data-table">
      <thead>
        <tr>
          <th>Applicant</th>
          <th>Email</th>
          <th>Amount</th>
          <th>Purpose</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()):
              $is_approved = strtolower($row['status']) === 'approved';
        ?>
        <tr class="<?= $is_approved ? 'is-approved' : '' ?>">
          <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
          <td class="mono text-muted"><?= htmlspecialchars($row['email']) ?></td>
          <td class="mono"><strong><?= htmlspecialchars(number_format((float)$row['loan_amount'], 2)) ?></strong></td>
          <td><?= htmlspecialchars($row['loan_purpose']) ?></td>
          <td><?= status_badge($row['status']) ?></td>
          <td class="mono text-muted"><?= htmlspecialchars(date('d M Y', strtotime($row['created_at']))) ?></td>
          <td>
            <a href="approve.php?id=<?= (int)$row['id'] ?>" class="btn-approve"
               <?= $is_approved ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
              Approve
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
