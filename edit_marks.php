<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// If AJAX request to fetch mark for selected subject
if (isset($_GET['fetch_mark']) && isset($_GET['student_id']) && isset($_GET['subject_id'])) {
    $student_id = intval($_GET['student_id']);
    $subject_id = intval($_GET['subject_id']);
    $stmt = $conn->prepare("SELECT mark FROM marks WHERE student_id = ? AND subject_id = ?");
    $stmt->bind_param("ii", $student_id, $subject_id);
    $stmt->execute();
    $stmt->bind_result($mark_value);
    if ($stmt->fetch()) {
        echo $mark_value;
    }
    $stmt->close();
    exit();
}

// Get mark details
if (!isset($_GET['id'])) {
    die("No mark ID provided.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM marks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$mark_data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$mark_data) {
    die("Mark record not found.");
}

// Get student name
$stmt = $conn->prepare("SELECT name FROM students WHERE id = ?");
$stmt->bind_param("i", $mark_data['student_id']);
$stmt->execute();
$stmt->bind_result($student_name);
$stmt->fetch();
$stmt->close();

// Get subjects
$subjects_result = $conn->query("SELECT * FROM subjects ORDER BY name ASC");

// Update mark
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_id = intval($_POST['subject_id']);
    $new_mark = intval($_POST['mark']);
    $stmt = $conn->prepare("UPDATE marks SET subject_id = ?, mark = ? WHERE id = ?");
    $stmt->bind_param("iii", $subject_id, $new_mark, $id);
    if ($stmt->execute()) {
        header("Location: marks.php?success=1");
        exit();
    } else {
        $error = "Failed to update mark.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Mark</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your provided styling pasted directly */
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
        .form-control, .form-select { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 15px; font-size: 0.95rem; transition: border-color 0.3s ease; width: 100%; }
        .form-control:focus, .form-select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .btn-primary { background-color: #2563eb; border: none; border-radius: 8px; padding: 12px 24px; font-weight: 600; transition: all 0.3s ease; color: white; }
        .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }
        .btn-danger { background-color: #dc2626; border: none; border-radius: 6px; padding: 8px 16px; font-size: 0.85rem; font-weight: 500; color: white; }
        .btn-danger:hover { background-color: #b91c1c; }
    </style>
    <script>
        function updateMark(studentId) {
            const subjectId = document.getElementById('subject_id').value;
            fetch(`edit_marks.php?id=<?php echo $id; ?>&fetch_mark=1&student_id=${studentId}&subject_id=${subjectId}`)
                .then(res => res.text())
                .then(data => {
                    document.getElementById('mark').value = data || '';
                });
        }
    </script>
</head>
<body>
<div class="main-container">
    <div class="sidebar">
        <h4>Auto Class System</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="students.php">Students</a>
        <a href="subjects.php">Subjects</a>
        <a href="marks.php" class="active">Marks</a>
        <a href="classgroup.php">Class Groups</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <div class="page-title"><i class="fa-solid fa-pen-to-square"></i> Edit Mark</div>

        <div class="card">
            <div class="card-header">
                <h5>Edit Mark for: <?php echo htmlspecialchars($student_name); ?></h5>
            </div>
            <div class="card-body">
                <?php if (!empty($error)) { echo "<div style='color:red;'>$error</div>"; } ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="subject_id" class="form-label">Subject</label>
                        <select name="subject_id" id="subject_id" class="form-select" onchange="updateMark(<?php echo $mark_data['student_id']; ?>)" required>
                            <?php while ($subject = $subjects_result->fetch_assoc()) { ?>
                                <option value="<?php echo $subject['id']; ?>" <?php echo ($subject['id'] == $mark_data['subject_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subject['name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="mark" class="form-label">Mark</label>
                        <input type="number" class="form-control" id="mark" name="mark" value="<?php echo htmlspecialchars($mark_data['mark']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Mark</button>
                    <a href="marks.php" class="btn btn-danger" style="margin-left:10px;">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
