<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign in</title>

  <style>
    :root{
      --bg1:#6EE7B7;
      --bg2:#3B82F6;
      --card:#ffffff;
      --accent:#2563eb;
      --muted:#64748b;
    }

    html,body{
      height:100%;
      margin:0;
      font-family:Inter,system-ui,Segoe UI,Arial;
    }

    body{
      display:flex;
      align-items:center;
      justify-content:center;
      background:linear-gradient(135deg,var(--bg1),var(--bg2));
    }

    .card{
      background:var(--card);
      width:100%;
      max-width:420px;
      padding:32px;
      border-radius:12px;
      box-shadow:0 10px 30px rgba(2,6,23,0.12);
    }

    h1{
      margin:0 0 6px;
      font-size:1.4rem;
      color:#0f172a;
      text-align:center;
    }

    p.subtitle{
      margin:0 0 18px;
      text-align:center;
      color:var(--muted);
    }

    label{
      display:block;
      font-size:0.9rem;
      margin-bottom:6px;
      color:#0f172a;
    }

    input{
      width:100%;
      padding:10px 12px;
      border:1px solid #e6e9ee;
      border-radius:8px;
      margin-bottom:14px;
      font-size:1rem;
      box-sizing:border-box;
    }

    button{
      width:100%;
      padding:12px;
      border:0;
      border-radius:8px;
      background:var(--accent);
      color:#fff;
      font-weight:600;
      cursor:pointer;
    }

    button:disabled{
      opacity:0.7;
      cursor:not-allowed;
    }

    .alt{
      text-align:center;
      margin-top:12px;
      color:var(--muted);
      font-size:0.9rem;
    }

    .error{
      color:#dc2626;
      margin-bottom:10px;
      display:none;
      text-align:center;
    }

    a{
      color:var(--accent);
      text-decoration:none;
    }

    @media(max-width:480px){
      .card{margin:16px}
    }
  </style>
</head>

<body>

  <main class="card">
    <h1>SIGN IN</h1>
    <p class="subtitle">Service Provider</p>
    <p class="subtitle">Use your email or mobile number to sign in</p>

    <div id="error" class="error"></div>

    <form id="loginForm">
      <label>Email or Mobile</label>
      <input id="eMail" name="eMail" type="text"
             placeholder="rmb@gmail.com or 09123456789" required>

      <label>Password</label>
      <input id="passwd" name="passwd" type="password"
             placeholder="Password" required>

      <div style="text-align:right;margin-bottom:14px">
        <a href="forgotPassword.php" style="font-size:0.85rem">
          Forgot Password?
        </a>
      </div>

      <button type="submit">Sign In</button>
    </form>

    <p class="alt">
      Don't have an account?
      <a href="createaccount.php">Create one</a>
    </p>
  </main>

  <script>
    const API = '../login.php';
    const form = document.getElementById('loginForm');
    const errorDiv = document.getElementById('error');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      errorDiv.style.display = 'none';

      const submitBtn = form.querySelector('button');
      submitBtn.disabled = true;
      const prevText = submitBtn.textContent;
      submitBtn.textContent = 'Signing in...';

      const formData = new FormData(form);

      try {
        const response = await fetch(API, {
          method: 'POST',
          body: formData,
          credentials: 'same-origin'
        });

        if (!response.ok) {
          throw new Error("HTTP error " + response.status);
        }

        const data = await response.json();

        if (data.status === 'success') {
          window.location.href = '../dashboard.php';
        } else {
          errorDiv.textContent = data.message || 'Login failed';
          errorDiv.style.display = 'block';
        }

      } catch (error) {
        console.error(error);
        errorDiv.textContent = 'Server error. Please try again.';
        errorDiv.style.display = 'block';
      }

      submitBtn.disabled = false;
      submitBtn.textContent = prevText;
    });
  </script>

</body>
</html>