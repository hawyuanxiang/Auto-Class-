# Auto Class System

一个现代化的学校管理系统，用于管理学生、科目、成绩和班级分组。

## 🚀 功能特性

- **学生管理**: 添加、编辑、删除学生信息
- **科目管理**: 管理课程和科目
- **成绩管理**: 记录和查看学生成绩
- **班级分组**: 组织学生到不同的班级，支持优先级管理
- **数据统计**: 性别、种族分布统计
- **Excel导入**: 支持批量导入学生数据
- **现代化UI**: 响应式设计，美观的用户界面

## 📋 系统要求

- PHP 7.4 或更高版本
- MySQL 5.7 或更高版本
- Apache/Nginx Web服务器
- Composer (用于依赖管理)

## 🛠️ 安装步骤

### 1. 克隆项目
```bash
git clone <repository-url>
cd Auto-Class-Separate-System
```

### 2. 安装依赖
```bash
composer install
```

### 3. 配置数据库
1. 在MySQL中创建数据库：
```sql
CREATE DATABASE auto_class_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. 导入数据库结构：
```bash
mysql -u root -p auto_class_system < database.sql
```

3. 配置数据库连接：
编辑 `db.php` 文件，更新数据库连接信息：
```php
$host = "localhost";
$user = "your_username";
$pass = "your_password";
$dbname = "auto_class_system";
```

### 4. 配置Web服务器
将项目文件放置在Web服务器的根目录下，确保PHP有适当的权限。

### 5. 访问系统
在浏览器中访问：`http://localhost/Auto-Class-Separate-System`

## 🔐 默认登录信息

- **用户名**: `admin`
- **密码**: `password`

## 📊 数据库结构

### 主要数据表

1. **users** - 用户账户
2. **students** - 学生信息
3. **subjects** - 科目信息
4. **class_groups** - 班级分组（支持优先级：1=最高，5=最低）
5. **marks** - 学生成绩
6. **student_class_groups** - 学生班级关联

### 视图

- **student_marks_summary** - 学生成绩汇总
- **class_statistics** - 班级统计信息

### 存储过程

- **CalculateStudentAverage** - 计算学生平均成绩
- **GetClassStudents** - 获取班级学生列表

## 🎨 界面预览

系统采用现代化的设计风格：
- 深蓝色侧边栏导航
- 白色卡片式布局
- 响应式设计
- Bootstrap 5 框架
- Bootstrap Icons

## 📁 文件结构

```
Auto-Class-Separate-System/
├── auth.php              # 认证处理
├── classgroup.php        # 班级管理页面
├── composer.json         # Composer配置
├── composer.lock         # 依赖锁定文件
├── dashboard.php         # 仪表板页面
├── db.php               # 数据库连接
├── database.sql         # 数据库结构文件
├── import_students.php  # 学生导入功能
├── index.php            # 登录页面
├── logout.php           # 登出处理
├── marks.php            # 成绩管理页面
├── register.php         # 用户注册
├── students.php         # 学生管理页面
├── subjects.php         # 科目管理页面
├── style.css            # 样式文件
├── vendor/              # Composer依赖
└── README.md            # 项目说明
```

## 🔧 自定义配置

### 修改主题颜色
编辑各个PHP文件中的CSS样式，主要颜色变量：
- 主色调: `#2563eb`
- 侧边栏: `#0c1e35`
- 背景色: `#f4f6fa`

### 添加新功能
1. 创建新的PHP文件
2. 添加相应的数据库表
3. 更新导航菜单
4. 实现CRUD操作

## 📈 数据导入

### Excel导入格式
学生数据Excel文件应包含以下列：
- Name (姓名)
- Gender (性别: Male/Female)
- Race (种族: Malay/Chinese/Indian/Others)

## 🎯 班级优先级管理

### 优先级说明
- **1 - Highest**: 最高优先级（红色标识）
- **2 - High**: 高优先级（橙色标识）
- **3 - Medium**: 中等优先级（蓝色标识，默认）
- **4 - Low**: 低优先级（绿色标识）
- **5 - Lowest**: 最低优先级（灰色标识）

### 优先级排序
班级列表按优先级升序排列，相同优先级的按名称字母顺序排列。

### 导入步骤
1. 进入学生管理页面
2. 点击"Import Students"
3. 选择Excel文件
4. 点击"Import Students"按钮

## 🛡️ 安全注意事项

1. **更改默认密码**: 安装后立即更改默认管理员密码
2. **数据库安全**: 使用强密码保护数据库
3. **文件权限**: 确保敏感文件不可直接访问
4. **定期备份**: 定期备份数据库和文件

## 🐛 故障排除

### 常见问题

1. **数据库连接失败**
   - 检查数据库配置信息
   - 确保MySQL服务正在运行
   - 验证数据库用户权限

2. **页面显示错误**
   - 检查PHP错误日志
   - 确保所有依赖已正确安装
   - 验证文件权限

3. **Excel导入失败**
   - 检查文件格式是否正确
   - 确保文件大小不超过限制
   - 验证列名是否匹配

## 📞 技术支持

如有问题，请检查：
1. PHP错误日志
2. MySQL错误日志
3. 浏览器开发者工具控制台

## 📄 许可证

本项目采用MIT许可证。

## 🤝 贡献

欢迎提交Issue和Pull Request来改进这个项目。

---

**Auto Class System** - 让学校管理更简单、更高效！ 