<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Create account</title>
  <style>
    :root{--bg1:#6EE7B7;--bg2:#3B82F6;--card:#ffffff;--accent:#2563eb;--muted:#64748b}
    html,body{height:100%;margin:0;font-family:Inter,system-ui,Segoe UI,Arial}
    body{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--bg1),var(--bg2));}
    .card{background:var(--card);width:100%;max-width:420px;padding:32px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.12)}
    h1{margin:0 0 6px;font-size:1.4rem;color:#0f172a;text-align:center}
    p.subtitle{margin:0 0 18px;text-align:center;color:var(--muted)}
    label{display:block;font-size:0.9rem;margin-bottom:6px;color:#0f172a}
    input{width:100%;padding:10px 12px;border:1px solid #e6e9ee;border-radius:8px;margin-bottom:14px;font-size:1rem;box-sizing:border-box}
    button{width:100%;padding:12px;border:0;border-radius:8px;background:var(--accent);color:#fff;font-weight:600;cursor:pointer}
    .alt{text-align:center;margin-top:12px;color:var(--muted);font-size:0.9rem}
    .error{color:#dc2626;margin-bottom:10px;display:none;text-align:center}
    .success{color:#065f46;background:#d1fae5;padding:10px;border-radius:6px;margin-bottom:10px;text-align:center;display:none}
    a{color:var(--accent);text-decoration:none}
    @media(max-width:480px){.card{margin:16px}}
  </style>
</head>
<body>
  <main class="card" role="main">
    <h1>CREATE ACCOUNT</h1>
    <p class="subtitle">Service Provider</p>
    <p class="subtitle">Register using email and mobile number</p>
    <div id="error" class="error"></div>
    <div id="success" class="success"></div>
    <form id="createForm">
      <label for="eMail">Email</label>
      <input id="eMail" name="eMail" type="email" placeholder="rmb@gmail.com" required>

      <label for="mobileNumber">Mobile Number</label>
      <input id="mobileNumber" name="mobileNumber" type="text" placeholder="09123456789 or +639123456789" required>

      <label for="passwd">Password</label>
      <input id="passwd" name="passwd" type="password" placeholder="Choose a password" required>

      <label for="passwd2">Confirm Password</label>
      <input id="passwd2" name="passwd2" type="password" placeholder="Repeat password" required>

      <button type="submit">Create account</button>
    </form>
    <p class="alt">Already have an account? <a href="login.php">Sign in</a></p>
  </main>

  <script>
    const API = '../createUser.php';
    const form = document.getElementById('createForm');
    const errorDiv = document.getElementById('error');
    const successDiv = document.getElementById('success');

    function validateMobile(input){
      const digits = input.replace(/[^0-9]/g, '');
      return (digits.length === 11 || digits.length === 10 || (digits.length === 12 && digits.startsWith('63')));
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      errorDiv.style.display = 'none';
      successDiv.style.display = 'none';

      const email = form.eMail.value.trim();
      const mobile = form.mobileNumber.value.trim();
      const p1 = form.passwd.value;
      const p2 = form.passwd2.value;

      if (!email || !mobile || !p1 || !p2) {
        errorDiv.textContent = 'All fields are required';
        errorDiv.style.display = 'block';
        return;
      }
      if (p1 !== p2) {
        errorDiv.textContent = 'Passwords do not match';
        errorDiv.style.display = 'block';
        return;
      }
      if (!validateMobile(mobile)) {
        errorDiv.textContent = 'Invalid mobile format';
        errorDiv.style.display = 'block';
        return;
      }

      const submitBtn = form.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      const prevText = submitBtn.textContent;
      submitBtn.textContent = 'Creating...';

      const fd = new FormData();
      fd.append('eMail', email);
      fd.append('mobileNumber', mobile);
      fd.append('passwd', p1);

      try{
        const resp = await fetch(API, { method: 'POST', body: fd });
        const data = await resp.json();
        if (data.status === 'success'){
          successDiv.textContent = data.message || 'Account created';
          successDiv.style.display = 'block';
          setTimeout(()=>{ window.location.href = 'login.php'; }, 1200);
        } else {
          errorDiv.textContent = data.message || 'Failed to create account';
          errorDiv.style.display = 'block';
        }
      } catch (err){
        errorDiv.textContent = 'Network or server error';
        errorDiv.style.display = 'block';
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = prevText;
      }
    });
  </script>
</body>
</html>
