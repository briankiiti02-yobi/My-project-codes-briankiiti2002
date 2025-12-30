<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'config.php';
$userName = $_SESSION['user_name'] ?? 'Admin User';

// Get current page for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Handle form submissions
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_pupil'])) {
        $stmt = $pdo->prepare("INSERT INTO pupils (name, age, gender, class, stream, parent_contact, fee_status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$_POST['name'], $_POST['age'], $_POST['gender'], $_POST['class'], $_POST['stream'], $_POST['parent_contact'], $_POST['fee_status']])) {
            $message = "Pupil added successfully!";
        } else {
            $message = "Error adding pupil.";
        }
    }
    
    if (isset($_POST['delete_pupil'])) {
        $stmt = $pdo->prepare("DELETE FROM pupils WHERE id = ?");
        if ($stmt->execute([$_POST['pupil_id']])) {
            $message = "Pupil deleted successfully!";
        }
    }
}

// Search and fetch pupils
$search = $_GET['search'] ?? '';
$where = $search ? "WHERE name LIKE ? OR class LIKE ? OR parent_contact LIKE ?" : '';
$stmt = $pdo->prepare("SELECT * FROM pupils $where ORDER BY created_at DESC");
if ($search) {
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt->execute();
}
$pupils = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - Pupils</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dash-bg">

    <!-- Top bar - IDENTICAL to dashboard.php -->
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
        <!-- Sidebar - IDENTICAL to dashboard.php with active highlighting -->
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

        <!-- Main content area - Pupils specific -->
        <section class="dash-content">
            <?php if ($message): ?>
                <div style="background:rgba(76,175,80,0.2); padding:12px 16px; border-radius:12px; border-left:4px solid #4caf50; margin-bottom:20px; color:#b9f6ca;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Add Pupil Form -->
            <div class="panel glass-panel" style="margin-bottom:24px;">
                <div class="panel-header">
                    <h3><i class="fas fa-user-plus"></i> Add New Pupil</h3>
                </div>
                <form class="pupil-form" method="post">
                    <div class="form-row">
                        <div class="field">
                            <label>Full Name</label>
                            <input type="text" name="name" placeholder="John Kamau" required>
                        </div>
                        <div class="field">
                            <label>Age</label>
                            <input type="number" name="age" min="5" max="18" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="">Select</option>
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Class</label>
                            <input type="text" name="class" placeholder="Grade 5A" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label>Stream</label>
                            <input type="text" name="stream" placeholder="A">
                        </div>
                        <div class="field">
                            <label>Parent Contact</label>
                            <input type="tel" name="parent_contact" placeholder="+254 712 345 678" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label>Fee Status</label>
                            <select name="fee_status" required>
                                <option>Pending</option>
                                <option>Paid</option>
                                <option>Partial</option>
                            </select>
                        </div>
                        <button type="submit" name="add_pupil" class="primary-btn">
                            <i class="fas fa-plus"></i> Add Pupil
                        </button>
                    </div>
                </form>
            </div>

            <!-- Pupils Table -->
            <div class="panel glass-panel full-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-users"></i> Pupil Records (<?php echo count($pupils); ?> total)</h3>
                    <div class="panel-actions">
                        <a href="?search=&clear=1" class="small-btn" style="text-decoration:none;"><i class="fas fa-refresh"></i> Clear Filter</a>
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Class</th>
                                <th>Stream</th>
                                <th>Contact</th>
                                <th>Fees</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pupils)): ?>
                                <tr>
                                    <td colspan="8" style="text-align:center; padding:40px; color:rgba(255,255,255,0.5);">
                                        <i class="fas fa-users" style="font-size:3rem; margin-bottom:12px; opacity:0.5;"></i>
                                        <div>No pupils found<?php echo $search ? ' matching "' . htmlspecialchars($search) . '"' : ''; ?>.</div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pupils as $pupil): ?>
                                <tr>
                                    <td><?php echo $pupil['id']; ?></td>
                                    <td><?php echo htmlspecialchars($pupil['name']); ?></td>
                                    <td><?php echo $pupil['age']; ?></td>
                                    <td><?php echo htmlspecialchars($pupil['class']); ?></td>
                                    <td><?php echo htmlspecialchars($pupil['stream'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($pupil['parent_contact']); ?></td>
                                    <td><span class="tag <?php echo strtolower($pupil['fee_status']); ?>"><?php echo $pupil['fee_status']; ?></span></td>
                                    <td>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="pupil_id" value="<?php echo $pupil['id']; ?>">
                                            <button type="submit" name="delete_pupil" class="icon-btn danger" 
                                                    onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($pupil['name']); ?>?')">
                                                <i class="fas fa-trash"></i>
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
