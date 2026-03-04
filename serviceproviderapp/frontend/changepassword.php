<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Forgot Password</title>
  <style>
    :root{--bg1:#6EE7B7;--bg2:#3B82F6;--card:#ffffff;--accent:#2563eb;--muted:#64748b}
    html,body{height:100%;margin:0;font-family:Inter,system-ui,Segoe UI,Arial}
    body{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--bg1),var(--bg2));}
    .card{background:var(--card);width:100%;max-width:420px;padding:32px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.12)}
    h1{margin:0 0 6px;font-size:1.4rem;color:#0f172a;text-align:center}
    p.subtitle{margin:0 0 18px;text-align:center;color:var(--muted)}
    label{display:block;font-size:0.9rem;margin-bottom:6px;color:#0f172a}
    input[type=text]{width:100%;padding:10px 12px;border:1px solid #e6e9ee;border-radius:8px;margin-bottom:14px;font-size:1rem}
    button{width:100%;padding:12px;border:0;border-radius:8px;background:var(--accent);color:#fff;font-weight:600;cursor:pointer}
    .alt{text-align:center;margin-top:12px;color:var(--muted);font-size:0.9rem}
    .error{color:#dc2626;margin-bottom:10px;display:none;text-align:center}
    .success{color:#16a34a;margin-bottom:10px;display:none;text-align:center}
    a{color:var(--accent);text-decoration:none}
    @media(max-width:480px){.card{margin:16px}}
  </style>
</head>
<body>
  <main class="card">
    <h1>Forgot Password</h1>
    <p class="subtitle">Enter your registered mobile number</p>

    <div id="error" class="error"></div>
    <div id="success" class="success"></div>

    <form id="forgotForm">
      <label for="mobileNumber">Mobile Number</label>
      <input id="mobileNumber" name="mobileNumber" type="text" 
             placeholder="09123456789 or 639123456789" required>

      <button type="submit">Send OTP</button>
    </form>

    <p class="alt"><a href="dashboard.php">Back to Dashboard</a></p>
  </main>

  <script>
  // ✅ Correct path (go one folder up)
  const API = '../smsForOtp.php';

  const form = document.getElementById('forgotForm');
  const errorDiv = document.getElementById('error');
  const successDiv = document.getElementById('success');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';

    const mobileNumber = document.getElementById('mobileNumber').value.trim();

    const formData = new FormData();
    formData.append('action', 'send_otp');
    formData.append('mobileNumber', mobileNumber);

    try {
      const btn = form.querySelector('button');
      btn.disabled = true;
      btn.textContent = "Sending...";

      const response = await fetch(API, {
        method: 'POST',
        body: formData
      });

      // 🔥 Check if server returned valid JSON
      if (!response.ok) {
        throw new Error("HTTP error " + response.status);
      }

      const data = await response.json();

      if (data.status === 'success') {
        successDiv.textContent = data.message;
        successDiv.style.display = 'block';

        setTimeout(() => {
          window.location.href =
            "reset_password.php?mobile=" +
            encodeURIComponent(mobileNumber);
        }, 1500);

      } else {
        errorDiv.textContent = data.message || "Failed to send OTP";
        errorDiv.style.display = 'block';
      }

      btn.disabled = false;
      btn.textContent = "Send OTP";

    } catch (error) {
      console.error("REAL ERROR:", error);
      errorDiv.textContent = "Server error: " + error.message;
      errorDiv.style.display = 'block';
    }
  });
</script>
</body>
</html>