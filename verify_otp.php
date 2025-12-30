<?php
session_start();
require 'config.php';

$success = $error = '';

if ($_POST && isset($_POST['verify_otp'])) {
    $email = $_POST['email'];
    $otp_entered = $_POST['otp1'] . $_POST['otp2'] . $_POST['otp3'] . $_POST['otp4'] . $_POST['otp5'] . $_POST['otp6'];
    
    // Verify OTP (10 min expiry)
    if (isset($_SESSION['otp_email']) && $_SESSION['otp_email'] === $email &&
        isset($_SESSION['otp_code']) && $_SESSION['otp_code'] === $otp_entered &&
        (time() - $_SESSION['otp_time']) < 600) {
        
        $_SESSION['reset_email'] = $email;
        $success = "Code verified successfully!";
    } else {
        $error = "Invalid or expired code. Try again.";
        $show_email_form = true;
    }
}

if ($_POST && isset($_POST['reset_password']) && isset($_SESSION['reset_email'])) {
    $email = $_SESSION['reset_email'];
    if ($_POST['password'] === $_POST['confirm_password'] && strlen($_POST['password']) >= 6) {
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
        if ($stmt->execute([$password_hash, $email])) {
            // Clear all OTP sessions
            unset($_SESSION['otp_email'], $_SESSION['otp_code'], $_SESSION['otp_time'], $_SESSION['reset_email']);
            $reset_success = "Password reset successfully! You can now login.";
        } else {
            $error = "Failed to update password. Try again.";
        }
    } else {
        $error = "Passwords don't match or too short (minimum 6 characters).";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Busara School</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; min-height:100vh; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); display:flex; align-items:center; justify-content:center; }
        .login-container { background:rgba(255,255,255,0.1); backdrop-filter:blur(20px); padding:40px; border-radius:20px; border:1px solid rgba(255,255,255,0.2); box-shadow:0 20px 40px rgba(0,0,0,0.3); width:100%; max-width:400px; }
        .logo { text-align:center; margin-bottom:30px; }
        .logo h1 { color:#fff; font-size:2rem; font-weight:700; background:linear-gradient(45deg,#fff,#ffe082); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .form-group { margin-bottom:20px; position:relative; }
        .form-group input { width:100%; padding:15px 20px 15px 50px; border:none; border-radius:12px; background:rgba(255,255,255,0.9); font-size:16px; transition:all 0.3s ease; }
        .form-group input:focus { outline:none; box-shadow:0 0 0 3px rgba(124,77,255,0.3); transform:translateY(-2px); }
        .btn { width:100%; padding:15px; background:linear-gradient(45deg,#7c4dff,#ff4081); color:white; border:none; border-radius:12px; font-size:16px; font-weight:600; cursor:pointer; transition:all 0.3s ease; margin:10px 0; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 10px 25px rgba(124,77,255,0.4); }
        .alert { padding:12px 16px; border-radius:12px; margin-bottom:20px; text-align:center; font-weight:500; }
        .alert.success { background:rgba(76,175,80,0.2); color:#b9f6ca; border-left:4px solid #4caf50; }
        .alert.error { background:rgba(244,67,54,0.2); color:#ff8a80; border-left:4px solid #f44336; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>Busara School</h1>
            <p style="color:rgba(255,255,255,0.8); margin-top:5px;">Set New Password</p>
        </div>

        <?php if (isset($reset_success)): ?>
            <div class="alert success"><?php echo $reset_success; ?></div>
            <a href="login.php" class="btn" style="background:linear-gradient(45deg,#4caf50,#81c784);">Go to Login</a>
        <?php elseif (isset($success)): ?>
            <!-- Reset Password Form -->
            <form method="POST">
                <div class="form-group">
                    <input type="email" value="<?php echo htmlspecialchars($_SESSION['reset_email']); ?>" readonly style="background:rgba(255,255,255,0.6);">
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="New password (min 6 chars)" required minlength="6">
                </div>
                <div class="form-group">
                    <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                </div>
                <button type="submit" name="reset_password" class="btn">Set New Password</button>
            </form>
        <?php elseif (isset($error) && isset($show_email_form)): ?>
            <div class="alert error"><?php echo $error; ?></div>
            <a href="forgot_password.php" class="btn">Send New Code</a>
        <?php else: ?>
            <div class="alert error">Session expired. Please request a new code.</div>
            <a href="forgot_password.php" class="btn">Get New Code</a>
        <?php endif; ?>

        <p style="text-align:center; margin-top:25px;">
            <a href="login.php" style="color:rgba(255,255,255,0.8); text-decoration:none;">← Back to Login</a>
        </p>
    </div>
</body>
</html>
