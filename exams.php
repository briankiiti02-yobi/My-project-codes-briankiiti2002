<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'config.php';
$userName = $_SESSION['user_name'] ?? 'Admin User';
$currentPage = basename($_SERVER['PHP_SELF']);

// Create exams table
$pdo->exec("CREATE TABLE IF NOT EXISTS exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pupil_id INT, pupil_name VARCHAR(100), subject VARCHAR(50), term VARCHAR(20),
    score INT, grade VARCHAR(5), exam_date DATE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$message = '';

// Search functionality
$search = $_GET['search'] ?? '';
$where = $search ? "WHERE pupil_name LIKE ? OR subject LIKE ? OR term LIKE ?" : '';

// Handle add exam
if ($_POST && isset($_POST['add_exam'])) {
    $pupilStmt = $pdo->prepare("SELECT name FROM pupils WHERE id = ?");
    $pupilStmt->execute([$_POST['pupil_id']]);
    $pupilName = $pupilStmt->fetchColumn();
    
    $stmt = $pdo->prepare("INSERT INTO exams (pupil_id, pupil_name, subject, term, score, grade, exam_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$_POST['pupil_id'], $pupilName, $_POST['subject'], $_POST['term'], $_POST['score'], $_POST['grade'], $_POST['exam_date']])) {
        $message = "Exam result added successfully!";
    }
}

// Fetch exams with search
$stmt = $pdo->prepare("SELECT * FROM exams $where ORDER BY created_at DESC LIMIT 50");
if ($search) {
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt->execute();
}
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pupils = $pdo->query("SELECT id, name, class FROM pupils ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- SAME HEAD + MODAL STYLES as teachers.php -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busara Primary School - Exams</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>.modal-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; }
    .modal-content { background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 24px; border: 1px solid rgba(255,255,255,0.3); max-width: 500px; width: 90%; }</style>
</head>
<body class="dash-bg">
    <!-- SAME header/sidebar -->

    <section class="dash-content">
        <?php if ($message): ?><div style="background:rgba(76,175,80,0.2); padding:12px 16px; border-radius:12px; border-left:4px solid #4caf50; margin-bottom:20px; color:#b9f6ca;"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

        <!-- SEARCH FILTER -->
        <div class="panel glass-panel" style="margin-bottom:16px;">
            <div class="panel-header"><h3><i class="fas fa-search"></i> Search Exam Results</h3></div>
            <form method="get" style="display:flex; gap:12px;">
                <div class="search-line" style="flex:1;">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search pupil, subject, term..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <button type="submit" class="small-btn"><i class="fas fa-search"></i> Filter</button>
                <a href="exams.php" class="small-btn" style="line-height:28px;">Clear</a>
            </form>
        </div>

        <!-- Add Exam Form with PUPIL DROPDOWN -->
        <div class="panel glass-panel" style="margin-bottom:24px;">
            <div class="panel-header"><h3><i class="fas fa-plus-square"></i> Add Exam Result</h3></div>
            <form class="pupil-form" method="post">
                <div class="form-row">
                    <div class="field">
                        <label>Select Pupil</label>
                        <select name="pupil_id" required>
                            <option value="">Choose pupil...</option>
                            <?php foreach ($pupils as $pupil): ?>
                                <option value="<?php echo $pupil['id']; ?>"><?php echo htmlspecialchars($pupil['name']) . ' (' . $pupil['class'] . ')'; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field"><label>Subject</label><input type="text" name="subject" placeholder="Mathematics" required></div>
                </div>
                <div class="form-row">
                    <div class="field">
                        <label>Term</label>
                        <select name="term" required><option>Term 1</option><option>Term 2</option><option>Term 3</option></select>
                    </div>
                    <div class="field"><label>Score (0-100)</label><input type="number" name="score" min="0" max="100" required></div>
                    <div class="field"><label>Grade</label><input type="text" name="grade" placeholder="A-" required></div>
                </div>
                <div class="form-row">
                    <div class="field"><label>Exam Date</label><input type="date" name="exam_date" required></div>
                    <button type="submit" name="add_exam" class="primary-btn"><i class="fas fa-plus"></i> Add Result</button>
                </div>
            </form>
        </div>

        <!-- Exams Table -->
        <div class="panel glass-panel full-panel">
            <div class="panel-header"><h3><i class="fas fa-book-open"></i> Exam Results (<?php echo count($exams); ?> records)</h3></div>
            <div class="table-wrap">
                <table class="records-table">
                    <thead><tr><th>ID</th><th>Pupil</th><th>Subject</th><th>Term</th><th>Score</th><th>Grade</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php if (empty($exams)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:40px; color:rgba(255,255,255,0.5);">
                                <?php echo $search ? 'No results found matching "' . htmlspecialchars($search) . '"' : 'No exam results yet.'; ?>
                            </td></tr>
                        <?php else: foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo $exam['id']; ?></td>
                                <td><?php echo htmlspecialchars($exam['pupil_name']); ?></td>
                                <td><?php echo htmlspecialchars($exam['subject']); ?></td>
                                <td><?php echo htmlspecialchars($exam['term']); ?></td>
                                <td><?php echo $exam['score']; ?>/100</td>
                                <td><span class="tag"><?php echo $exam['grade']; ?></span></td>
                                <td><?php echo date('M j', strtotime($exam['exam_date'])); ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- SAME EDIT MODAL + SCRIPT as teachers.php -->
    <script>
        function openEditModal(id, name, email, phone, subject, classAssigned) {
            // Exam modal would be different - this is placeholder
        }
        function closeModal() { document.getElementById('editModal')?.style.display = 'none'; }
    </script>
</body>
</html>
