<?php
session_start();
require 'db.php';

// Get all students with their marks and class group assignments
$query = "
    SELECT 
        s.id,
        s.name,
        s.gender,
        s.race,
        s.email,
        cg.name as class_name,
        scg.enrolled_date,
        cg.description as class_description
    FROM students s
    LEFT JOIN student_class_groups scg ON s.id = scg.student_id
    LEFT JOIN class_groups cg ON scg.class_group_id = cg.id
    WHERE scg.is_active = 1
    ORDER BY s.name ASC
";

$students_result = $conn->query($query);

// Get all subjects
$subjects_query = "SELECT * FROM subjects WHERE is_active = 1 ORDER BY name ASC";
$subjects_result = $conn->query($subjects_query);

// Get all class groups
$class_groups_query = "SELECT * FROM class_groups WHERE is_active = 1 ORDER BY name ASC";
$class_groups_result = $conn->query($class_groups_query);

// Get score line settings
$score_lines_query = "
    SELECT 
        sls.subject_id,
        sls.class_group_id,
        sls.score_line,
        s.name as subject_name,
        cg.name as class_group_name
    FROM score_line_settings sls
    JOIN subjects s ON sls.subject_id = s.id
    JOIN class_groups cg ON sls.class_group_id = cg.id
";
$score_lines_result = $conn->query($score_lines_query);

// Organize score lines by subject and class group
$score_lines = [];
while ($score_line = $score_lines_result->fetch_assoc()) {
    $score_lines[$score_line['subject_name']][$score_line['class_group_name']] = $score_line['score_line'];
}

// Get marks for all students
$marks_query = "
    SELECT 
        m.student_id,
        m.subject_id,
        m.mark,
        m.semester,
        m.academic_year,
        sub.name as subject_name
    FROM marks m
    JOIN subjects sub ON m.subject_id = sub.id
    WHERE m.academic_year = '2024-2025'
";
$marks_result = $conn->query($marks_query);

// Organize marks by student and subject
$student_marks = [];
while ($mark = $marks_result->fetch_assoc()) {
    $student_marks[$mark['student_id']][$mark['subject_name']] = $mark['mark'];
}

// Count students by class group
$class_group_counts = [];
$total_students = 0;
while ($student = $students_result->fetch_assoc()) {
    $class_name = $student['class_name'] ?? 'Unassigned';
    if (!isset($class_group_counts[$class_name])) {
        $class_group_counts[$class_name] = 0;
    }
    $class_group_counts[$class_name]++;
    $total_students++;
}

// Reset result pointer
$students_result->data_seek(0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Assignment Report - Auto Class System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6fa;
            margin: 0;
            padding: 20px;
        }
        
        .report-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .report-header {
            background: linear-gradient(135deg, #0c1e35 0%, #1e3a8a 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .report-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .report-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        .report-content {
            padding: 30px;
        }
        
        .section {
            margin-bottom: 40px;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #2563eb;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #4a5568;
            font-weight: 500;
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        
        .table {
            margin: 0;
            font-size: 0.9rem;
        }
        
        .table thead th {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            padding: 12px 8px;
            text-align: center;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .table tbody td {
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background-color: #f8fafc;
        }
        
        .score-cell {
            text-align: center;
            font-weight: 500;
        }
        
        .score-high {
            color: #059669;
            font-weight: 600;
        }
        
        .score-medium {
            color: #d97706;
            font-weight: 600;
        }
        
        .score-low {
            color: #dc2626;
            font-weight: 600;
        }
        
        .score-zero {
            color: #9ca3af;
        }
        
        .class-group-badge {
            background-color: #2563eb;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .gender-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .gender-male {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .gender-female {
            background-color: #fce7f3;
            color: #be185d;
        }
        
        .race-badge {
            background-color: #f3f4f6;
            color: #374151;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.75rem;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .print-button:hover {
            background: #1d4ed8;
        }
        
        @media print {
            .print-button {
                display: none;
            }
            
            body {
                background: white;
                padding: 0;
            }
            
            .report-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">
        <i class="bi bi-printer"></i> Print/Save as PDF
    </button>

    <div class="report-container">
        <div class="report-header">
            <h1><i class="bi bi-file-earmark-text"></i> Class Assignment Report</h1>
            <p>Auto Class System - Academic Year 2024-2025</p>
        </div>

        <div class="report-content">
            <!-- Statistics Section -->
            <div class="section">
                <h2 class="section-title"><i class="bi bi-bar-chart"></i> Statistics</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?= $total_students ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                    <?php foreach ($class_group_counts as $class_name => $count): ?>
                    <div class="stat-card">
                        <div class="stat-number"><?= $count ?></div>
                        <div class="stat-label"><?= htmlspecialchars($class_name) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Student Assignment List Section -->
            <div class="section">
                <h2 class="section-title"><i class="bi bi-people"></i> Student Assignment List</h2>
                <div class="table-container">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Student No</th>
                                <th>Gender</th>
                                <th>Race</th>
                                <?php 
                                $subjects_result->data_seek(0);
                                while ($subject = $subjects_result->fetch_assoc()): 
                                ?>
                                <th><?= htmlspecialchars($subject['name']) ?></th>
                                <?php endwhile; ?>
                                <th>Class Group</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $students_result->data_seek(0);
                            while ($student = $students_result->fetch_assoc()): 
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($student['name']) ?></strong></td>
                                <td><?= htmlspecialchars($student['class_name'] ?? 'Unassigned') ?></td>
                                <td>A<?= str_pad($student['id'], 3, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <span class="gender-badge gender-<?= strtolower($student['gender']) ?>">
                                        <?= $student['gender'] === 'Male' ? '男' : '女' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="race-badge"><?= htmlspecialchars($student['race']) ?></span>
                                </td>
                                <?php 
                                $subjects_result->data_seek(0);
                                while ($subject = $subjects_result->fetch_assoc()): 
                                    $score = $student_marks[$student['id']][$subject['name']] ?? 0;
                                    $score_class = '';
                                    if ($score == 0) {
                                        $score_class = 'score-zero';
                                    } elseif ($score >= 80) {
                                        $score_class = 'score-high';
                                    } elseif ($score >= 60) {
                                        $score_class = 'score-medium';
                                    } else {
                                        $score_class = 'score-low';
                                    }
                                ?>
                                <td class="score-cell <?= $score_class ?>"><?= $score ?></td>
                                <?php endwhile; ?>
                                <td>
                                    <span class="class-group-badge">
                                        <?= htmlspecialchars($student['class_name'] ?? 'Unassigned') ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Class Group Score Line Settings Section -->
            <div class="section">
                <h2 class="section-title"><i class="bi bi-gear"></i> Class Group Score Line Settings</h2>
                <div class="table-container">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <?php 
                                $class_groups_result->data_seek(0);
                                while ($class_group = $class_groups_result->fetch_assoc()): 
                                ?>
                                <th><?= htmlspecialchars($class_group['name']) ?></th>
                                <?php endwhile; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $subjects_result->data_seek(0);
                            while ($subject = $subjects_result->fetch_assoc()): 
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($subject['name']) ?></strong></td>
                                <?php 
                                $class_groups_result->data_seek(0);
                                while ($class_group = $class_groups_result->fetch_assoc()): 
                                    $score_line = $score_lines[$subject['name']][$class_group['name']] ?? '-';
                                ?>
                                <td class="text-center"><?= $score_line ?></td>
                                <?php endwhile; ?>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 