<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard</title>
  <style>
    :root{--bg1:#6EE7B7;--bg2:#3B82F6;--card:#ffffff;--accent:#2563eb;--muted:#64748b}
    html,body{height:100%;margin:0;font-family:Inter,system-ui,Segoe UI,Arial}
    body{background:linear-gradient(135deg,var(--bg1),var(--bg2));padding:20px;min-height:100vh}
    .wrap{max-width:900px;margin:0 auto;background:var(--card);padding:32px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.12)}
    .header{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px}
    h1{margin:0 0 4px;font-size:1.5rem;color:#0f172a}
    .meta{color:var(--muted);font-size:0.9rem}
    .btn{display:inline-block;padding:10px 16px;background:var(--accent);color:#fff;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.9rem;transition:all 0.2s}
    .btn:hover{background:#1d4ed8}
    .btn-secondary{background:#ef4444}
    .btn-secondary:hover{background:#dc2626}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:16px;margin-top:24px}
    .card{background:#f8fafc;padding:20px;border-radius:10px;border:1px solid #e2e8f0}
    .card h3{margin:0 0 12px;font-size:1.1rem;color:#0f172a}
    .card p{margin:8px 0;color:#475569;font-size:0.9rem}
    .card a{color:var(--accent);text-decoration:none;font-weight:500}
    .card a:hover{text-decoration:underline}
    hr{border:0;border-top:1px solid #e2e8f0;margin:20px 0}
    @media(max-width:640px){.wrap{padding:20px}.header{flex-direction:column;align-items:flex-start}}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="header">
      <div>
        <h1>Dashboard</h1>
        <div class="meta">Welcome back<?= isset($user) && $user ? ', ' . htmlspecialchars($user['eMail']) : '' ?></div>
      </div>
      <a class="btn btn-secondary" href="logout.php">Logout</a>
    </div>

    <hr>

    <div class="grid">
      <div class="card">
        <h3>Account</h3>
        <?php if (isset($user) && $user): ?>
          <p><strong>Email:</strong> <?= htmlspecialchars($user['eMail']) ?></p>
          <p><strong>Mobile:</strong> <?= htmlspecialchars($user['mobileNumber']) ?></p>
        <?php else: ?>
          <p class="meta">User information not available.</p>
        <?php endif; ?>
      </div>

      <div class="card">
        <h3>Actions</h3>
        <p><a href="frontend/changepassword.php">Change Password</a></p>
        <p><a href="frontend/createaccount.php">Create New Account</a></p>
      </div>

      <div class="card">
        <h3>Quick Links</h3>
        <p><a href="frontend/forgotPassword.php">Forgot Password</a></p>
        <p><a href="index.php">Home</a></p>
      </div>
    </div>
  </div>
</body>
</html>