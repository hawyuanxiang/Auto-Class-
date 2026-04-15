# Auto Class Assignment System

## Overview

The Auto Class Assignment System automatically assigns students to class groups based on their average marks and predefined score ranges for each class group. This system ensures fair and efficient distribution of students across different academic levels.

## Features

### 🎯 **Intelligent Assignment Algorithm**
- **Score-based Assignment**: Students are assigned to class groups based on their average marks
- **Priority-based Selection**: Class groups are prioritized by their priority level (1 = highest)
- **Capacity Management**: Respects class group capacity limits
- **Automatic Reassignment**: Can reassign all students with a single click

### 📊 **Comprehensive Statistics**
- Real-time assignment statistics
- Class group utilization tracking
- Average marks per class group
- Unassigned students identification

### 🎨 **User-Friendly Interface**
- Modern, responsive design
- Visual progress bars for utilization
- Color-coded status indicators
- Interactive dashboard

## How It Works

### 1. **Score Range Configuration**
Each class group has:
- **Minimum Score**: Lowest acceptable average mark
- **Maximum Score**: Highest acceptable average mark
- **Priority**: Assignment priority (1 = highest)
- **Capacity**: Maximum number of students

### 2. **Assignment Process**
1. Students are ranked by average marks (highest first)
2. Class groups are sorted by priority (lowest number first)
3. Each student is assigned to the first available class group within their score range
4. If no suitable class group is available, the student remains unassigned

### 3. **Default Score Ranges**
Based on priority levels:
- **Priority 1**: 85.0 - 100.0 (Highest performing students)
- **Priority 2**: 75.0 - 84.99 (High performing students)
- **Priority 3**: 65.0 - 74.99 (Average performing students)
- **Priority 4**: 55.0 - 64.99 (Below average students)
- **Priority 5**: 0.0 - 54.99 (Students needing support)

## Installation & Setup

### 1. **Database Migration**
Run the migration script to add score line fields:
```bash
# Access the migration script in your browser
http://your-domain/run_migrations.php
```

Or manually run the SQL:
```sql
-- Add score line columns
ALTER TABLE class_groups 
ADD COLUMN min_score DECIMAL(5,2) DEFAULT 0.00 CHECK (min_score >= 0 AND min_score <= 100) AFTER priority,
ADD COLUMN max_score DECIMAL(5,2) DEFAULT 100.00 CHECK (max_score >= 0 AND max_score <= 100) AFTER min_score;

-- Add index for performance
ALTER TABLE class_groups ADD INDEX idx_score_range (min_score, max_score);

-- Update existing data with default ranges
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
    END;
```

### 2. **Configure Class Groups**
1. Go to **Class Groups** page
2. Add or edit class groups with appropriate score ranges
3. Set priority levels (1 = highest priority)
4. Define capacity limits

### 3. **Add Student Marks**
1. Go to **Marks** page
2. Add marks for students in various subjects
3. The system calculates average marks automatically

## Usage

### Running Auto Assignment

1. **Navigate to Auto Assignment**
   - Click "Auto Assignment" in the main menu
   - Or use the Quick Action button on the dashboard

2. **Review Current Status**
   - Check assignment statistics
   - View class group utilization
   - Identify unassigned students

3. **Execute Assignment**
   - Click "Run Auto Assignment" button
   - Confirm the action when prompted
   - Wait for the process to complete

4. **Review Results**
   - Check the success message
   - Review updated statistics
   - Address any unassigned students

### Managing Class Groups

#### Adding New Class Groups
1. Go to **Class Groups** page
2. Fill in the form:
   - **Name**: Class group name (e.g., "Class 1A")
   - **Description**: Brief description
   - **Priority**: Assignment priority (1-5)
   - **Min Score**: Minimum average mark required
   - **Max Score**: Maximum average mark accepted

#### Editing Score Ranges
1. Modify the min_score and max_score values
2. Ensure ranges don't overlap significantly
3. Consider capacity constraints

### Monitoring Assignments

#### Assignment Statistics
- **Class Group**: Name of the class
- **Score Range**: Min-Max score range
- **Capacity**: Maximum students allowed
- **Assigned**: Current number of students
- **Utilization**: Percentage of capacity used
- **Avg Mark**: Average mark of assigned students

#### Unassigned Students
Students who couldn't be assigned due to:
- No suitable class group within their score range
- All suitable class groups are at capacity
- Missing marks (average = 0)

## Best Practices

### 1. **Score Range Planning**
- Ensure score ranges are logical and don't have large gaps
- Consider the distribution of student marks
- Plan for capacity overflow scenarios

### 2. **Capacity Management**
- Set realistic capacity limits
- Monitor utilization rates
- Consider creating additional class groups if needed

### 3. **Regular Review**
- Run auto assignment after adding new marks
- Review unassigned students regularly
- Adjust score ranges based on results

### 4. **Data Quality**
- Ensure all students have marks before running assignment
- Verify class group configurations
- Check for data inconsistencies

## Troubleshooting

### Common Issues

#### Students Not Getting Assigned
- **Check marks**: Ensure students have marks in the system
- **Verify score ranges**: Check if student averages fall within any class group range
- **Check capacity**: Verify class groups aren't full

#### Unexpected Assignments
- **Review priority**: Higher priority class groups are assigned first
- **Check score ranges**: Ensure ranges are set correctly
- **Verify data**: Check for data entry errors

#### Performance Issues
- **Database indexes**: Ensure score range index exists
- **Large datasets**: Consider running assignment during off-peak hours
- **Server resources**: Monitor server performance during assignment

### Error Messages

#### "Error during auto assignment"
- Check database connection
- Verify table structure
- Review error logs

#### "No class groups found"
- Add class groups first
- Ensure class groups are active
- Check database permissions

## Technical Details

### Database Schema Changes
```sql
-- New columns in class_groups table
min_score DECIMAL(5,2) DEFAULT 0.00
max_score DECIMAL(5,2) DEFAULT 100.00

-- New index for performance
INDEX idx_score_range (min_score, max_score)
```

### Assignment Algorithm
```php
// Simplified algorithm overview
foreach ($students as $student) {
    foreach ($class_groups as $class_group) {
        if ($student['average_mark'] >= $class_group['min_score'] && 
            $student['average_mark'] <= $class_group['max_score'] &&
            $class_group['current_students'] < $class_group['capacity']) {
            // Assign student to this class group
            break;
        }
    }
}
```

### File Structure
```
auto_assignment.php          # Main auto assignment page
add_score_line_migration.sql # Database migration script
run_migrations.php           # Migration runner
AUTO_ASSIGNMENT_README.md    # This documentation
```

## Support

For technical support or questions about the Auto Class Assignment System:

1. Check this documentation first
2. Review the troubleshooting section
3. Verify database configuration
4. Check error logs for specific issues

## Version History

- **v1.0**: Initial release with basic auto assignment functionality
- **v1.1**: Added comprehensive statistics and monitoring
- **v1.2**: Improved UI and user experience
- **v1.3**: Added migration scripts and documentation

---

**Note**: This system is designed to be fair and efficient, but manual review of assignments is always recommended, especially for edge cases or special circumstances. 