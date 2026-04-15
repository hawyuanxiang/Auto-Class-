<?php
/**
 * 数据库连接和表结构测试脚本
 * 用于验证数据库配置是否正确
 */

echo "<h1>Auto Class System - 数据库测试</h1>";

// 测试数据库连接
echo "<h2>1. 数据库连接测试</h2>";
try {
    require_once 'db.php';
    echo "✅ 数据库连接成功<br>";
    echo "数据库名称: " . $conn->database . "<br>";
    echo "服务器版本: " . $conn->server_info . "<br>";
} catch (Exception $e) {
    echo "❌ 数据库连接失败: " . $e->getMessage() . "<br>";
    exit();
}

// 测试表是否存在
echo "<h2>2. 数据表检查</h2>";
$tables = ['users', 'students', 'subjects', 'class_groups', 'marks', 'student_class_groups'];

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "✅ 表 '$table' 存在<br>";
    } else {
        echo "❌ 表 '$table' 不存在<br>";
    }
}

// 测试表结构
echo "<h2>3. 表结构检查</h2>";

// 检查 subjects 表结构
echo "<h3>subjects 表结构:</h3>";
$result = $conn->query("DESCRIBE subjects");
if ($result) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>字段名</th><th>类型</th><th>NULL</th><th>键</th><th>默认值</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ 无法获取 subjects 表结构<br>";
}

// 检查数据
echo "<h2>4. 数据检查</h2>";

$tables_data = [
    'users' => '用户',
    'students' => '学生',
    'subjects' => '科目',
    'class_groups' => '班级',
    'marks' => '成绩'
];

foreach ($tables_data as $table => $name) {
    $result = $conn->query("SELECT COUNT(*) as count FROM $table");
    if ($result) {
        $count = $result->fetch_assoc()['count'];
        echo "📊 $name 表: $count 条记录<br>";
    } else {
        echo "❌ 无法查询 $name 表<br>";
    }
}

// 测试查询
echo "<h2>5. 查询测试</h2>";

// 测试学生查询
echo "<h3>学生列表 (前5条):</h3>";
$result = $conn->query("SELECT id, name, gender, race FROM students LIMIT 5");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>姓名</th><th>性别</th><th>种族</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['gender'] . "</td>";
        echo "<td>" . $row['race'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ 无法查询学生数据<br>";
}

// 测试科目查询
echo "<h3>科目列表:</h3>";
$result = $conn->query("SELECT id, name FROM subjects LIMIT 5");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>科目名称</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ 无法查询科目数据<br>";
}

// 测试成绩查询
echo "<h3>成绩列表 (前5条):</h3>";
$result = $conn->query("
    SELECT marks.id, students.name AS student_name, subjects.name AS subject_name, marks.mark
    FROM marks
    JOIN students ON marks.student_id = students.id
    JOIN subjects ON marks.subject_id = subjects.id
    LIMIT 5
");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>学生</th><th>科目</th><th>成绩</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['student_name'] . "</td>";
        echo "<td>" . $row['subject_name'] . "</td>";
        echo "<td>" . $row['mark'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ 无法查询成绩数据<br>";
}

echo "<h2>6. 测试完成</h2>";
echo "如果所有测试都通过，说明数据库配置正确。<br>";
echo "<a href='index.php'>返回登录页面</a>";

$conn->close();
?> 