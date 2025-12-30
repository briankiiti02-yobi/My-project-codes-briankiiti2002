<?php
session_start();
require 'config.php';

$show_otp_form = false;
$success = $error = '';
$show_toast = false;

if ($_POST && isset($_POST['send_otp'])) {
    $email = trim($_POST['email']);
    
    $stmt = $pdo->prepare("SELECT id, full_name, email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $otp = sprintf("%06d", mt_rand(1, 999999));
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_code'] = $otp;
        $_SESSION['otp_time'] = time();
        
        $success = "✅ OTP Generated Successfully!<br>
                    <strong style='color:#4caf50; font-size:2rem; font-weight:700; background:#fff; padding:20px; border-radius:20px; display:inline-block; box-shadow:0 10px 30px rgba(76,175,80,0.4);'>$otp</strong><br>
                    <small style='color:#fff;'>Enter this code in boxes below (expires in 10 mins)</small>";
        $show_otp_form = true;
        
    } else {
        $show_toast = true; // TRIGGER TOAST
        $error = "Email not registered";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Busara School</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; min-height:100vh; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); display:flex; align-items:center; justify-content:center; }
        .login-container { background:rgba(255,255,255,0.1); backdrop-filter:blur(20px); padding:40px; border-radius:20px; border:1px solid rgba(255,255,255,0.2); box-shadow:0 20px 40px rgba(0,0,0,0.3); width:100%; max-width:420px; position:relative; }
        .logo { text-align:center; margin-bottom:30px; }
        .logo h1 { color:#fff; font-size:2rem; font-weight:700; background:linear-gradient(45deg,#fff,#ffe082); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .form-group { margin-bottom:20px; }
        .form-group input { width:100%; padding:15px 20px; border:none; border-radius:12px; background:rgba(255,255,255,0.9); font-size:16px; transition:all 0.3s ease; }
        .form-group input:focus { outline:none; box-shadow:0 0 0 3px rgba(124,77,255,0.3); transform:translateY(-2px); }
        
        /* PERFECT OTP INPUTS */
        .otp-inputs { display:flex; gap:15px; justify-content:center; margin:30px 0; }
        .otp-inputs input { 
            width:70px; height:70px; 
            font-size:2.5rem; font-weight:700;
            text-align:center; 
            border-radius:15px; 
            border:3px solid rgba(255,255,255,0.6); 
            background:#fff;
            font-family: 'Poppins', sans-serif;
            transition:all 0.3s ease;
        }
        .otp-inputs input:focus { 
            border-color:#7c4dff; 
            box-shadow:0 0 0 5px rgba(124,77,255,0.4);
            transform:scale(1.08);
        }
        
        .btn { width:100%; padding:15px; background:linear-gradient(45deg,#7c4dff,#ff4081); color:white; border:none; border-radius:12px; font-size:16px; font-weight:600; cursor:pointer; transition:all 0.3s ease; margin:10px 0; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 10px 25px rgba(124,77,255,0.4); }
        .alert { padding:15px 20px; border-radius:12px; margin-bottom:20px; text-align:center; font-weight:500; }
        .alert.success { background:rgba(76,175,80,0.3); color:#fff; border-left:4px solid #4caf50; }
        .alert.error { background:rgba(244,67,54,0.3); color:#fff; border-left:4px solid #f44336; }

        /* 🔥 TOAST NOTIFICATION */
        .toast { 
            position:fixed; top:20px; right:20px; 
            background:rgba(244,67,54,0.95); 
            color:#fff; padding:15px 25px; 
            border-radius:10px; font-weight:600; 
            box-shadow:0 10px 30px rgba(244,67,54,0.4); 
            transform:translateX(400px); 
            transition:all 0.4s ease; 
            z-index:1000;
            font-family:'Poppins',sans-serif;
            font-size:14px;
        }
        .toast.show { transform:translateX(0); }
        .toast::after {
            content:'✕'; position:absolute; right:12px; top:12px; 
            cursor:pointer; font-weight:700; font-size:16px;
        }
    </style>
</head>
<body>
    <!-- 🔥 TOAST POPUP -->
    <?php if ($show_toast): ?>
    <div id="emailToast" class="toast">
        Email is not registered
    </div>
    <?php endif; ?>

    <div class="login-container">
        <div class="logo">
            <h1>Busara School</h1>
            <p style="color:rgba(255,255,255,0.8);">Password Recovery</p>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!$show_otp_form): ?>
            <form method="POST">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Enter registered email (admin@busara.ac.ke)" required>
                </div>
                <button type="submit" name="send_otp" class="btn">🔐 Check Email & Generate OTP</button>
            </form>
            <p style="text-align:center; color:rgba(255,255,255,0.7); margin-top:15px;">
                Only registered emails can reset passwords
            </p>
        <?php else: ?>
            <form method="POST" action="verify_otp.php">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['otp_email']); ?>">
                <div class="form-group">
                    <label style="color:#fff; font-size:1rem; text-align:center; display:block; margin-bottom:20px; font-weight:500;">
                        Enter 6-digit OTP shown above:
                    </label>
                    <div class="otp-inputs">
                        <input type="text" name="otp1" maxlength="1" required>
                        <input type="text" name="otp2" maxlength="1" required>
                        <input type="text" name="otp3" maxlength="1" required>
                        <input type="text" name="otp4" maxlength="1" required>
                        <input type="text" name="otp5" maxlength="1" required>
                        <input type="text" name="otp6" maxlength="1" required>
                    </div>
                </div>
                <button type="submit" name="verify_otp" class="btn">✅ Verify & Reset Password</button>
            </form>
        <?php endif; ?>

        <p style="text-align:center; margin-top:25px;">
            <a href="login.php" style="color:rgba(255,255,255,0.8);">← Back to Login</a>
        </p>
    </div>

    <?php if ($show_otp_form): ?>
    <script>
        document.querySelectorAll('input[name^="otp"]').forEach((input, index) => {
            input.addEventListener('input', function() {
                if (this.value.length === 1 && index < 5) {
                    document.querySelectorAll('input[name^="otp"]')[index + 1].focus();
                }
            });
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    document.querySelectorAll('input[name^="otp"]')[index - 1].focus();
                }
            });
        });
    </script>
    <?php endif; ?>

    <script>
        // 🔥 TOAST ANIMATION
        <?php if ($show_toast): ?>
        const toast = document.getElementById('emailToast');
        toast.classList.add('show');
        
        // Auto hide after 4 seconds
        setTimeout(() => {
            toast.classList.remove('show');
        }, 4000);
        
        // Close on click
        toast.addEventListener('click', () => {
            toast.classList.remove('show');
        });
        <?php endif; ?>
    </script>
</body>
</html>
