<?php
session_start();
require 'db.php';

// 计算男女数量
$maleQuery = $conn->query("SELECT COUNT(*) AS count FROM students WHERE gender = 'Male'");
$femaleQuery = $conn->query("SELECT COUNT(*) AS count FROM students WHERE gender = 'Female'");
$maleCount = $maleQuery->fetch_assoc()['count'];
$femaleCount = $femaleQuery->fetch_assoc()['count'];

// 计算种族数量
$raceCounts = [
    'Malay' => 0,
    'Chinese' => 0,
    'Indian' => 0,
    'Others' => 0
];

$raceQuery = $conn->query("SELECT race, COUNT(*) as count FROM students GROUP BY race");
while ($row = $raceQuery->fetch_assoc()) {
    $race = $row['race'];
    if (array_key_exists($race, $raceCounts)) {
        $raceCounts[$race] = $row['count'];
    } else {
        $raceCounts['Others'] += $row['count'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Auto Class System</title>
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
        
        .stat-box {
            border-radius: 12px;
            padding: 25px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            text-align: center;
            font-weight: 500;
            transition: transform 0.3s ease;
        }
        
        .stat-box:hover {
            transform: translateY(-2px);
        }
        
        .stat-title {
            font-size: 1.1rem;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .race-stat {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .gender-stat {
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="students.php">Students</a>
        <a href="subjects.php">Subjects</a>
        <a href="marks.php">Marks</a>
        <a href="classgroup.php">Class Groups</a>
        <a href="auto_assignment.php">Auto Assignment</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="content">
        <h1 class="page-title">
            <i class="bi bi-bar-chart-fill"></i>
            Dashboard
        </h1>

        <!-- Gender Distribution -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-gender-ambiguous"></i>Gender Distribution</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="stat-box gender-stat">
                            <div class="stat-title">Male Students</div>
                            <div class="stat-number"><?= $maleCount ?></div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="stat-box gender-stat">
                            <div class="stat-title">Female Students</div>
                            <div class="stat-number"><?= $femaleCount ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Race Distribution -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-people-fill"></i>Race Distribution</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="stat-box race-stat">
                            <div class="stat-title">Malay</div>
                            <div class="stat-number"><?= $raceCounts['Malay'] ?></div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-box race-stat">
                            <div class="stat-title">Chinese</div>
                            <div class="stat-number"><?= $raceCounts['Chinese'] ?></div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-box race-stat">
                            <div class="stat-title">Indian</div>
                            <div class="stat-number"><?= $raceCounts['Indian'] ?></div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-box race-stat">
                            <div class="stat-title">Others</div>
                            <div class="stat-number"><?= $raceCounts['Others'] ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-lightning-fill"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="auto_assignment.php" class="btn btn-warning btn-lg w-100" style="height: 80px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <div>
                                <i class="bi bi-robot" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                                <strong>Auto Assignment</strong><br>
                                <small>Automatically assign students to classes</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="generate_pdf.php" class="btn btn-primary btn-lg w-100" style="height: 80px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <div>
                                <i class="bi bi-file-earmark-text" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                                <strong>Class Assignment Report</strong><br>
                                <small>View detailed student assignments and statistics</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="marks.php" class="btn btn-success btn-lg w-100" style="height: 80px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <div>
                                <i class="bi bi-pencil-square" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                                <strong>Manage Marks</strong><br>
                                <small>Add and edit student marks</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
