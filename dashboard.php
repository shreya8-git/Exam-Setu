<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

// Get statistics
$pdo = getDBConnection();

// Total exams
$stmt = $pdo->query("SELECT COUNT(*) as total FROM exams");
$total_exams = $stmt->fetch()['total'];

// Total question papers
$stmt = $pdo->query("SELECT COUNT(*) as total FROM question_papers");
$total_papers = $stmt->fetch()['total'];

// Total resources
$stmt = $pdo->query("SELECT COUNT(*) as total FROM resources");
$total_resources = $stmt->fetch()['total'];

// Total notifications
$stmt = $pdo->query("SELECT COUNT(*) as total FROM notifications WHERE status = 'Active'");
$total_notifications = $stmt->fetch()['total'];

// Get upcoming exams
$stmt = $pdo->query("SELECT * FROM exams WHERE status = 'Upcoming' ORDER BY created_at DESC LIMIT 6");
$upcoming_exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get latest notifications
$stmt = $pdo->query("SELECT * FROM notifications WHERE status = 'Active' ORDER BY created_at DESC LIMIT 5");
$latest_notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get latest resources
$stmt = $pdo->query("SELECT * FROM resources ORDER BY created_at DESC LIMIT 6");
$latest_resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Premier Civil Service & KAS Exam Preparation Platform</title>
    <meta name="description" content="<?php echo SITE_DESCRIPTION; ?> Get real-time updates, syllabus, question papers, and study resources for UPSC Civil Services and Karnataka Administrative Services (KAS) examinations.">
    
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <!-- Main Content Container -->
    <main class="container my-4 flex-grow-1">
        <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                You have been successfully logged out.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['login']) && $_GET['login'] === 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Hero Section -->
        <section class="hero-section bg-primary text-white py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold mb-4">
                            Your Gateway to Civil Service & KAS Success
                        </h1>
                        <p class="lead mb-4">
                            Access real-time information, official syllabi, previous year papers, and comprehensive study resources 
                            for UPSC Civil Services and Karnataka Administrative Services (KAS) examinations in one place.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="exams.php" class="btn btn-light btn-lg">
                                <i class="bi bi-search me-2"></i>Browse Exams
                            </a>
                            <a href="resources.php" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-book me-2"></i>Study Resources
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <i class="bi bi-building-government display-1 text-light"></i>
                    </div>
                </div>
            </div>
        </section>
    
        <!-- Statistics Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 bg-white shadow-sm">
                            <div class="card-body">
                                <div class="display-4 text-primary mb-2"><?php echo $total_exams; ?></div>
                                <h5 class="text-muted">Civil Service & Karnataka Exams</h5>
                                <p class="small text-muted">UPSC & State-level examinations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 bg-white shadow-sm">
                            <div class="card-body">
                                <div class="display-4 text-success mb-2"><?php echo $total_papers; ?></div>
                                <h5 class="text-muted">Question Papers</h5>
                                <p class="small text-muted">Previous year papers with solutions</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 bg-white shadow-sm">
                            <div class="card-body">
                                <div class="display-4 text-info mb-2"><?php echo $total_resources; ?></div>
                                <h5 class="text-muted">Study Resources</h5>
                                <p class="small text-muted">Free and paid materials</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 bg-white shadow-sm">
                            <div class="card-body">
                                <div class="display-4 text-warning mb-2"><?php echo $total_notifications; ?></div>
                                <h5 class="text-muted">Live Updates</h5>
                                <p class="small text-muted">Real-time notifications</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <!-- Upcoming Exams Section -->
        <section class="py-5">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <h2 class="h3 mb-3">
                            <i class="bi bi-calendar-event me-2"></i>Upcoming Exams
                        </h2>
                        <p class="text-muted">Stay updated with the latest exam schedules and application deadlines for civil services and Karnataka state exams.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="exams.php" class="btn btn-outline-primary">
                            View All Exams <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="row">
                    <?php if (empty($upcoming_exams)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle me-2"></i>
                                No upcoming exams at the moment. Check back soon for updates!
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcoming_exams as $exam): ?>
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <?php $examCategory = $exam['category'] ?? 'General'; ?>
                                            <span class="category-badge category-<?php echo strtolower(str_replace(' ', '-', $examCategory)); ?>">
                                                <?php echo htmlspecialchars($examCategory); ?>
                                            </span>
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                <?php echo getTimeAgo($exam['created_at']); ?>
                                            </small>
                                        </div>
                                        
                                        <h5 class="card-title"><?php echo htmlspecialchars($exam['name']); ?></h5>
                                        <p class="card-text text-muted small">
                                            <?php echo htmlspecialchars(substr($exam['eligibility'], 0, 100)); ?>...
                                        </p>
                                        
                                        <div class="mb-3">
                                            <strong class="text-primary">Important Dates:</strong>
                                            <p class="small mb-0">
                                                <?php if (!empty($exam['dates'])): ?>
                                                    <?php echo htmlspecialchars($exam['dates']); ?>
                                                <?php else: ?>
                                                    To be announced
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <?php $website = $exam['official_website'] ?? ''; ?>
                                            <?php if (!empty($website)): ?>
                                                <a href="<?php echo htmlspecialchars($website); ?>" class="btn btn-primary btn-sm" target="_blank">
                                                    <i class="bi bi-eye me-1"></i>View Details
                                                </a>
                                            <?php else: ?>
                                                <a href="exam-details.php?id=<?php echo $exam['id']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-eye me-1"></i>View Details
                                                </a>
                                            <?php endif; ?>
                                            <?php $applyLink = $exam['application_link'] ?? ''; ?>
                                            <?php if (!empty($applyLink)): ?>
                                                <a href="<?php echo htmlspecialchars($applyLink); ?>" class="btn btn-outline-success btn-sm" target="_blank">
                                                    <i class="bi bi-link-45deg me-1"></i>Apply Now
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    
        <!-- Exam Categories Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-12 text-center">
                        <h2 class="h3 mb-3">
                            <i class="bi bi-diagram-3 me-2"></i>Exam Categories
                        </h2>
                        <p class="text-muted">Explore our comprehensive coverage of civil service and Karnataka state-level examinations</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <div class="display-4 text-primary mb-3">
                                    <i class="bi bi-award"></i>
                                </div>
                                <h5 class="card-title">UPSC Civil Services</h5>
                                <p class="card-text">Comprehensive coverage of UPSC CSE, IFoS, IES, and other civil service examinations.</p>
                                <a href="exams.php?category=UPSC%20Civil%20Services" class="btn btn-outline-primary">
                                    Explore UPSC Exams
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <div class="display-4 text-success mb-3">
                                    <i class="bi bi-building"></i>
                                </div>
                                <h5 class="card-title">Karnataka State Exams</h5>
                                <p class="card-text">Complete coverage of KPSC, administrative services, police, forest, and other Karnataka examinations.</p>
                                <a href="exams.php" class="btn btn-outline-success">
                                    Explore Karnataka Exams
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <div class="display-4 text-info mb-3">
                                    <i class="bi bi-book"></i>
                                </div>
                                <h5 class="card-title">Study Resources</h5>
                                <p class="card-text">Access to study materials, mock tests, previous papers, and comprehensive guides for all exams.</p>
                                <a href="resources.php" class="btn btn-outline-info">
                                    Browse Resources
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <!-- Latest Study Resources Section -->
        <section class="py-5">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <h2 class="h3 mb-3">
                            <i class="bi bi-book me-2"></i>Latest Study Resources
                        </h2>
                        <p class="text-muted">Access the most recent study materials, mock tests, and preparation guides for civil services and Karnataka exams.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="resources.php" class="btn btn-outline-primary">
                            View All Resources <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="row">
                    <?php if (empty($latest_resources)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle me-2"></i>
                                No study resources available at the moment. Check back soon!
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($latest_resources as $resource): ?>
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge bg-<?php echo $resource['is_free'] ? 'success' : 'warning'; ?>">
                                                <?php echo $resource['is_free'] ? 'Free' : 'Paid'; ?>
                                            </span>
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                <?php echo getTimeAgo($resource['created_at']); ?>
                                            </small>
                                        </div>
                                        
                                        <h6 class="card-title"><?php echo htmlspecialchars($resource['title'] ?? ''); ?></h6>
                                        <p class="card-text text-muted small">
                                            <?php echo htmlspecialchars(substr($resource['description'] ?? '', 0, 100)); ?>...
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <?php $resourceCategory = $resource['category'] ?? 'General'; ?>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($resourceCategory); ?></span>
                                            <?php $resourceLink = $resource['link'] ?? ''; ?>
                                            <?php if (!empty($resourceLink)): ?>
                                                <a href="<?php echo htmlspecialchars($resourceLink); ?>" class="btn btn-primary btn-sm" target="_blank">
                                                    <i class="bi bi-link-45deg me-1"></i>Access
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary btn-sm" disabled>
                                                    <i class="bi bi-link-45deg me-1"></i>No Link
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    
        <!-- Latest Notifications Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <h2 class="h3 mb-3">
                            <i class="bi bi-bell me-2"></i>Latest Notifications
                        </h2>
                        <p class="text-muted">Stay updated with the latest job notifications, application deadlines, and important announcements.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="notifications.php" class="btn btn-outline-primary">
                            View All Notifications <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="row">
                    <?php if (empty($latest_notifications)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle me-2"></i>
                                No notifications available at the moment. Check back soon!
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($latest_notifications as $notification): ?>
                            <div class="col-lg-6 mb-4">
                                <div class="notification-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="notification-title mb-0"><?php echo htmlspecialchars($notification['title'] ?? ''); ?></h6>
                                        <span class="notification-date"><?php echo isset($notification['date']) ? formatDate($notification['date']) : ''; ?></span>
                                    </div>
                                    
                                    <?php $nLink = $notification['link'] ?? ''; ?>
                                    <?php if (!empty($nLink)): ?>
                                        <a href="<?php echo htmlspecialchars($nLink); ?>" class="btn btn-outline-primary btn-sm" target="_blank">
                                            <i class="bi bi-link-45deg me-1"></i>View Details
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    
        <!-- Call to Action Section -->
        <section class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <div class="card bg-primary text-white">
                            <div class="card-body py-5">
                                <h2 class="h3 mb-3">Ready to Start Your Preparation?</h2>
                                <p class="lead mb-4">
                                    Join thousands of aspirants preparing for civil services and Karnataka state examinations. 
                                    Get access to comprehensive study materials, mock tests, and expert guidance.
                                </p>
                                <div class="d-flex flex-wrap gap-3 justify-content-center">
                                    <a href="exams.php" class="btn btn-light btn-lg">
                                        <i class="bi bi-search me-2"></i>Explore Exams
                                    </a>
                                    <a href="resources.php" class="btn btn-outline-light btn-lg">
                                        <i class="bi bi-book me-2"></i>Study Resources
                                    </a>
                                    <a href="contact.php" class="btn btn-outline-light btn-lg">
                                        <i class="bi bi-envelope me-2"></i>Get Help
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
