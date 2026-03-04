<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Welcome</title>
  <style>
    :root{--bg1:#6EE7B7;--bg2:#3B82F6;--card:#ffffff;--accent:#2563eb;--muted:#64748b}
    html,body{height:100%;margin:0;font-family:Inter,system-ui,Segoe UI,Arial}
    body{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--bg1),var(--bg2));}
    .card{background:var(--card);width:100%;max-width:420px;padding:32px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.12)}
    h1{margin:0 0 6px;font-size:1.4rem;color:#0f172a;text-align:center}
    p.subtitle{margin:0 0 24px;text-align:center;color:var(--muted)}
    .btn{display:block;width:100%;padding:12px;border-radius:8px;border:0;font-weight:600;font-size:1rem;cursor:pointer;text-decoration:none;text-align:center;margin-bottom:12px;transition:all 0.2s;box-sizing:border-box}
    .btn-primary{background:var(--accent);color:#fff}
    .btn-primary:hover{background:#1d4ed8}
    .btn-secondary{background:#f1f5f9;color:#334155;border:1px solid #e2e8f0}
    .btn-secondary:hover{background:#e2e8f0}
    @media(max-width:480px){.card{margin:16px}}
  </style>
</head>
<body>
  <main class="card" role="main">
    <h1>Welcome to Service Provider App</h1>
    <p class="subtitle">Choose an option to continue</p>
    <a href="frontend/login.php" class="btn btn-primary">Sign In</a>
    <a href="frontend/createaccount.php" class="btn btn-secondary">Create Account</a>
  </main>
</body>
</html>
