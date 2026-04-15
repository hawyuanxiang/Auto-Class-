<?php
include 'db.php';

// Handle manual add
if (isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $race = $_POST['race'];

    $stmt = $conn->prepare("INSERT INTO students (name, gender, race) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $gender, $race);
    $stmt->execute();
    $stmt->close();
}

// Handle delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id = $id");
    header("Location: students.php");
    exit();
}

$students = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students - Auto Class System</title>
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
        
        .btn-success {
            background-color: #059669;
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .btn-success:hover {
            background-color: #047857;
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
<div class="main-container">
    <div class="sidebar">
        <h4>Auto Class System</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="students.php" class="active">Students</a>
        <a href="subjects.php">Subjects</a>
        <a href="marks.php">Marks</a>
        <a href="classgroup.php">Class Groups</a>
        <a href="auto_assignment.php">Auto Assignment</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="content">
        <h1 class="page-title">
            <i class="bi bi-people-fill"></i>
            Student Management
        </h1>

        <!-- Add Student -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-person-plus"></i>Add New Student</h5>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control" placeholder="Student Name" required>
                    </div>
                    <div class="col-md-4">
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="race" class="form-select" required>
                            <option value="">Select Race</option>
                            <option value="Malay">Malay</option>
                            <option value="Chinese">Chinese</option>
                            <option value="Indian">Indian</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Import Students -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-upload"></i>Import Students</h5>
            </div>
            <div class="card-body">
                <form action="import_students.php" method="post" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-8">
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-success w-100">Import Students</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- List Students -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-card-list"></i>All Students</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th>Name</th>
                            <th style="width: 15%">Gender</th>
                            <th style="width: 15%">Race</th>
                            <th style="width: 20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1; 
                        $hasStudents = false;
                        while($row = $students->fetch_assoc()): 
                            $hasStudents = true;
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['gender']) ?></td>
                                <td><?= htmlspecialchars($row['race']) ?></td>
                                <td>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if (!$hasStudents): ?>
                            <tr>
                                <td colspan="5" class="empty-message">No students added yet.</td>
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
