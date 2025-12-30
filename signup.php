<?php
session_start();
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    } elseif ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);

            $_SESSION['user_id']    = $pdo->lastInsertId();
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name']  = $name;

            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "Email already registered.";
            } else {
                $errors[] = "Error creating account: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - Sign Up</title>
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
            <h2>Sign Up</h2>
            <p class="subtitle">Create an account to access the records system</p>

            <?php if ($errors): ?>
                <ul style="color:#ffb3b3; font-size:0.85rem; margin-bottom:10px; padding-left:18px;">
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form class="login-form" method="post" action="">
                <div class="field">
                    <label>Full Name</label>
                    <div class="field-inner">
                        <i class="fas fa-user"></i>
                        <input type="text" name="full_name" placeholder="Enter your full name" required>
                    </div>
                </div>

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
                        <input type="password" name="password" placeholder="Create password" required>
                    </div>
                </div>

                <div class="field">
                    <label>Confirm Password</label>
                    <div class="field-inner">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="confirm_password" placeholder="Confirm password" required>
                    </div>
                </div>

                <div class="options-row">
                    <label class="checkbox">
                        <input type="checkbox" required>
                        <span>I agree to the terms and conditions</span>
                    </label>
                </div>

                <button type="submit" class="login-btn">
                    <span>Sign Up</span>
                    <i class="fas fa-user-plus"></i>
                </button>
            </form>

            <div class="small-links">
                <span>Already have an account? <a href="login.php">Login</a></span>
            </div>
        </section>
    </main>
</body>
</html>
