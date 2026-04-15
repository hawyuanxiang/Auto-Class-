<?php
include 'auth.php';
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: marks.php");
    exit();
}

$student_id = intval($_GET['id']);

// Get student name
$stmt = $conn->prepare("SELECT name FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Student not found.");
}
$student = $result->fetch_assoc();
$stmt->close();

// Get student marks
$marks_result = $conn->prepare("
    SELECT subjects.name AS subject_name, marks.mark
    FROM marks
    JOIN subjects ON marks.subject_id = subjects.id
    WHERE marks.student_id = ?
");
$marks_result->bind_param("i", $student_id);
$marks_result->execute();
$marks = $marks_result->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Marks - <?= htmlspecialchars($student['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* --- Provided CSS --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6fa; min-height: 100vh; }
        .main-container { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background-color: #0c1e35; color: white; padding: 30px 20px; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar h4 { font-size: 1.5rem; font-weight: 600; margin-bottom: 40px; text-align: center; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; transition: all 0.3s ease; font-weight: 500; }
        .sidebar a:hover { background-color: #1e3a8a; transform: translateX(5px); }
        .sidebar a.active { background-color: #1e3a8a; font-weight: 600; }
        .content { flex: 1; margin-left: 280px; padding: 40px; background-color: #f4f6fa; }
        .page-title { font-size: 2rem; font-weight: 600; color: #1a202c; margin-bottom: 30px; display: flex; align-items: center; }
        .page-title i { margin-right: 12px; color: #2563eb; }
        .card { background: white; border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); margin-bottom: 25px; overflow: hidden; }
        .card-header { background: white; border-bottom: 1px solid #e2e8f0; padding: 20px 25px; }
        .card-header h5 { font-size: 1.1rem; font-weight: 600; color: #2d3748; margin: 0; display: flex; align-items: center; }
        .card-header i { margin-right: 10px; color: #2563eb; }
        .card-body { padding: 25px; }
        .form-control, .form-select { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 15px; font-size: 0.95rem; transition: border-color 0.3s ease; }
        .form-control:focus, .form-select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .btn-primary { background-color: #2563eb; border: none; border-radius: 8px; padding: 12px 24px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }
        .table { margin: 0; }
        .table thead th { background-color: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #4a5568; font-weight: 600; padding: 15px; font-size: 0.9rem; }
        .table tbody td { padding: 15px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        .table tbody tr:hover { background-color: #f8fafc; }
        .btn-danger { background-color: #dc2626; border: none; border-radius: 6px; padding: 8px 16px; font-size: 0.85rem; font-weight: 500; }
        .btn-danger:hover { background-color: #b91c1c; }
        .empty-message { text-align: center; color: #718096; font-style: italic; padding: 40px 20px; }
        @media (max-width: 768px) { .sidebar { width: 100%; position: relative; height: auto; } .content { margin-left: 0; padding: 20px; } .main-container { flex-direction: column; } }
    </style>
</head>
<body>
<div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Auto Class System</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="students.php">Students</a>
        <a href="subjects.php">Subjects</a>
        <a href="marks.php" class="active">Marks</a>
        <a href="classgroup.php">Class Groups</a>
        <a href="auto_assignment.php">Auto Assignment</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h1 class="page-title"><i class="bi bi-eye"></i> Marks for <?= htmlspecialchars($student['name']) ?></h1>

        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-list-ul"></i> Marks List</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Mark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($marks->num_rows > 0): ?>
                            <?php while ($row = $marks->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                    <td><?= htmlspecialchars($row['mark']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="empty-message">No marks available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="marks.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Back to Marks</a>
    </div>
</div>
</body>
</html>
