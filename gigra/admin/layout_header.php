<!-- layout_header.php — include at top of each admin page -->
<?php
$page_title = $page_title ?? 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($page_title) ?> — Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:        #0d0f14;
      --surface:   #151820;
      --surface2:  #1c2030;
      --border:    #2a2f42;
      --accent:    #4fffb0;
      --accent2:   #4f8fff;
      --danger:    #ff5f5f;
      --warn:      #ffcc4f;
      --text:      #e8eaf2;
      --muted:     #6b7091;
      --radius:    10px;
      --font:      'Syne', sans-serif;
      --mono:      'DM Mono', monospace;
    }

    html, body {
      min-height: 100vh;
      background: var(--bg);
      color: var(--text);
      font-family: var(--font);
      font-size: 15px;
      line-height: 1.6;
    }

    /* ── Topbar ── */
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      height: 60px;
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .topbar-brand {
      font-size: 1rem;
      font-weight: 800;
      letter-spacing: .05em;
      color: var(--accent);
      text-transform: uppercase;
    }
    .topbar-brand span { color: var(--text); }
    .topbar-nav { display: flex; gap: 6px; }
    .topbar-nav a {
      color: var(--muted);
      text-decoration: none;
      font-size: .82rem;
      font-weight: 600;
      letter-spacing: .04em;
      text-transform: uppercase;
      padding: 6px 14px;
      border-radius: 6px;
      transition: background .15s, color .15s;
    }
    .topbar-nav a:hover,
    .topbar-nav a.active { background: var(--surface2); color: var(--text); }
    .topbar-nav a.logout { color: var(--danger); }

    /* ── Page wrapper ── */
    .page { padding: 40px 32px; max-width: 1100px; margin: 0 auto; }
    .page-header { margin-bottom: 32px; }
    .page-header h1 {
      font-size: 1.9rem;
      font-weight: 800;
      letter-spacing: -.01em;
    }
    .page-header p { color: var(--muted); margin-top: 4px; font-size: .9rem; }

    /* ── Card ── */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
    }

    /* ── Table ── */
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead tr { background: var(--surface2); }
    .data-table th {
      padding: 12px 18px;
      text-align: left;
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--muted);
      border-bottom: 1px solid var(--border);
    }
    .data-table td {
      padding: 14px 18px;
      border-bottom: 1px solid var(--border);
      font-size: .88rem;
      vertical-align: top;
    }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover { background: var(--surface2); }

    /* ── Badge ── */
    .badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: .72rem;
      font-weight: 700;
      letter-spacing: .05em;
      text-transform: uppercase;
    }
    .badge-green  { background: #0d3325; color: var(--accent); }
    .badge-blue   { background: #0d1e3a; color: var(--accent2); }
    .badge-yellow { background: #3a2e0d; color: var(--warn); }
    .badge-red    { background: #3a0d0d; color: var(--danger); }
    .badge-gray   { background: var(--surface2); color: var(--muted); }

    /* ── Message card (counseling / tech) ── */
    .msg-card {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border);
      display: grid;
      grid-template-columns: auto 1fr;
      gap: 16px;
      align-items: start;
      transition: background .15s;
    }
    .msg-card:last-child { border-bottom: none; }
    .msg-card:hover { background: var(--surface2); }
    .msg-avatar {
      width: 40px; height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--accent2), var(--accent));
      display: flex; align-items: center; justify-content: center;
      font-weight: 800; font-size: .9rem; color: #0d0f14;
      flex-shrink: 0;
    }
    .msg-name { font-weight: 700; font-size: .95rem; margin-bottom: 2px; }
    .msg-meta { font-size: .78rem; color: var(--muted); margin-bottom: 8px; }
    .msg-body { font-size: .88rem; color: var(--text); line-height: 1.55; }

    /* ── Empty state ── */
    .empty {
      padding: 60px 20px;
      text-align: center;
      color: var(--muted);
    }
    .empty-icon { font-size: 2.5rem; margin-bottom: 12px; }
    .empty p { font-size: .9rem; }

    /* ── Stat cards ── */
    .stat-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 32px;
    }
    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 22px 24px;
    }
    .stat-label { font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
    .stat-value { font-size: 2rem; font-weight: 800; }

    /* ── Utility ── */
    .mono { font-family: var(--mono); font-size: .85em; }
    .text-muted { color: var(--muted); }
  </style>
</head>
<body>

<nav class="topbar">
  <div class="topbar-brand">Admin<span>Panel</span></div>
  <div class="topbar-nav">
    <a href="dashboard.php" <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'class="active"' : '' ?>>Dashboard</a>
    <a href="loans.php"     <?= basename($_SERVER['PHP_SELF']) === 'loans.php'     ? 'class="active"' : '' ?>>Loans</a>
    <a href="counseling.php"<?= basename($_SERVER['PHP_SELF']) === 'counseling.php'? 'class="active"' : '' ?>>Counseling</a>
    <a href="tech.php"      <?= basename($_SERVER['PHP_SELF']) === 'tech.php'      ? 'class="active"' : '' ?>>Tech</a>
    <a href="logout.php" class="logout">Logout</a>
  </div>
</nav>
