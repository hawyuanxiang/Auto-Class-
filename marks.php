<?php
include 'auth.php';
include 'db.php';

// Handle Add Mark
if (isset($_POST['add_mark'])) {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $mark = $_POST['mark'];

    if (!empty($student_id) && !empty($subject_id) && is_numeric($mark)) {
        $stmt = $conn->prepares("INSERT INTO marks (student_id, subject_id, mark) VALUES (?, ?, ?,)");
        $stmt->bind_param("iid", $student_id, $subject_id, $mark,);
        $stmt->execute();
        $stmt->close();
        header("Location: marks.php");
        exit();
    }
}

// Fetch students & subjects for form dropdowns
$students_result = $conn->query("SELECT id, name FROM students ORDER BY name ASC");
$subjects_result = $conn->query("SELECT id, name FROM subjects ORDER BY name ASC");
$students = $students_result->fetch_all(MYSQLI_ASSOC);
$subjects = $subjects_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Marks - Auto Class System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6fa;
            min-height: 100vh;
        }
        
        .main-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 280px;
            background-color: #0c1e35;
            color: white;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar h4 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .sidebar a:hover {
            background-color: #1e3a8a;
            transform: translateX(5px);
        }
        
        .sidebar a.active {
            background-color: #1e3a8a;
            font-weight: 600;
        }
        
        .content {
            flex: 1;
            margin-left: 280px;
            padding: 40px;
            background-color: #f4f6fa;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }
        
        .page-title i {
            margin-right: 12px;
            color: #2563eb;
        }
        
        .card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 25px;
        }
        
        .card-header h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .card-header i {
            margin-right: 10px;
            color: #2563eb;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .form-control, .form-select {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .btn-primary {
            background-color: #2563eb;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        .table {
            margin: 0;
        }
        
        .table thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            color: #4a5568;
            font-weight: 600;
            padding: 15px;
            font-size: 0.9rem;
        }
        
        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background-color: #f8fafc;
        }
        
        .btn-danger {
            background-color: #dc2626;
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .btn-danger:hover {
            background-color: #b91c1c;
        }
        
        .empty-message {
            text-align: center;
            color: #718096;
            font-style: italic;
            padding: 40px 20px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .content {
                margin-left: 0;
                padding: 20px;
            }
            
            .main-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="main-container d-flex">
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
        <h1 class="page-title"><i class="bi bi-award-fill"></i> Marks Management</h1>

        <!-- Add Mark Form -->
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle"></i> Add New Mark</div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-4">
                        <select name="student_id" class="form-select" required>
                            <option value="">Select Student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="subject_id" class="form-select" required>
                            <option value="">Select Subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= $subject['id'] ?>"><?= htmlspecialchars($subject['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="mark" class="form-control" placeholder="Mark (0-100)" min="0" max="100" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="add_mark" class="btn btn-primary">Add Mark</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Student Averages Table -->
        <div class="card">
            <div class="card-header"><i class="bi bi-card-list"></i> Student Average Marks</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 10%">#</th>
                            <th>Student Name</th>
                            <th style="width: 15%">Average Mark</th>
                            <th style="width: 25%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $avg_result = $conn->query("
                            SELECT s.id, s.name, ROUND(AVG(m.mark), 2) AS avg_mark
                            FROM students s
                            LEFT JOIN marks m ON s.id = m.student_id
                            GROUP BY s.id, s.name
                            ORDER BY s.name ASC
                        ");
                        $i = 1;
                        if ($avg_result->num_rows > 0):
                            while ($row = $avg_result->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= $row['avg_mark'] !== null ? $row['avg_mark'] : 'N/A' ?></td>
                                <td>
                                    <a href="view_marks.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> View Marks
                                    </a>
                                    <a href="edit_marks.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit Marks
                                    </a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="4" class="empty-message">No students found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
</body>
</html>
