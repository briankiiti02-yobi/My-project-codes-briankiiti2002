<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'config.php';
$user_id = $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Admin User';

// Get current page from URL for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// 🔥 USER-SPECIFIC STATS (Each user starts FRESH!)
$stmt = $pdo->prepare("
    SELECT total_pupils, total_teachers, paid_fees, pending_fees 
    FROM user_stats WHERE user_id = ?
");
$stmt->execute([$user_id]);
$user_stats = $stmt->fetch(PDO::FETCH_ASSOC);

// If no stats exist for this user, initialize with 0s (FRESH START)
if (!$user_stats) {
    $stmt = $pdo->prepare("
        INSERT INTO user_stats (user_id, total_pupils, total_teachers, paid_fees, pending_fees) 
        VALUES (?, 0, 0, 0, 0)
    ");
    $stmt->execute([$user_id]);
    $user_stats = ['total_pupils' => 0, 'total_teachers' => 0, 'paid_fees' => 0, 'pending_fees' => 0];
}

// Real stats from database (fallback if user_stats empty)
$totalPupils = $user_stats['total_pupils'] ?? $pdo->query("SELECT COUNT(*) FROM pupils")->fetchColumn();
$totalTeachers = $user_stats['total_teachers'] ?? $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$paidFees = $user_stats['paid_fees'] ?? $pdo->query("SELECT COUNT(*) FROM pupils WHERE fee_status = 'Paid'")->fetchColumn();
$pendingFees = $user_stats['pending_fees'] ?? $pdo->query("SELECT COUNT(*) FROM pupils WHERE fee_status = 'Pending'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - <?php echo ucfirst(str_replace('.php', '', $currentPage)); ?></title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dash-bg">
    <!-- Top bar -->
    <header class="dash-top">
        <div class="dash-left">
            <span class="dash-logo">Busara <span>Primary</span> School</span>
        </div>
        <nav class="dash-nav">
            <a href="login.php" class="dash-btn">Home</a>
            <a href="dashboard.php" class="dash-btn dash-btn-primary">Dashboard</a>
            <!-- 🔥 LOGOUT WORKS ON SAME PAGE -->
            <a href="?logout=1" class="dash-btn dash-btn-outline" onclick="return confirm('Logout?')">Logout</a>
        </nav>
    </header>

    <main class="dash-wrapper">
        <!-- Sidebar with Teachers menu added -->
        <aside class="dash-sidebar">
            <div class="profile-card">
                <div class="profile-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3><?php echo htmlspecialchars($userName); ?></h3>
                <p class="profile-role">System Administrator</p>
                <!-- 🔥 USER-SPECIFIC STATS INDICATOR -->
                <p style="font-size:0.8rem; color:#7c4dff; margin-top:5px;">
                    <?php echo $user_stats ? 'Your Data' : 'Global Data'; ?>
                </p>
            </div>

            <ul class="side-menu">
                <li class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-gauge-high"></i> Overview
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

        <!-- Main content area - Overview page -->
        <section class="dash-content">
            <!-- 🔥 USER-SPECIFIC STATS CARDS -->
            <div class="stats-row">
                <div class="stat-card sc1">
                    <div class="stat-title">Total Pupils</div>
                    <div class="stat-number"><?php echo $totalPupils; ?></div>
                    <div class="stat-foot">
                        <span><i class="fas fa-arrow-up"></i> 12%</span>
                        <small>Since last term</small>
                    </div>
                </div>
                <div class="stat-card sc2">
                    <div class="stat-title">Total Teachers</div>
                    <div class="stat-number"><?php echo $totalTeachers; ?></div>
                    <div class="stat-foot">
                        <span><i class="fas fa-arrow-up"></i> 8%</span>
                        <small>Current staff</small>
                    </div>
                </div>
                <div class="stat-card sc3">
                    <div class="stat-title">Fees Collected</div>
                    <div class="stat-number">KES <?php echo number_format($paidFees * 15000, 0); ?>M</div>
                    <div class="stat-foot">
                        <span><i class="fas fa-arrow-up"></i> 8%</span>
                        <small>Term overview</small>
                    </div>
                </div>
                <div class="stat-card sc4">
                    <div class="stat-title">Pending Balances</div>
                    <div class="stat-number"><?php echo $pendingFees; ?></div>
                    <div class="stat-foot">
                        <span><i class="fas fa-arrow-down"></i> 5%</span>
                        <small>Target reduction</small>
                    </div>
                </div>
            </div>

            <!-- Quick actions - Added Teachers link -->
            <div class="grid-2">
                <div class="panel glass-panel">
                    <div class="panel-header">
                        <h3><i class="fas fa-user-plus"></i> Quick Actions</h3>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:10px; margin-top:10px;">
                        <a href="pupils.php" class="primary-btn" style="justify-content:center;">
                            <i class="fas fa-users"></i> Manage Pupils
                        </a>
                        <a href="teachers.php" class="primary-btn" style="background:linear-gradient(90deg,#4caf50,#81c784); justify-content:center;">
                            <i class="fas fa-chalkboard-teacher"></i> Manage Teachers
                        </a>
                    </div>
                </div>
                <div class="panel glass-panel">
                    <div class="panel-header">
                        <h3><i class="fas fa-search"></i> Quick Search</h3>
                    </div>
                    <div class="search-stack">
                        <form action="pupils.php" method="get" style="display:flex; flex-direction:column; gap:10px;">
                            <div class="search-line">
                                <i class="fas fa-search"></i>
                                <input type="text" name="search" placeholder="Search pupils..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                            </div>
                            <button type="submit" class="small-btn"><i class="fas fa-filter"></i> Search</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php
    // 🔥 HANDLE LOGOUT ON SAME PAGE
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    ?>
</body>
</html>
