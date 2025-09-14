# Exam Setu - Civil Service & Karnataka Exams Platform

A comprehensive, user-friendly, and responsive PHP + MySQL website built with Bootstrap 5, specifically designed for UPSC Civil Services and Karnataka state-level examinations.

## 🎯 **Focus Areas**

### **UPSC Civil Services**
- Civil Services Examination (CSE)
- Indian Forest Service (IFoS)
- Indian Economic Service (IES)
- Other UPSC examinations

### **Karnataka State Exams**
- Karnataka Public Service Commission (KPSC)
- Karnataka Administrative Services (KAS)
- Karnataka Police Services
- Karnataka Forest Services
- Other Karnataka government services

## ✨ **Key Features**

### **Frontend (Public)**
- **Home**: Overview, upcoming exams, quick links, statistics
- **Exams**: Categorized browsing with search & filter functionality
- **Exam Details**: Comprehensive information including eligibility, pattern, syllabus, dates
- **Question Papers**: Previous year papers with external links
- **Study Resources**: Free and paid study materials, mock tests, guides
- **Notifications**: Latest job alerts and updates
- **Contact**: Contact form and FAQ section

### **Admin Panel (Secure)**
- **Dashboard**: Overview statistics and quick actions
- **Exam Management**: CRUD operations for all exam types
- **Question Papers**: Manage previous year papers and links
- **Resources**: Upload and manage study materials
- **Notifications**: Manage job alerts and updates
- **User Management**: Secure admin authentication

## 🛠 **Technical Stack**

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5, HTML5, CSS3, JavaScript
- **Icons**: Bootstrap Icons
- **Server**: XAMPP (Apache, MySQL, PHP)
- **Security**: Password hashing, input sanitization, SQL injection prevention

## 🚀 **Real-time Features**

- **External Link Management**: All syllabi and question papers via official government links
- **Dynamic Status Updates**: Real-time exam status (Upcoming, Active, Completed, Postponed)
- **Live Notifications**: Instant updates on new job postings and deadlines
- **Responsive Design**: Mobile-first approach for all devices

## 📁 **File Structure**

```
exam setu/
├── admin/                  # Admin panel files
│   ├── dashboard.php      # Admin dashboard
│   ├── exams.php          # Manage exams
│   ├── question-papers.php # Manage question papers
│   ├── resources.php      # Manage study resources
│   ├── notifications.php  # Manage notifications
│   ├── login.php          # Admin login
│   └── logout.php         # Admin logout
├── assets/                 # Static assets
│   ├── css/               # Stylesheets
│   │   └── style.css      # Custom CSS
│   └── js/                # JavaScript files
│       └── script.js      # Custom JavaScript
├── includes/               # PHP includes
│   ├── config.php         # Database and site configuration
│   ├── head.php           # HTML head section
│   ├── header.php         # Navigation header
│   └── footer.php         # Site footer
├── index.php              # Homepage
├── exams.php              # Exams listing page
├── exam-details.php       # Individual exam details
├── question-papers.php    # Question papers listing
├── resources.php          # Study resources
├── notifications.php      # Notifications listing
├── contact.php            # Contact page
├── database.sql           # Database schema and sample data
└── README.md              # This file
```

## 🗄️ **Database Schema**

### **Core Tables**
- **`exams`**: Exam information, eligibility, pattern, syllabus links
- **`question_papers`**: Previous year papers with external links
- **`resources`**: Study materials, mock tests, guides
- **`notifications`**: Job alerts and updates
- **`admin`**: Admin user authentication

### **Key Features**
- **External Links**: All files stored as URLs to official government websites
- **Real-time Updates**: Timestamp tracking for all content
- **Category Management**: Organized by exam type and service
- **Status Tracking**: Dynamic exam status management

## 🚀 **Setup Instructions**

### **Prerequisites**
- XAMPP installed and running
- PHP 7.4 or higher
- MySQL 5.7 or higher

### **Installation Steps**

1. **Clone/Download Project**
   ```bash
   # Place the project in your XAMPP htdocs folder
   C:\xampp\htdocs\exam setu\
   ```

2. **Start XAMPP Services**
   - Start Apache and MySQL services in XAMPP Control Panel

3. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Import `database.sql` file
   - Database will be created automatically with sample data

4. **Configure Database Connection**
   - Edit `includes/config.php` if needed
   - Default settings work with XAMPP

5. **Access Website**
   - Frontend: `http://localhost/exam setu/`
   - Admin Panel: `http://localhost/exam setu/admin/`
   - Admin Login: `admin` / `Admin@123`

## 🔐 **Admin Access**

- **Username**: `admin`
- **Password**: `Admin@123`
- **Access URL**: `/admin/login.php`

## 📱 **Responsive Design**

- **Mobile-First**: Optimized for all screen sizes
- **Bootstrap 5**: Modern, clean UI components
- **Touch-Friendly**: Optimized for mobile devices
- **Fast Loading**: Optimized CSS and JavaScript

## 🎨 **Design Features**

- **Blue & White Theme**: Professional government website aesthetic
- **Modern Cards**: Bootstrap card-based layout
- **Interactive Elements**: Hover effects and smooth transitions
- **Professional Typography**: Clear, readable text hierarchy

## 🔒 **Security Features**

- **Password Hashing**: Secure admin authentication
- **Input Sanitization**: Protection against XSS attacks
- **SQL Injection Prevention**: Prepared statements
- **Session Management**: Secure admin sessions

## 📊 **Sample Data**

The database comes pre-loaded with:
- **14 Civil Service & Karnataka Exams**
- **12 Question Papers** with official links
- **8 Active Notifications**
- **10 Study Resources**
- **1 Admin User**

## 🌟 **Key Benefits**

1. **Focused Content**: Specialized for civil services and Karnataka exams
2. **Real-time Updates**: Live information from official sources
3. **Comprehensive Coverage**: All major exam categories included
4. **User-Friendly**: Intuitive navigation and search
5. **Mobile Optimized**: Works perfectly on all devices
6. **Professional Design**: Government website aesthetic
7. **Easy Management**: Simple admin panel for content updates

## 🔄 **Future Enhancements**

- **User Registration**: Aspirant accounts and progress tracking
- **Mock Test Platform**: Integrated online testing system
- **Discussion Forum**: Community interaction and doubt clearing
- **Mobile App**: Native mobile application
- **Analytics Dashboard**: Detailed usage statistics
- **Multi-language Support**: Kannada language support for Karnataka focus

## 📞 **Support**

For technical support or questions:
- **Email**: [Your Email]
- **Website**: [Your Website]
- **Documentation**: [Your Documentation]

## 📄 **License**

This project is developed for educational and commercial use. Please ensure proper licensing for your specific use case.

---

**Built with ❤️ for Civil Service & Karnataka Exam Aspirants**
