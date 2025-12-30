<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'config.php';
$userName = $_SESSION['user_name'] ?? 'Admin User';
$currentPage = basename($_SERVER['PHP_SELF']);

// Handle fee payments
$message = '';
if ($_POST && isset($_POST['pay_fee'])) {
    $stmt = $pdo->prepare("UPDATE pupils SET fee_status = ? WHERE id = ?");
    if ($stmt->execute([$_POST['fee_status'], $_POST['pupil_id']])) {
        $message = "Fee status updated successfully!";
    }
}

// Fetch pupils with fees data
$stmt = $pdo->query("SELECT * FROM pupils ORDER BY fee_status ASC, name ASC");
$pupils = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - Fees</title>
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

            <div class="panel glass-panel full-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-file-invoice-dollar"></i> Fee Management (KES 15,000 per term)</h3>
                </div>
                <div class="table-wrap">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pupil Name</th>
                                <th>Class</th>
                                <th>Parent Contact</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pupils)): ?>
                                <tr>
                                    <td colspan="7" style="text-align:center; padding:40px; color:rgba(255,255,255,0.5);">
                                        <i class="fas fa-file-invoice-dollar" style="font-size:3rem; margin-bottom:12px; opacity:0.5;"></i>
                                        <div>No pupils found. Add pupils first!</div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pupils as $pupil): ?>
                                <tr>
                                    <td><?php echo $pupil['id']; ?></td>
                                    <td><?php echo htmlspecialchars($pupil['name']); ?></td>
                                    <td><?php echo htmlspecialchars($pupil['class']); ?></td>
                                    <td><?php echo htmlspecialchars($pupil['parent_contact']); ?></td>
                                    <td>KES 15,000</td>
                                    <td><span class="tag <?php echo strtolower($pupil['fee_status']); ?>"><?php echo $pupil['fee_status']; ?></span></td>
                                    <td>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="pupil_id" value="<?php echo $pupil['id']; ?>">
                                            <select name="fee_status" style="margin-right:8px; padding:4px 8px; border-radius:6px; background:rgba(0,0,0,0.3); color:#fff; border:1px solid rgba(255,255,255,0.3);">
                                                <option value="Pending" <?php echo $pupil['fee_status']=='Pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="Paid" <?php echo $pupil['fee_status']=='Paid' ? 'selected' : ''; ?>>Paid</option>
                                                <option value="Partial" <?php echo $pupil['fee_status']=='Partial' ? 'selected' : ''; ?>>Partial</option>
                                            </select>
                                            <button type="submit" name="pay_fee" class="icon-btn" title="Update Status">
                                                <i class="fas fa-save"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
