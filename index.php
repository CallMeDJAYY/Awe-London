<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'login';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($action === 'register') {
        $fullName = trim($_POST['full_name'] ?? '');
        if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $error = 'Enter your name, a valid email, and a password of at least 6 characters.';
        } else {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'An account with that email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
                $insert->execute([$fullName, $email, $hash]);
                $success = 'Account created. Please sign in below to access Awe London.';
            }
        }
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: home.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In | Awe London Nail Studio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body class="auth-body">
  <main class="auth-card">
    <div style="text-align: center; margin-bottom: 1.5rem;">
      <div class="brand-logo">Awe <span>London</span></div>
      <p class="muted-text" style="margin-top: 0.35rem;">Client Portal &amp; Studio Booking Access</p>
    </div>

    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="auth-tabs">
      <button type="button" class="filter-btn active" id="tabLogin">Sign In</button>
      <button type="button" class="filter-btn" id="tabRegister">Create Account</button>
    </div>

    <form method="POST" id="loginForm" class="stack-form">
      <input type="hidden" name="action" value="login" />
      <div class="form-group">
        <label for="loginEmail">Email Address</label>
        <input type="email" id="loginEmail" name="email" required placeholder="you@example.co.uk" />
      </div>
      <div class="form-group">
        <label for="loginPassword">Password</label>
        <input type="password" id="loginPassword" name="password" required placeholder="••••••••" />
      </div>
      <button type="submit" class="btn-primary" style="width: 100%;">Enter Studio Site</button>
    </form>

    <form method="POST" id="registerForm" class="stack-form" style="display: none;">
      <input type="hidden" name="action" value="register" />
      <div class="form-group">
        <label for="regName">Full Name</label>
        <input type="text" id="regName" name="full_name" required placeholder="e.g. Amara Mensah" />
      </div>
      <div class="form-group">
        <label for="regEmail">Email Address</label>
        <input type="email" id="regEmail" name="email" required placeholder="you@example.co.uk" />
      </div>
      <div class="form-group">
        <label for="regPassword">Password (min 6 characters)</label>
        <input type="password" id="regPassword" name="password" minlength="6" required placeholder="Create password" />
      </div>
      <button type="submit" class="btn-primary" style="width: 100%;">Register Account</button>
    </form>
  </main>

  <script>
    const tabLogin = document.getElementById('tabLogin');
    const tabRegister = document.getElementById('tabRegister');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    tabLogin.addEventListener('click', () => {
      tabLogin.classList.add('active');
      tabRegister.classList.remove('active');
      loginForm.style.display = 'grid';
      registerForm.style.display = 'none';
    });

    tabRegister.addEventListener('click', () => {
      tabRegister.classList.add('active');
      tabLogin.classList.remove('active');
      registerForm.style.display = 'grid';
      loginForm.style.display = 'none';
    });
  </script>
</body>
</html>
