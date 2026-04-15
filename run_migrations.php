<?php
// Migration runner for Auto Class Assignment System
include 'db.php';

echo "<h2>Auto Class Assignment System - Database Migrations</h2>";

try {
    // Run the score line migration
    echo "<h3>Running Score Line Migration...</h3>";
    
    // Check if min_score column already exists
    $check_query = "SHOW COLUMNS FROM class_groups LIKE 'min_score'";
    $result = $conn->query($check_query);
    
    if ($result->num_rows == 0) {
        // Add min_score column
        $conn->query("ALTER TABLE class_groups ADD COLUMN min_score DECIMAL(5,2) DEFAULT 0.00 CHECK (min_score >= 0 AND min_score <= 100) AFTER priority");
        echo "✓ Added min_score column<br>";
        
        // Add max_score column
        $conn->query("ALTER TABLE class_groups ADD COLUMN max_score DECIMAL(5,2) DEFAULT 100.00 CHECK (max_score >= 0 AND max_score <= 100) AFTER min_score");
        echo "✓ Added max_score column<br>";
        
        // Add index
        $conn->query("ALTER TABLE class_groups ADD INDEX idx_score_range (min_score, max_score)");
        echo "✓ Added score range index<br>";
        
        // Update existing data with default score ranges based on priority
        $update_query = "
            UPDATE class_groups SET 
                min_score = CASE 
                    WHEN priority = 1 THEN 85.00
                    WHEN priority = 2 THEN 75.00
                    WHEN priority = 3 THEN 65.00
                    WHEN priority = 4 THEN 55.00
                    WHEN priority = 5 THEN 0.00
                    ELSE 65.00
                END,
                max_score = CASE 
                    WHEN priority = 1 THEN 100.00
                    WHEN priority = 2 THEN 84.99
                    WHEN priority = 3 THEN 74.99
                    WHEN priority = 4 THEN 64.99
                    WHEN priority = 5 THEN 54.99
                    ELSE 74.99
                END
        ";
        $conn->query($update_query);
        echo "✓ Updated existing class groups with default score ranges<br>";
        
        echo "<div style='color: green; font-weight: bold;'>✓ Score line migration completed successfully!</div>";
    } else {
        echo "<div style='color: blue;'>Score line columns already exist. Skipping migration.</div>";
    }
    
    // Display current class groups with their score ranges
    echo "<h3>Current Class Groups with Score Ranges:</h3>";
    $class_groups = $conn->query("SELECT name, description, priority, min_score, max_score, capacity FROM class_groups ORDER BY priority ASC, name ASC");
    
    if ($class_groups->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Name</th><th>Description</th><th>Priority</th><th>Min Score</th><th>Max Score</th><th>Capacity</th></tr>";
        
        while ($row = $class_groups->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['description']) . "</td>";
            echo "<td>" . $row['priority'] . "</td>";
            echo "<td>" . number_format($row['min_score'], 1) . "</td>";
            echo "<td>" . number_format($row['max_score'], 1) . "</td>";
            echo "<td>" . $row['capacity'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No class groups found.</p>";
    }
    
    // Display system status
    echo "<h3>System Status:</h3>";
    
    $student_count = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
    $subject_count = $conn->query("SELECT COUNT(*) as count FROM subjects")->fetch_assoc()['count'];
    $class_group_count = $conn->query("SELECT COUNT(*) as count FROM class_groups")->fetch_assoc()['count'];
    $marks_count = $conn->query("SELECT COUNT(*) as count FROM marks")->fetch_assoc()['count'];
    
    echo "<ul>";
    echo "<li>Total Students: $student_count</li>";
    echo "<li>Total Subjects: $subject_count</li>";
    echo "<li>Total Class Groups: $class_group_count</li>";
    echo "<li>Total Marks: $marks_count</li>";
    echo "</ul>";
    
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
    echo "<strong>✓ Migration completed successfully!</strong><br>";
    echo "The Auto Class Assignment system is now ready to use.<br>";
    echo "You can access the auto assignment feature from the main menu.";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
    echo "<strong>✗ Migration failed:</strong> " . $e->getMessage();
    echo "</div>";
}

echo "<br><br>";
echo "<a href='dashboard.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Dashboard</a>";
echo "&nbsp;&nbsp;";
echo "<a href='auto_assignment.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Auto Assignment</a>";
?> 