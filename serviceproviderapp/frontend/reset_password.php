<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reset password</title>
  <style>
    body{font-family:Inter,system-ui,Segoe UI,Arial;background:#f8fafc;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
    .card{background:#fff;padding:28px;border-radius:12px;box-shadow:0 8px 30px rgba(2,6,23,0.08);width:100%;max-width:420px}
    input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #e6e9ee}
    button{width:100%;padding:12px;border-radius:8px;border:0;background:#2563eb;color:#fff}
    .msg{display:none;padding:10px;margin:8px 0;border-radius:6px}
    .error{background:#fee2e2;color:#b91c1c}
    .success{background:#d1fae5;color:#065f46}
  </style>
</head>
<body>
  <div class="card">
    <h2>Reset password</h2>
    <p>Enter mobile, OTP and new password</p>
    <div id="error" class="msg error"></div>
    <div id="success" class="msg success"></div>
    <form id="resetForm">
      <input id="mobileNumber" name="mobileNumber" placeholder="09123456789 or +639123456789" required>
      <input id="otp" name="otp" placeholder="Enter OTP" required>
      <input id="newpassword" type="password" name="newpassword" placeholder="New password" required>
      <input id="newpassword2" type="password" name="newpassword2" placeholder="Confirm new password" required>
      <button type="submit">Reset password</button>
    </form>
    <p style="margin-top:12px">Back to <a href="login.php">Sign in</a></p>
  </div>
  <script>
    const API = '../smsForOtp.php';
    const form = document.getElementById('resetForm');
    const err = document.getElementById('error');
    const ok = document.getElementById('success');
    function normalize(m){return m.replace(/[^0-9]/g,'');}
    form.addEventListener('submit', async (e)=>{
      e.preventDefault(); err.style.display='none'; ok.style.display='none';
      const mobile = form.mobileNumber.value.trim();
      const otp = form.otp.value.trim();
      const p1 = form.newpassword.value; const p2 = form.newpassword2.value;
      if(!mobile || !otp || !p1 || !p2){ err.textContent='All fields required'; err.style.display='block'; return; }
      if(p1 !== p2){ err.textContent='Passwords do not match'; err.style.display='block'; return; }
      const fd = new FormData();
      fd.append('action','changepassword');
      fd.append('mobileNumber', mobile);
      fd.append('otp', otp);
      fd.append('newpassword', p1);
      try{
        const resp = await fetch(API,{method:'POST',body:fd});
        const data = await resp.json();
        if(data.status==='success'){
          ok.textContent = data.message || 'Password changed'; ok.style.display='block';
          setTimeout(()=> location.href='login.php', 1200);
        } else {
          err.textContent = data.message || 'Failed to change password'; err.style.display='block';
        }
      }catch(er){ err.textContent='Network error'; err.style.display='block'; }
    });
  </script>
</body>
</html>
