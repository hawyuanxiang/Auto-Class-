<?php
session_start();
require 'db.php';

// 添加新科目
if (isset($_POST['add_subject'])) {
    $subject_name = trim($_POST['subject_name']);
    $subject_code = trim($_POST['subject_code']);
    $description = trim($_POST['description']);
    $credits = intval($_POST['credits']);
    
    if (!empty($subject_name)) {
        // Check if subject name already exists
        $check_stmt = $conn->prepare("SELECT id FROM subjects WHERE name = ?");
        $check_stmt->bind_param("s", $subject_name);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error_message = "Subject name already exists!";
        } else {
            // Check if subject code already exists (if provided)
            if (!empty($subject_code)) {
                $code_check_stmt = $conn->prepare("SELECT id FROM subjects WHERE subject_code = ?");
                $code_check_stmt->bind_param("s", $subject_code);
                $code_check_stmt->execute();
                $code_check_result = $code_check_stmt->get_result();
                
                if ($code_check_result->num_rows > 0) {
                    $error_message = "Subject code already exists!";
                } else {
                    $code_check_stmt->close();
                }
            }
            
            if (!isset($error_message)) {
                $stmt = $conn->prepare("INSERT INTO subjects (name, subject_code, description, credits) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $subject_name, $subject_code, $description, $credits);
                if ($stmt->execute()) {
                    $success_message = "Subject added successfully!";
                } else {
                    $error_message = "Error adding subject: " . $stmt->error;
                }
                $stmt->close();
            }
        }
        $check_stmt->close();
    } else {
        $error_message = "Subject name is required!";
    }
}

// 删除科目
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM subjects WHERE id = $id");
}

// 获取所有科目
$result = $conn->query("SELECT * FROM subjects ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subjects - Auto Class System</title>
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
        
        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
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
        
        .alert {
            border: none;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .badge {
            font-size: 0.75rem;
            padding: 5px 8px;
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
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
        <a href="subjects.php" class="active">Subjects</a>
        <a href="marks.php">Marks</a>
        <a href="classgroup.php">Class Groups</a>
        <a href="auto_assignment.php">Auto Assignment</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="content">
        <h1 class="page-title">
            <i class="bi bi-journal-bookmark-fill"></i>
            Subject Management
        </h1>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?= $success_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?= $error_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add Subject -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-plus-circle"></i>Add New Subject</h5>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Subject Name *</label>
                        <input type="text" name="subject_name" class="form-control" placeholder="e.g., Mathematics" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="subject_code" class="form-control" placeholder="e.g., MATH101">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Subject description..."></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Credits</label>
                        <input type="number" name="credits" class="form-control" value="3" min="1" max="10">
                    </div>
                    <div class="col-12">
                        <button type="submit" name="add_subject" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add Subject
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- List Subjects -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-card-list"></i>All Subjects</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 20%">Subject Name</th>
                            <th style="width: 15%">Subject Code</th>
                            <th style="width: 25%">Description</th>
                            <th style="width: 10%">Credits</th>
                            <th style="width: 10%">Status</th>
                            <th style="width: 15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1; 
                        $hasSubjects = false;
                        while($row = $result->fetch_assoc()): 
                            $hasSubjects = true;
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['name']) ?></strong>
                                </td>
                                <td>
                                    <?php if (!empty($row['subject_code'])): ?>
                                        <span class="badge bg-primary"><?= htmlspecialchars($row['subject_code']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($row['description'])): ?>
                                        <?= htmlspecialchars(substr($row['description'], 0, 50)) ?>
                                        <?= strlen($row['description']) > 50 ? '...' : '' ?>
                                    <?php else: ?>
                                        <span class="text-muted">No description</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= $row['credits'] ?></span>
                                </td>
                                <td>
                                    <?php if ($row['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this subject?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if (!$hasSubjects): ?>
                            <tr>
                                <td colspan="7" class="empty-message">No subjects added yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
