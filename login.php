<?php
session_start();
require 'config.php';

$error = '';

// If already logged in, go straight to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
        $error = "Please enter email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password_hash'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name']  = $user['full_name'];

            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - Login</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-bg">
    <header class="top-nav">
        <div class="nav-left">
            <span class="nav-logo">Busara <span>Primary</span> School</span>
        </div>
        <nav class="nav-buttons">
            <a href="login.php" class="nav-btn">Home</a>
            <a href="dashboard.php" class="nav-btn nav-btn-primary">Dashboard</a>
            <a href="logout.php" class="nav-btn nav-btn-outline">Logout</a>
        </nav>
    </header>

    <main class="login-wrapper">
        <section class="glass-card">
            <h3 style="font-size:1rem; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px;">
                Busara Primary School
            </h3>
            <h2>Login</h2>
            <p class="subtitle">Access your school records dashboard</p>

            <?php if ($error): ?>
                <p style="color:#ffb3b3; font-size:0.85rem; margin-bottom:10px;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <form class="login-form" method="post" action="">
                <div class="field">
                    <label>Email</label>
                    <div class="field-inner">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="example@busara.ac.ke" required>
                    </div>
                </div>

                <div class="field">
                    <label>Password</label>
                    <div class="field-inner">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="Enter password" required>
                    </div>
                </div>

                <div class="options-row">
                    <label class="checkbox">
                        <input type="checkbox">
                        <span>Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <span>Login</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="small-links">
                <span>New here? <a href="signup.php">Sign up</a></span>
            </div>
        </section>
    </main>
</body>
</html>
