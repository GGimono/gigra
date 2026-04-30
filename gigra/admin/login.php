<?php
session_start();

// Already logged in → skip login
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

include("../config/db.php");

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Bug fix: sanitise before use; password_verify handles the real check
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in both fields.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                // Regenerate session ID on login (session fixation protection)
                session_regenerate_id(true);
                $_SESSION['admin'] = $admin['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No admin account found with that username.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0d0f14; --surface: #151820; --surface2: #1c2030;
      --border: #2a2f42; --accent: #4fffb0; --danger: #ff5f5f;
      --text: #e8eaf2; --muted: #6b7091;
    }
    html, body {
      min-height: 100vh; background: var(--bg); color: var(--text);
      font-family: 'Syne', sans-serif; display: flex;
      align-items: center; justify-content: center;
    }

    /* Subtle grid background */
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image:
        linear-gradient(var(--border) 1px, transparent 1px),
        linear-gradient(90deg, var(--border) 1px, transparent 1px);
      background-size: 40px 40px;
      opacity: .35;
      pointer-events: none;
    }

    .login-wrap {
      position: relative;
      width: 100%; max-width: 400px;
      margin: 24px;
      animation: fadeUp .5s ease both;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .login-brand {
      text-align: center;
      margin-bottom: 32px;
    }
    .login-brand .logo {
      font-size: 1.05rem; font-weight: 800;
      letter-spacing: .1em; text-transform: uppercase;
      color: var(--accent);
    }
    .login-brand .logo span { color: var(--text); }
    .login-brand p {
      font-size: .8rem; color: var(--muted);
      margin-top: 6px; letter-spacing: .04em;
    }

    .login-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 36px 32px;
    }
    .login-card h2 {
      font-size: 1.35rem; font-weight: 800;
      margin-bottom: 24px;
    }

    .field { margin-bottom: 18px; }
    .field label {
      display: block;
      font-size: .72rem; font-weight: 700;
      letter-spacing: .08em; text-transform: uppercase;
      color: var(--muted); margin-bottom: 7px;
    }
    .field input {
      width: 100%; padding: 11px 14px;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 8px;
      color: var(--text);
      font-family: 'DM Mono', monospace;
      font-size: .9rem;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .field input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(79,255,176,.12);
    }

    .error-box {
      background: rgba(255,95,95,.1);
      border: 1px solid rgba(255,95,95,.35);
      border-radius: 8px;
      padding: 11px 14px;
      font-size: .85rem;
      color: var(--danger);
      margin-bottom: 20px;
    }

    .btn-login {
      width: 100%; padding: 13px;
      background: var(--accent);
      color: #0d0f14;
      border: none; border-radius: 8px;
      font-family: 'Syne', sans-serif;
      font-size: .9rem; font-weight: 800;
      letter-spacing: .04em; text-transform: uppercase;
      cursor: pointer;
      transition: opacity .15s, transform .1s;
    }
    .btn-login:hover { opacity: .88; }
    .btn-login:active { transform: scale(.98); }
  </style>
</head>
<body>
<div class="login-wrap">
  <div class="login-brand">
    <div class="logo">Admin<span>Panel</span></div>
    <p>Restricted area authorised personnel only</p>
  </div>

  <div class="login-card">
    <h2>Sign in</h2>

    <?php if ($error): ?>
      <div class="error-box"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               placeholder="admin" autocomplete="username" required />
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               placeholder="••••••••" autocomplete="current-password" required />
      </div>
      <button type="submit" class="btn-login">Login →</button>
    </form>
  </div>
</div>
</body>
</html>