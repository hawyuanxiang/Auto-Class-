<?php
/**
 * Auto Class System 安装脚本
 * 此脚本将帮助您快速设置数据库和系统配置
 */

// 检查是否已经安装
if (file_exists('installed.txt')) {
    die('系统已经安装。如需重新安装，请删除 installed.txt 文件。');
}

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = '';
$success = '';

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 1) {
        // 数据库配置
        $host = $_POST['host'] ?? 'localhost';
        $user = $_POST['user'] ?? 'root';
        $pass = $_POST['pass'] ?? '';
        $dbname = $_POST['dbname'] ?? 'auto_class_system';
        
        // 测试数据库连接
        try {
            $conn = new mysqli($host, $user, $pass);
            if ($conn->connect_error) {
                throw new Exception("数据库连接失败: " . $conn->connect_error);
            }
            
            // 创建数据库
            $conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $conn->select_db($dbname);
            
            // 保存配置
            $config = "<?php\n";
            $config .= "\$host = \"$host\";\n";
            $config .= "\$user = \"$user\";\n";
            $config .= "\$pass = \"$pass\";\n";
            $config .= "\$dbname = \"$dbname\";\n\n";
            $config .= "\$conn = new mysqli(\$host, \$user, \$pass, \$dbname);\n";
            $config .= "if (\$conn->connect_error) {\n";
            $config .= "    die(\"Connection failed: \" . \$conn->connect_error);\n";
            $config .= "}\n";
            $config .= "?>";
            
            file_put_contents('db.php', $config);
            
            // 导入数据库结构
            $sql = file_get_contents('database.sql');
            $conn->multi_query($sql);
            
            // 等待所有查询完成
            while ($conn->more_results() && $conn->next_result()) {
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            }
            
            $conn->close();
            $success = '数据库配置成功！';
            $step = 2;
            
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    } elseif ($step === 2) {
        // 管理员账户配置
        $admin_user = $_POST['admin_user'] ?? 'admin';
        $admin_pass = $_POST['admin_pass'] ?? '';
        $admin_email = $_POST['admin_email'] ?? '';
        
        if (empty($admin_pass)) {
            $error = '请输入管理员密码';
        } else {
            try {
                require_once 'db.php';
                $hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);
                
                $stmt = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE role = 'admin'");
                $stmt->bind_param("ss", $admin_user, $hashed_password);
                $stmt->execute();
                $stmt->close();
                
                // 标记为已安装
                file_put_contents('installed.txt', date('Y-m-d H:i:s'));
                
                $success = '系统安装完成！';
                $step = 3;
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto Class System - 安装向导</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .install-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .install-header {
            background: linear-gradient(135deg, #0c1e35 0%, #1e3a8a 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .install-body {
            padding: 40px;
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
        }
        .step.active {
            background: #2563eb;
            color: white;
        }
        .step.completed {
            background: #10b981;
            color: white;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }
        .btn-primary {
            background: #2563eb;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-header">
            <h1><i class="bi bi-mortarboard-fill me-2"></i>Auto Class System</h1>
            <p class="mb-0">安装向导</p>
        </div>
        
        <div class="install-body">
            <!-- 步骤指示器 -->
            <div class="step-indicator">
                <div class="step <?= $step >= 1 ? 'active' : '' ?>">1</div>
                <div class="step <?= $step >= 2 ? 'active' : '' ?>">2</div>
                <div class="step <?= $step >= 3 ? 'completed' : '' ?>">3</div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($step === 1): ?>
                <!-- 步骤1: 数据库配置 -->
                <h3 class="mb-4">数据库配置</h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">数据库主机</label>
                        <input type="text" name="host" class="form-control" value="localhost" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">数据库用户名</label>
                        <input type="text" name="user" class="form-control" value="root" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">数据库密码</label>
                        <input type="password" name="pass" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">数据库名称</label>
                        <input type="text" name="dbname" class="form-control" value="auto_class_system" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-right me-2"></i>下一步
                    </button>
                </form>
                
            <?php elseif ($step === 2): ?>
                <!-- 步骤2: 管理员账户 -->
                <h3 class="mb-4">管理员账户设置</h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">管理员用户名</label>
                        <input type="text" name="admin_user" class="form-control" value="admin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">管理员密码</label>
                        <input type="password" name="admin_pass" class="form-control" required>
                        <div class="form-text">请设置一个强密码</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">管理员邮箱</label>
                        <input type="email" name="admin_email" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>完成安装
                    </button>
                </form>
                
            <?php elseif ($step === 3): ?>
                <!-- 步骤3: 安装完成 -->
                <div class="text-center">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    <h3 class="mt-3">安装完成！</h3>
                    <p class="text-muted">Auto Class System 已成功安装并配置。</p>
                    
                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle me-2"></i>重要信息</h5>
                        <ul class="mb-0 text-start">
                            <li>请删除 <code>install.php</code> 文件以确保安全</li>
                            <li>默认登录信息已更新为您设置的账户</li>
                            <li>建议定期备份数据库</li>
                        </ul>
                    </div>
                    
                    <a href="index.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>进入系统
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 