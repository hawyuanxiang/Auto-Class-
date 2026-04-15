<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Handle Add / Update Class Group
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $priority = $_POST['priority'];
    $min_score = $_POST['min_score'];
    $max_score = $_POST['max_score'];
    $capacity = $_POST['capacity'];

    if (!empty($_POST['id'])) {
        // Update existing
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE class_groups SET name=?, description=?, priority=?, min_score=?, max_score=?, capacity=? WHERE id=?");
        $stmt->bind_param("ssiddii", $name, $desc, $priority, $min_score, $max_score, $capacity, $id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Add new
        $stmt = $conn->prepare("INSERT INTO class_groups (name, description, priority, min_score, max_score, capacity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiddi", $name, $desc, $priority, $min_score, $max_score, $capacity);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: classgroup.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM class_groups WHERE id = $id");
    header("Location: classgroup.php");
    exit();
}

// Handle Edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM class_groups WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $editData = $result->fetch_assoc();
    }
}

// Fetch all class groups
$class_groups = $conn->query("SELECT * FROM class_groups ORDER BY priority ASC, name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Class Groups - Auto Class System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* same styles as before */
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
        .table thead th { background-color: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #4a5568; font-weight: 600; padding: 15px; font-size: 0.9rem; }
        .table tbody td { padding: 15px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        .table tbody tr:hover { background-color: #f8fafc; }
        .btn-danger { background-color: #dc2626; border: none; border-radius: 6px; padding: 8px 16px; font-size: 0.85rem; font-weight: 500; }
        .btn-danger:hover { background-color: #b91c1c; }
        .btn-warning { background-color: #f59e0b; border: none; border-radius: 6px; padding: 8px 16px; font-size: 0.85rem; font-weight: 500; }
        .btn-warning:hover { background-color: #d97706; }
        .empty-message { text-align: center; color: #718096; font-style: italic; padding: 40px 20px; }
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
        <a href="classgroup.php" class="active">Class Groups</a>
        <a href="auto_assignment.php">Auto Assignment</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="content">
        <h1 class="page-title">
            <i class="bi bi-collection"></i>
            <?= $editData ? "Edit Class Group" : "Class Groups Management" ?>
        </h1>

        <!-- Add/Edit Class Group -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi <?= $editData ? 'bi-pencil-square' : 'bi-plus-circle' ?>"></i>
                    <?= $editData ? "Edit Class Group" : "Add New Class Group" ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="Class Group Name" value="<?= $editData['name'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-3">
                        <textarea name="description" class="form-control" placeholder="Description" rows="1" required><?= $editData['description'] ?? '' ?></textarea>
                    </div>
                    <div class="col-md-2">
                        <select name="priority" class="form-select" required>
                            <option value="">Select Priority</option>
                            <?php
                            for ($p = 1; $p <= 5; $p++) {
                                $labels = ["1 - Highest", "2 - High", "3 - Medium", "4 - Low", "5 - Lowest"];
                                $selected = isset($editData['priority']) && $editData['priority'] == $p ? 'selected' : '';
                                echo "<option value='$p' $selected>{$labels[$p-1]}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="min_score" class="form-control" placeholder="Min Score" min="0" max="100" step="0.01" value="<?= $editData['min_score'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="max_score" class="form-control" placeholder="Max Score" min="0" max="100" step="0.01" value="<?= $editData['max_score'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="capacity" class="form-control" placeholder="Capacity" min="1" value="<?= $editData['capacity'] ?? '' ?>" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><?= $editData ? "Update" : "Add" ?> Class Group</button>
                        <?php if ($editData): ?>
                            <a href="classgroup.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- List Class Groups -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-card-list"></i>All Class Groups</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Priority</th>
                            <th>Score Range</th>
                            <th>Capacity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1; 
                        $hasGroups = false;
                        while($row = $class_groups->fetch_assoc()):
                            $hasGroups = true;
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td>
                                    <?php 
                                    $priority_labels = [1=>'1 - Highest', 2=>'2 - High', 3=>'3 - Medium', 4=>'4 - Low', 5=>'5 - Lowest'];
                                    $badge_colors = [1=>'bg-danger', 2=>'bg-warning', 3=>'bg-info', 4=>'bg-success', 5=>'bg-secondary'];
                                    ?>
                                    <span class="badge <?= $badge_colors[$row['priority']] ?? 'bg-light text-dark' ?>">
                                        <?= $priority_labels[$row['priority']] ?? 'N/A' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?= number_format($row['min_score'], 1) ?> - <?= number_format($row['max_score'], 1) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-dark"><?= $row['capacity'] ?></span>
                                </td>
                                <td>
                                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this class group?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if (!$hasGroups): ?>
                            <tr>
                                <td colspan="7" class="empty-message">No class groups added yet.</td>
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
