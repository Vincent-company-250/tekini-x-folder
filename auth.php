<?php include 'auth-backend.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login & Sign Up |Tekini_X Coding Academy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="auth.css" />
  <style>
    .site-title {
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 30px;
      color: #0077cc;
    }

    @media screen and (max-width: 480px) {
      .site-title {
        font-size: 22px;
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="auth-wrapper">
    <div class="form-container">

      <!-- 🏫 Bugesera Coding Academy Title -->
      <div class="site-title">Tekini_X Coding Academy</div>

      <div class="toggle-btns">
        <button id="loginToggle" class="active">Login</button>
        <button id="signupToggle">Sign Up</button>
      </div>

      <!-- Login Form -->
      <form id="loginForm" class="auth-form" method="POST" action="">
        <input type="hidden" name="action" value="login">
        <h2>Login</h2>
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" id="loginPassword" name="password" placeholder="Password" required />
        <label><input type="checkbox" onclick="togglePassword('loginPassword')"> Show Password</label>
        <button type="submit">Login</button>
        <?php
          if (isset($_POST['action']) && $_POST['action'] === 'login' && !empty($message)) {
            echo $message;
          }
        ?>
      </form>

      <!-- Signup Form -->
      <form id="signupForm" class="auth-form hidden" method="POST" action="">
        <input type="hidden" name="action" value="signup">
        <h2>Sign Up</h2>
        <input type="text" name="fullname" placeholder="Full Name" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" id="signupPassword" name="password" placeholder="Password" required />
        <label><input type="checkbox" onclick="togglePassword('signupPassword')"> Show Password</label>
        <button type="submit">Create Account</button>
        <?php
          if (isset($_POST['action']) && $_POST['action'] === 'signup' && !empty($message)) {
            echo $message;
          }
        ?>
      </form>
    </div>
  </div>

  <script>
    const loginToggle = document.getElementById("loginToggle");
    const signupToggle = document.getElementById("signupToggle");
    const loginForm = document.getElementById("loginForm");
    const signupForm = document.getElementById("signupForm");

    loginToggle.addEventListener("click", () => {
      loginToggle.classList.add("active");
      signupToggle.classList.remove("active");
      loginForm.classList.remove("hidden");
      signupForm.classList.add("hidden");
    });

    signupToggle.addEventListener("click", () => {
      signupToggle.classList.add("active");
      loginToggle.classList.remove("active");
      signupForm.classList.remove("hidden");
      loginForm.classList.add("hidden");
    });

    function togglePassword(id) {
      const field = document.getElementById(id);
      field.type = field.type === "password" ? "text" : "password";
    }
  </script>
</body>
</html>
