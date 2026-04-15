<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

// Handle auto assignment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['auto_assign'])) {
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Get all students with their average marks
        $students_query = "
            SELECT 
                s.id,
                s.name,
                s.gender,
                s.race,
                COALESCE(AVG(m.mark), 0) as average_mark,
                COUNT(m.id) as total_subjects
            FROM students s
            LEFT JOIN marks m ON s.id = m.student_id
            GROUP BY s.id, s.name, s.gender, s.race
            ORDER BY average_mark DESC
        ";
        
        $students_result = $conn->query($students_query);
        $students = [];
        while ($row = $students_result->fetch_assoc()) {
            $students[] = $row;
        }
        
        // Get all active class groups ordered by priority
        $class_groups_query = "
            SELECT 
                id, 
                name, 
                description, 
                priority, 
                min_score, 
                max_score, 
                capacity,
                (SELECT COUNT(*) FROM student_class_groups scg WHERE scg.class_group_id = cg.id AND scg.is_active = TRUE) as current_students
            FROM class_groups cg
            WHERE is_active = TRUE
            ORDER BY priority ASC, min_score DESC
        ";
        
        $class_groups_result = $conn->query($class_groups_query);
        $class_groups = [];
        while ($row = $class_groups_result->fetch_assoc()) {
            $class_groups[] = $row;
        }
        
        // Clear existing assignments (set to inactive)
        $conn->query("UPDATE student_class_groups SET is_active = FALSE");
        
        $assigned_count = 0;
        $unassigned_students = [];
        
        // Assign students to class groups
        foreach ($students as $student) {
            $assigned = false;
            
            // Find suitable class group based on average mark
            foreach ($class_groups as $class_group) {
                if ($student['average_mark'] >= $class_group['min_score'] && 
                    $student['average_mark'] <= $class_group['max_score'] &&
                    $class_group['current_students'] < $class_group['capacity']) {
                    
                    // Check if student is already assigned to this group
                    $existing_query = "SELECT id FROM student_class_groups WHERE student_id = ? AND class_group_id = ?";
                    $stmt = $conn->prepare($existing_query);
                    $stmt->bind_param("ii", $student['id'], $class_group['id']);
                    $stmt->execute();
                    $existing_result = $stmt->get_result();
                    
                    if ($existing_result->num_rows > 0) {
                        // Update existing assignment to active
                        $update_query = "UPDATE student_class_groups SET is_active = TRUE WHERE student_id = ? AND class_group_id = ?";
                        $stmt = $conn->prepare($update_query);
                        $stmt->bind_param("ii", $student['id'], $class_group['id']);
                        $stmt->execute();
                    } else {
                        // Create new assignment
                        $insert_query = "INSERT INTO student_class_groups (student_id, class_group_id, enrolled_date, is_active) VALUES (?, ?, CURDATE(), TRUE)";
                        $stmt = $conn->prepare($insert_query);
                        $stmt->bind_param("ii", $student['id'], $class_group['id']);
                        $stmt->execute();
                    }
                    
                    $stmt->close();
                    $class_group['current_students']++;
                    $assigned = true;
                    $assigned_count++;
                    break;
                }
            }
            
            if (!$assigned) {
                $unassigned_students[] = $student;
            }
        }
        
        // Commit transaction
        $conn->commit();
        
        $message = "Auto assignment completed successfully! Assigned $assigned_count students.";
        if (count($unassigned_students) > 0) {
            $message .= " " . count($unassigned_students) . " students could not be assigned due to capacity constraints.";
        }
        $message_type = 'success';
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $message = "Error during auto assignment: " . $e->getMessage();
        $message_type = 'danger';
    }
}

// Get assignment statistics
$stats_query = "
    SELECT 
        cg.name as class_name,
        cg.min_score,
        cg.max_score,
        cg.capacity,
        COUNT(scg.student_id) as assigned_students,
        AVG(m.mark) as average_mark
    FROM class_groups cg
    LEFT JOIN student_class_groups scg ON cg.id = scg.class_group_id AND scg.is_active = TRUE
    LEFT JOIN students s ON scg.student_id = s.id
    LEFT JOIN marks m ON s.id = m.student_id
    WHERE cg.is_active = TRUE
    GROUP BY cg.id, cg.name, cg.min_score, cg.max_score, cg.capacity
    ORDER BY cg.priority ASC, cg.name ASC
";

$stats_result = $conn->query($stats_query);
$assignment_stats = [];
while ($row = $stats_result->fetch_assoc()) {
    $assignment_stats[] = $row;
}

// Get unassigned students
$unassigned_query = "
    SELECT 
        s.id,
        s.name,
        s.gender,
        s.race,
        COALESCE(AVG(m.mark), 0) as average_mark,
        COUNT(m.id) as total_subjects
    FROM students s
    LEFT JOIN marks m ON s.id = m.student_id
    LEFT JOIN student_class_groups scg ON s.id = scg.student_id AND scg.is_active = TRUE
    WHERE scg.id IS NULL
    GROUP BY s.id, s.name, s.gender, s.race
    ORDER BY average_mark DESC
";

$unassigned_result = $conn->query($unassigned_query);
$unassigned_students = [];
while ($row = $unassigned_result->fetch_assoc()) {
    $unassigned_students[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Auto Class Assignment - Auto Class System</title>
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
        
        .btn-success {
            background-color: #059669;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            background-color: #047857;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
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
        
        .progress {
            height: 8px;
            border-radius: 4px;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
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
<div class="main-container">
    <div class="sidebar">
        <h4>Auto Class System</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="students.php">Students</a>
        <a href="subjects.php">Subjects</a>
        <a href="marks.php">Marks</a>
        <a href="classgroup.php">Class Groups</a>
        <a href="auto_assignment.php" class="active">Auto Assignment</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="content">
        <h1 class="page-title">
            <i class="bi bi-robot"></i>
            Auto Class Assignment
        </h1>

        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Auto Assignment Control -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-gear"></i>Auto Assignment Control</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <p class="text-muted mb-3">
                            This system will automatically assign students to class groups based on their average marks and the score ranges defined for each class group. 
                            Students will be assigned to the highest priority class group that matches their score range and has available capacity.
                        </p>
                        <ul class="text-muted">
                            <li>Students are ranked by their average marks (highest first)</li>
                            <li>Class groups are prioritized by their priority level (1 = highest)</li>
                            <li>Students are assigned to the first available class group within their score range</li>
                            <li>Existing assignments will be updated if necessary</li>
                        </ul>
                    </div>
                    <div class="col-md-4 text-end">
                        <form method="post" style="display: inline;">
                            <button type="submit" name="auto_assign" class="btn btn-success btn-lg" onclick="return confirm('This will reassign all students to class groups. Are you sure?');">
                                <i class="bi bi-play-circle"></i> Run Auto Assignment
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assignment Statistics -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-bar-chart"></i>Assignment Statistics</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Class Group</th>
                            <th>Score Range</th>
                            <th>Capacity</th>
                            <th>Assigned</th>
                            <th>Utilization</th>
                            <th>Avg Mark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_assigned = 0;
                        $total_capacity = 0;
                        foreach($assignment_stats as $stat): 
                            $total_assigned += $stat['assigned_students'];
                            $total_capacity += $stat['capacity'];
                            $utilization = $stat['capacity'] > 0 ? ($stat['assigned_students'] / $stat['capacity']) * 100 : 0;
                        ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($stat['class_name']) ?></strong></td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?= number_format($stat['min_score'], 1) ?> - <?= number_format($stat['max_score'], 1) ?>
                                    </span>
                                </td>
                                <td><?= $stat['capacity'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $stat['assigned_students'] > 0 ? 'success' : 'secondary' ?>">
                                        <?= $stat['assigned_students'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-<?= $utilization > 80 ? 'danger' : ($utilization > 60 ? 'warning' : 'success') ?>" 
                                             style="width: <?= $utilization ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= number_format($utilization, 1) ?>%</small>
                                </td>
                                <td>
                                    <?= $stat['average_mark'] ? number_format($stat['average_mark'], 1) : 'N/A' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($assignment_stats)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No class groups found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Unassigned Students -->
        <?php if (!empty($unassigned_students)): ?>
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-exclamation-triangle"></i>Unassigned Students (<?= count($unassigned_students) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Gender</th>
                            <th>Race</th>
                            <th>Average Mark</th>
                            <th>Subjects</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($unassigned_students as $student): ?>
                            <tr>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['gender']) ?></td>
                                <td><?= htmlspecialchars($student['race']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $student['average_mark'] >= 80 ? 'success' : ($student['average_mark'] >= 60 ? 'warning' : 'danger') ?>">
                                        <?= number_format($student['average_mark'], 1) ?>
                                    </span>
                                </td>
                                <td><?= $student['total_subjects'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Summary Statistics -->
        <div class="row">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?= $total_assigned ?></div>
                    <div class="stats-label">Total Assigned Students</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?= $total_capacity ?></div>
                    <div class="stats-label">Total Capacity</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?= $total_capacity > 0 ? number_format(($total_assigned / $total_capacity) * 100, 1) : 0 ?>%</div>
                    <div class="stats-label">Overall Utilization</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 