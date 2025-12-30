<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'config.php';
$userName = $_SESSION['user_name'] ?? 'Admin User';
$currentPage = basename($_SERVER['PHP_SELF']);

// Handle school settings update
$message = '';
if ($_POST && isset($_POST['update_settings'])) {
    // In real app, you'd update a settings table - here we just show success
    $message = "School settings updated successfully!";
}

// Fetch current admin user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$adminUser = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - Settings</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dash-bg">
    <header class="dash-top">
        <div class="dash-left">
            <span class="dash-logo">Busara <span>Primary</span> School</span>
        </div>
        <nav class="dash-nav">
            <a href="login.php" class="dash-btn">Home</a>
            <a href="dashboard.php" class="dash-btn dash-btn-primary">Dashboard</a>
            <a href="logout.php" class="dash-btn dash-btn-outline">Logout</a>
        </nav>
    </header>

    <main class="dash-wrapper">
        <aside class="dash-sidebar">
            <div class="profile-card">
                <div class="profile-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3><?php echo htmlspecialchars($userName); ?></h3>
                <p class="profile-role">System Administrator</p>
            </div>
            <ul class="side-menu">
                <li class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
                    <a href="dashboard.php"><i class="fas fa-gauge-high"></i> Overview</a>
                </li>
                <li class="<?php echo $currentPage == 'pupils.php' ? 'active' : ''; ?>">
                    <a href="pupils.php"><i class="fas fa-users"></i> Pupils</a>
                </li>
                <li class="<?php echo $currentPage == 'teachers.php' ? 'active' : ''; ?>">
                    <a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
                </li>
                <li class="<?php echo $currentPage == 'fees.php' ? 'active' : ''; ?>">
                    <a href="fees.php"><i class="fas fa-file-invoice-dollar"></i> Fees</a>
                </li>
                <li class="<?php echo $currentPage == 'exams.php' ? 'active' : ''; ?>">
                    <a href="exams.php"><i class="fas fa-book-open"></i> Exams</a>
                </li>
                <li class="<?php echo $currentPage == 'settings.php' ? 'active' : ''; ?>">
                    <a href="settings.php"><i class="fas fa-gears"></i> Settings</a>
                </li>
            </ul>
        </aside>

        <section class="dash-content">
            <?php if ($message): ?>
                <div style="background:rgba(76,175,80,0.2); padding:12px 16px; border-radius:12px; border-left:4px solid #4caf50; margin-bottom:20px; color:#b9f6ca;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="grid-2">
                <!-- School Settings -->
                <div class="panel glass-panel">
                    <div class="panel-header">
                        <h3><i class="fas fa-school"></i> School Settings</h3>
                    </div>
                    <form class="pupil-form" method="post">
                        <div class="form-row">
                            <div class="field">
                                <label>School Fee (KES)</label>
                                <input type="number" name="school_fee" placeholder="15000" value="15000">
                            </div>
                            <div class="field">
                                <label>Current Term</label>
                                <select name="current_term">
                                    <option>Term 1 2025</option>
                                    <option>Term 2 2025</option>
                                    <option>Term 3 2025</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="field">
                                <label>School Starts</label>
                                <input type="date" name="school_start" value="2025-01-13">
                            </div>
                            <div class="field">
                                <label>School Ends</label>
                                <input type="date" name="school_end" value="2025-11-28">
                            </div>
                        </div>
                        <button type="submit" name="update_settings" class="primary-btn">
                            <i class="fas fa-save"></i> Update Settings
                        </button>
                    </form>
                </div>

                <!-- Admin Profile -->
                <div class="panel glass-panel">
                    <div class="panel-header">
                        <h3><i class="fas fa-user-cog"></i> Admin Profile</h3>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,#7c4dff,#ff4081); display:flex; align-items:center; justify-content:center; font-size:1rem;">
                                <?php echo strtoupper(substr($userName, 0, 1)); ?>
                            </div>
                            <div>
                                <div style="font-weight:600; margin-bottom:2px;"><?php echo htmlspecialchars($userName); ?></div>
                                <div style="font-size:0.8rem; color:rgba(255,255,255,0.7);">System Administrator</div>
                            </div>
                        </div>
                        <div style="display:flex; gap:8px; font-size:0.8rem;">
                            <span style="color:#4caf50;"><i class="fas fa-circle" style="font-size:0.5rem;"></i> Active</span>
                            <span style="color:#ffe082;">Last login: <?php echo date('M j, H:i'); ?></span>
                        </div>
                        <a href="#" class="small-btn" style="justify-content:center;">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Info & Backup -->
            <div class="panel glass-panel full-panel" style="margin-top:20px;">
                <div class="panel-header">
                    <h3><i class="fas fa-info-circle"></i> System Information</h3>
                </div>
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px; margin-top:20px;">
                    <?php
                    $totalPupils = $pdo->query("SELECT COUNT(*) FROM pupils")->fetchColumn();
                    $totalTeachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
                    $totalExams = $pdo->query("SELECT COUNT(*) FROM exams")->fetchColumn();
                    ?>
                    <div>
                        <div style="font-size:1.4rem; font-weight:700; margin-bottom:4px; color:#ffe082;">
                            <?php echo $totalPupils; ?> Pupils
                        </div>
                        <div style="font-size:0.8rem; color:rgba(255,255,255,0.6);">Total registered pupils</div>
                    </div>
                    <div>
                        <div style="font-size:1.4rem; font-weight:700; margin-bottom:4px; color:#ffe082;">
                            <?php echo $totalTeachers; ?> Teachers
                        </div>
                        <div style="font-size:0.8rem; color:rgba(255,255,255,0.6);">Current staff members</div>
                    </div>
                    <div>
                        <div style="font-size:1.4rem; font-weight:700; margin-bottom:4px; color:#ffe082;">
                            <?php echo $totalExams; ?> Exam Records
                        </div>
                        <div style="font-size:0.8rem; color:rgba(255,255,255,0.6);">Results entered</div>
                    </div>
                    <div>
                        <div style="font-size:1.4rem; font-weight:700; margin-bottom:4px; color:#4caf50;">
                            Busara School v1.0
                        </div>
                        <div style="font-size:0.8rem; color:rgba(255,255,255,0.6);">Dashboard System</div>
                    </div>
                </div>
                <div style="display:flex; gap:12px; margin-top:24px; padding-top:20px; border-top:1px solid rgba(255,255,255,0.1);">
                    <a href="#" class="primary-btn" style="background:linear-gradient(90deg,#f57c00,#ff9800);">
                        <i class="fas fa-download"></i> Backup Database
                    </a>
                    <a href="#" class="small-btn outline">
                        <i class="fas fa-sync-alt"></i> Clear Cache
                    </a>
                    <button class="small-btn" style="background:linear-gradient(90deg,#d32f2f,#f44336);" onclick="confirm('Reset all data? This cannot be undone.')">
                        <i class="fas fa-trash"></i> Reset System
                    </button>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
