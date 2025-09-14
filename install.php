<?php
// Installation script for Government Exam Hub
// Run this file once to set up the database and check requirements

$errors = [];
$warnings = [];
$success = [];

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    $errors[] = "PHP version 7.4 or higher is required. Current version: " . PHP_VERSION;
} else {
    $success[] = "PHP version: " . PHP_VERSION . " ✓";
}

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'mbstring', 'fileinfo'];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $errors[] = "Required PHP extension '$ext' is not loaded.";
    } else {
        $success[] = "PHP extension '$ext' ✓";
    }
}

// Check if we can connect to MySQL
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $success[] = "MySQL connection successful ✓";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE 'exam_hub'");
    if ($stmt->rowCount() > 0) {
        $warnings[] = "Database 'exam_hub' already exists.";
    } else {
        $success[] = "Database 'exam_hub' can be created ✓";
    }
} catch (PDOException $e) {
    $errors[] = "MySQL connection failed: " . $e->getMessage();
}

// Check directory permissions
$directories = ['uploads', 'uploads/papers'];
foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            $success[] = "Created directory: $dir ✓";
        } else {
            $errors[] = "Failed to create directory: $dir";
        }
    } else {
        if (is_writable($dir)) {
            $success[] = "Directory '$dir' is writable ✓";
        } else {
            $warnings[] = "Directory '$dir' is not writable.";
        }
    }
}

// Check if .htaccess is readable
if (file_exists('.htaccess')) {
    $success[] = ".htaccess file exists ✓";
} else {
    $warnings[] = ".htaccess file not found.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Government Exam Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                        <h2>Government Exam Hub - Installation</h2>
                        <p class="mb-0">System Requirements Check</p>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <h5><i class="fas fa-exclamation-triangle me-2"></i>Errors Found</h5>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($warnings)): ?>
                        <div class="alert alert-warning">
                            <h5><i class="fas fa-exclamation-circle me-2"></i>Warnings</h5>
                            <ul class="mb-0">
                                <?php foreach ($warnings as $warning): ?>
                                <li><?php echo htmlspecialchars($warning); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <h5><i class="fas fa-check-circle me-2"></i>Success</h5>
                            <ul class="mb-0">
                                <?php foreach ($success as $item): ?>
                                <li><?php echo htmlspecialchars($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <hr>

                        <h5>Installation Steps:</h5>
                        <ol>
                            <li>Start XAMPP Control Panel</li>
                            <li>Start Apache and MySQL services</li>
                            <li>Open phpMyAdmin: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></li>
                            <li>Create a new database named: <code>exam_hub</code></li>
                            <li>Import the SQL file: <code>database/exam_hub.sql</code></li>
                            <li>Access your website: <a href="index.php">index.php</a></li>
                            <li>Admin panel: <a href="admin/">admin/</a> (Username: admin, Password: admin123)</li>
                        </ol>

                        <div class="text-center mt-4">
                            <?php if (empty($errors)): ?>
                            <a href="index.php" class="btn btn-success btn-lg">
                                <i class="fas fa-rocket me-2"></i>Go to Website
                            </a>
                            <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Please fix the errors above before proceeding with the installation.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <small class="text-muted">
                        For support, please refer to the README.md file
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
