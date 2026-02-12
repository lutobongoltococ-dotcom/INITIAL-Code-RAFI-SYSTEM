<?php
// Optional: show error message from URL
$error = isset($_GET["error"]) ? "Invalid username or password." : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login — RAFI Microfinance</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="login.css">
  <style>
    .bg-image{
      position:fixed;
      inset:0;
      background-image: url('https://images.unsplash.com/photo-1467269204594-9661b134dd2b?q=80&w=1800&auto=format&fit=crop&ixlib=rb-4.0.3&s=1b7d6a6f1a4b3e3f8f1f2a9d9c3b2e7f');
      background-size:cover;
      background-position:center;
      filter: blur(2px) saturate(0.9) brightness(0.85);
      z-index: -2;
    }

    body::before{
      content:"";
      position:fixed;
      inset:0;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.18));
      z-index:-1;
    }
  </style>
</head>

<body>
  <div class="bg-image"></div>

  <main class="login-wrap">
    <div class="glass-card">
      <div class="brand-top">
        <div class="crest">
          <img src="img/rafi-logo.png" alt="RAFI Microfinance logo" class="crest-img">
        </div>
      </div>

      <h2 class="login-title">Login</h2>

      <!-- ✅ PHP FORM (POST to actions/login_process.php) -->
      <form method="POST" action="actions/login_process.php" class="login-form" autocomplete="off">

        <label class="input-group">
          <span class="icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </span>
          <input name="username" type="text" placeholder="Username" required />
        </label>

        <label class="input-group">
          <span class="icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </span>
          <input name="password" type="password" placeholder="Password" required />
        </label>

        <button class="btn-login" type="submit">Login</button>

        <p class="login-error" aria-live="polite">
          <?php echo htmlspecialchars($error); ?>
        </p>

      </form>
    </div>
  </main>
</body>
</html>
