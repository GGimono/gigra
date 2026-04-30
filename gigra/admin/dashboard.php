<?php
include("auth.php");
include("../config/db.php");

$page_title = 'Dashboard';

// Bug fix: use num_rows / single query to get counts safely
$counts = [];
foreach (['loan_applications' => 'loans', 'counseling_sessions' => 'counseling', 'tech_inquiries' => 'tech'] as $table => $key) {
    $r = $conn->query("SELECT COUNT(*) AS cnt FROM `$table`");
    $counts[$key] = $r ? (int)$r->fetch_assoc()['cnt'] : 0;
}

include("layout_header.php");
?>

<div class="page">
  <div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong>. Here's an overview of incoming activity.</p>
  </div>

  <!-- Stat cards -->
  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-label">Loan Applications</div>
      <div class="stat-value" style="color:var(--accent2)"><?= $counts['loans'] ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Counseling Requests</div>
      <div class="stat-value" style="color:var(--accent)"><?= $counts['counseling'] ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Tech Inquiries</div>
      <div class="stat-value" style="color:var(--warn)"><?= $counts['tech'] ?></div>
    </div>
  </div>

  <!-- Quick-nav cards -->
  <div class="stat-grid">
    <a href="loans.php" class="stat-card" style="text-decoration:none; cursor:pointer; transition:border-color .2s;" onmouseover="this.style.borderColor='var(--accent2)'" onmouseout="this.style.borderColor='var(--border)'">
      <div class="stat-label">Go to</div>
      <div style="font-size:1.1rem; font-weight:800; color:var(--accent2); margin-top:4px;">Loan Applications →</div>
    </a>
    <a href="counseling.php" class="stat-card" style="text-decoration:none; cursor:pointer; transition:border-color .2s;" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
      <div class="stat-label">Go to</div>
      <div style="font-size:1.1rem; font-weight:800; color:var(--accent); margin-top:4px;">Counseling Requests →</div>
    </a>
    <a href="tech.php" class="stat-card" style="text-decoration:none; cursor:pointer; transition:border-color .2s;" onmouseover="this.style.borderColor='var(--warn)'" onmouseout="this.style.borderColor='var(--border)'">
      <div class="stat-label">Go to</div>
      <div style="font-size:1.1rem; font-weight:800; color:var(--warn); margin-top:4px;">Tech Inquiries →</div>
    </a>
  </div>
</div>

</body>
</html>
