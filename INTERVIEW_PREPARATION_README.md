# Interview Preparation System - Setup Guide

## Overview
The Interview Preparation System provides comprehensive materials for UPSC Civil Services and Karnataka Administrative Services (KAS) interview preparation. It includes question banks, tips, mock interviews, success stories, and field-specific guides.

## Features
- **Question Banks**: Common interview questions with expert answers
- **Interview Tips**: Dos and don'ts, etiquette, and preparation strategies
- **Mock Interviews**: Interactive practice sessions for UPSC and KAS
- **Success Stories**: Real experiences from successful candidates
- **Field-Specific Guides**: Specialized content for different administrative areas
- **Filtering System**: Search materials by exam type and material category
- **Responsive Design**: Works on all devices

## Quick Setup

### Option 1: Automatic Setup (Recommended)
1. Navigate to `install_interview_materials.php` in your browser
2. Click "Setup Interview Materials Database"
3. The system will automatically create the required table and sample data

### Option 2: Manual Setup
1. Download `create_interview_materials_table.sql`
2. Run the SQL script in your MySQL database
3. Refresh the interview preparation page

## Database Structure

### interview_materials Table
```sql
CREATE TABLE interview_materials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    material_type ENUM('Question Bank', 'Tips', 'Mock Interview', 'Success Stories', 'Dos and Don\'ts', 'Other'),
    difficulty_level ENUM('Beginner', 'Intermediate', 'Advanced'),
    is_featured BOOLEAN DEFAULT FALSE,
    tags VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);
```

## Sample Content Included

### UPSC Civil Services
- Common Questions and Answers
- Interview Dos and Don'ts
- Mock Interview Sessions
- Current Affairs Preparation
- Optional Subject Mastery

### KAS (Karnataka Administrative Services)
- Karnataka-Specific Questions
- Administrative Knowledge
- Mock Interview Sessions
- Success Stories
- Practical Administrative Scenarios

## Usage Instructions

### For Users
1. **Access Interview Preparation**: Visit `interview-preparation.php`
2. **Browse Materials**: View featured materials and comprehensive guides
3. **Filter Content**: Use exam type and material type filters
4. **Practice Mock Interviews**: Click on mock interview buttons
5. **Read Full Content**: Click "Read Full" to view complete materials
6. **Bookmark Materials**: Save important content for later reference

### For Administrators
1. **Add New Materials**: Use the admin panel to add new interview content
2. **Manage Categories**: Organize materials by type and difficulty
3. **Feature Content**: Mark important materials as featured
4. **Update Content**: Keep materials current and relevant

## File Structure
```
interview-preparation.php          # Main interview preparation page
install_interview_materials.php    # Database setup script
create_interview_materials_table.sql # SQL script for manual setup
INTERVIEW_PREPARATION_README.md   # This documentation file
```

## Troubleshooting

### Common Issues
1. **"Table doesn't exist" Error**
   - Run the installation script or SQL file
   - Check database connection settings

2. **No Materials Displayed**
   - Ensure the interview_materials table has data
   - Check if exam_id references exist in the exams table

3. **Database Connection Issues**
   - Verify database credentials in `includes/config.php`
   - Check if MySQL service is running

### Database Connection Test
Use `test_db.php` to verify your database connection and permissions.

## Customization

### Adding New Material Types
1. Update the ENUM in the database table
2. Add corresponding CSS classes for styling
3. Update the filtering system

### Adding New Exam Types
1. Insert new exam records in the exams table
2. Add corresponding interview materials
3. Update the exam filter options

### Styling Customization
Modify the CSS in `interview-preparation.php` to match your site's theme.

## Security Considerations
- All user inputs are sanitized using `sanitizeInput()` function
- SQL queries use prepared statements to prevent injection
- File downloads are restricted to authorized users only

## Performance Optimization
- Database indexes are created for common query fields
- Content is cached where appropriate
- Images and files are optimized for web delivery

## Support
If you encounter issues:
1. Check the error logs
2. Verify database connectivity
3. Ensure all required files are present
4. Check file permissions

## Future Enhancements
- Video interview recordings
- AI-powered mock interview feedback
- Progress tracking and analytics
- Mobile app integration
- Social learning features

---

**Note**: This system requires PHP 7.4+ and MySQL 5.7+ for optimal performance.
