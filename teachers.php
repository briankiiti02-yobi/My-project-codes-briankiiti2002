<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'config.php';
$userName = $_SESSION['user_name'] ?? 'Admin User';
$currentPage = basename($_SERVER['PHP_SELF']);

// Handle form submissions
$message = '';

// Search functionality
$search = $_GET['search'] ?? '';
$where = $search ? "WHERE full_name LIKE ? OR email LIKE ? OR subject LIKE ?" : '';

// Handle add teacher
if ($_POST && isset($_POST['add_teacher'])) {
    $stmt = $pdo->prepare("INSERT INTO teachers (full_name, email, phone, subject, class_assigned) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['subject'], $_POST['class_assigned']])) {
        $message = "Teacher added successfully!";
    }
}

// Handle delete teacher
if ($_POST && isset($_POST['delete_teacher'])) {
    $stmt = $pdo->prepare("DELETE FROM teachers WHERE id = ?");
    if ($stmt->execute([$_POST['teacher_id']])) {
        $message = "Teacher deleted successfully!";
    }
}

// Fetch teachers with search
$stmt = $pdo->prepare("SELECT * FROM teachers $where ORDER BY created_at DESC");
if ($search) {
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt->execute();
}
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - Teachers</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; }
        .modal-content { background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 24px; border: 1px solid rgba(255,255,255,0.3); max-width: 500px; width: 90%; }
    </style>
</head>
<body class="dash-bg">
    <!-- SAME header/sidebar as before -->
    <header class="dash-top">
        <div class="dash-left"><span class="dash-logo">Busara <span>Primary</span> School</span></div>
        <nav class="dash-nav">
            <a href="login.php" class="dash-btn">Home</a>
            <a href="dashboard.php" class="dash-btn dash-btn-primary">Dashboard</a>
            <a href="logout.php" class="dash-btn dash-btn-outline">Logout</a>
        </nav>
    </header>

    <main class="dash-wrapper">
        <aside class="dash-sidebar">
            <div class="profile-card">
                <div class="profile-avatar"><i class="fas fa-user-shield"></i></div>
                <h3><?php echo htmlspecialchars($userName); ?></h3>
                <p class="profile-role">System Administrator</p>
            </div>
            <ul class="side-menu">
                <li class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>"><a href="dashboard.php"><i class="fas fa-gauge-high"></i> Overview</a></li>
                <li class="<?php echo $currentPage == 'pupils.php' ? 'active' : ''; ?>"><a href="pupils.php"><i class="fas fa-users"></i> Pupils</a></li>
                <li class="<?php echo $currentPage == 'teachers.php' ? 'active' : ''; ?>"><a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a></li>
                <li class="<?php echo $currentPage == 'fees.php' ? 'active' : ''; ?>"><a href="fees.php"><i class="fas fa-file-invoice-dollar"></i> Fees</a></li>
                <li class="<?php echo $currentPage == 'exams.php' ? 'active' : ''; ?>"><a href="exams.php"><i class="fas fa-book-open"></i> Exams</a></li>
                <li class="<?php echo $currentPage == 'settings.php' ? 'active' : ''; ?>"><a href="settings.php"><i class="fas fa-gears"></i> Settings</a></li>
            </ul>
        </aside>

        <section class="dash-content">
            <?php if ($message): ?>
                <div style="background:rgba(76,175,80,0.2); padding:12px 16px; border-radius:12px; border-left:4px solid #4caf50; margin-bottom:20px; color:#b9f6ca;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- SEARCH FILTER -->
            <div class="panel glass-panel" style="margin-bottom:16px;">
                <div class="panel-header">
                    <h3><i class="fas fa-search"></i> Search Teachers</h3>
                </div>
                <form method="get" style="display:flex; gap:12px;">
                    <div class="search-line" style="flex:1;">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search by name, email, subject..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <button type="submit" class="small-btn"><i class="fas fa-search"></i> Filter</button>
                    <a href="teachers.php" class="small-btn" style="line-height:28px;">Clear</a>
                </form>
            </div>

            <!-- Add Teacher Form -->
            <div class="panel glass-panel" style="margin-bottom:24px;">
                <div class="panel-header"><h3><i class="fas fa-user-plus"></i> Add New Teacher</h3></div>
                <form class="pupil-form" method="post">
                    <div class="form-row">
                        <div class="field"><label>Full Name</label><input type="text" name="full_name" placeholder="Jane Muthoni" required></div>
                        <div class="field"><label>Email</label><input type="email" name="email" placeholder="jane@busara.ac.ke" required></div>
                    </div>
                    <div class="form-row">
                        <div class="field"><label>Phone</label><input type="tel" name="phone" placeholder="+254 712 345 678"></div>
                        <div class="field"><label>Subject</label><input type="text" name="subject" placeholder="Mathematics" required></div>
                    </div>
                    <div class="form-row">
                        <div class="field"><label>Class Assigned</label><input type="text" name="class_assigned" placeholder="Grade 5A"></div>
                        <button type="submit" name="add_teacher" class="primary-btn"><i class="fas fa-plus"></i> Add Teacher</button>
                    </div>
                </form>
            </div>

            <!-- Teachers Table with DELETE + EDIT -->
            <div class="panel glass-panel full-panel">
                <div class="panel-header">
                    <h3><i class="fas fa-chalkboard-teacher"></i> Teacher Records (<?php echo count($teachers); ?> total)</h3>
                </div>
                <div class="table-wrap">
                    <table class="records-table">
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Class</th><th>Status</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($teachers)): ?>
                                <tr><td colspan="8" style="text-align:center; padding:40px; color:rgba(255,255,255,0.5);">
                                    <i class="fas fa-chalkboard-teacher" style="font-size:3rem; margin-bottom:12px; opacity:0.5;"></i>
                                    <?php echo $search ? 'No teachers found matching "' . htmlspecialchars($search) . '"' : 'No teachers added yet.'; ?>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($teachers as $teacher): ?>
                                <tr>
                                    <td><?php echo $teacher['id']; ?></td>
                                    <td><?php echo htmlspecialchars($teacher['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['phone'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['subject']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['class_assigned'] ?? ''); ?></td>
                                    <td><span class="tag paid"><?php echo $teacher['status'] ?? 'Active'; ?></span></td>
                                    <td>
                                        <button onclick="openEditModal(<?php echo $teacher['id']; ?>, '<?php echo addslashes($teacher['full_name']); ?>', '<?php echo addslashes($teacher['email']); ?>', '<?php echo addslashes($teacher['phone'] ?? ''); ?>', '<?php echo addslashes($teacher['subject']); ?>', '<?php echo addslashes($teacher['class_assigned'] ?? ''); ?>')" 
                                                class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                            <button type="submit" name="delete_teacher" class="icon-btn danger" 
                                                    onclick="return confirm('Delete <?php echo addslashes($teacher['full_name']); ?>?')">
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

            <!-- EDIT MODAL -->
            <div id="editModal" class="modal-overlay">
                <div class="modal-content">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                        <h3 style="margin:0; color:#fff;"><i class="fas fa-edit"></i> Edit Teacher</h3>
                        <button onclick="closeModal()" style="background:none; border:none; font-size:1.5rem; color:#fff; cursor:pointer;">×</button>
                    </div>
                    <form method="post">
                        <input type="hidden" id="editId" name="edit_id">
                        <div class="form-row">
                            <div class="field"><label>Name</label><input id="editName" name="full_name" required></div>
                            <div class="field"><label>Email</label><input id="editEmail" name="email" type="email" required></div>
                        </div>
                        <div class="form-row">
                            <div class="field"><label>Phone</label><input id="editPhone" name="phone"></div>
                            <div class="field"><label>Subject</label><input id="editSubject" name="subject" required></div>
                        </div>
                        <div class="form-row">
                            <div class="field"><label>Class</label><input id="editClass" name="class_assigned"></div>
                            <button type="submit" name="update_teacher" class="primary-btn" style="width:100%; margin-top:12px;">
                                <i class="fas fa-save"></i> Update Teacher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <script>
        function openEditModal(id, name, email, phone, subject, classAssigned) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editPhone').value = phone;
            document.getElementById('editSubject').value = subject;
            document.getElementById('editClass').value = classAssigned;
            document.getElementById('editModal').style.display = 'flex';
        }
        function closeModal() { document.getElementById('editModal').style.display = 'none'; }
        window.onclick = function(event) { if (event.target.id == 'editModal') closeModal(); }
    </script>
</body>
</html>
