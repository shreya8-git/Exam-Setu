<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

$page_title = 'Notifications';

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$date_filter = isset($_GET['date']) ? sanitizeInput($_GET['date']) : '';

// Build query
$pdo = getDBConnection();
$where_conditions = [];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "title LIKE ?";
    $params[] = "%$search%";
}

if (!empty($date_filter)) {
    $where_conditions[] = "DATE(date) = ?";
    $params[] = $date_filter;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "SELECT * FROM notifications $where_clause ORDER BY date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique dates for filter
$stmt = $pdo->query("SELECT DISTINCT DATE(date) as date FROM notifications ORDER BY date DESC");
$dates = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Helper: derive official website link from title when DB link is empty
if (!function_exists('getFallbackLink')) {
    function getFallbackLink($title)
    {
        $text = strtolower(trim((string)$title));
        if ($text === '') { return ''; }

        if (preg_match('/upsc|civil\s*service|\bcse\b/', $text)) {
            return 'https://upsc.gov.in';
        }
        if (preg_match('/\bkpsc\b|\bkas\b|karnataka\s*administrative/', $text)) {
            return 'https://kpsc.kar.nic.in';
        }
        if (preg_match('/\bssc\b/', $text)) {
            return 'https://ssc.nic.in';
        }
        if (preg_match('/\bibps\b|bank|banking/', $text)) {
            return 'https://ibps.in';
        }
        if (preg_match('/railway|\brrb\b/', $text)) {
            return 'https://rrb.gov.in';
        }
        if (preg_match('/ctet|teacher|\btet\b/', $text)) {
            return 'https://ctet.nic.in';
        }
        if (preg_match('/police|\bksp\b/', $text)) {
            return 'https://ksp.karnataka.gov.in';
        }
        if (preg_match('/defence|defense|army|navy|air\s*force/', $text)) {
            return 'https://joinindianarmy.nic.in';
        }
        return '';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Notifications - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Stay updated with the latest government job notifications and exam schedules for UPSC, SSC, Banking, Railways, Defence, Teaching, and State PSC exams.">
    
    <?php include 'includes/head.php'; ?>
    
    <style>
        .search-box {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border-left: 4px solid #007bff;
        }
        
        .notification-item {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            border-left: 4px solid #28a745;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .notification-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        
        .notification-title {
            color: #2c3e50;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .notification-date {
            color: #6c757d;
            font-weight: 500;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .stats-card p {
            margin: 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .badge {
            font-size: 0.8rem;
            padding: 6px 12px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-radius: 12px;
        }
        
        .card-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            border: none;
            padding: 20px;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 20px;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-1px);
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .copy-link {
            cursor: pointer;
        }
        
        .copy-link:hover {
            background-color: #007bff;
            color: white;
        }
        
        @media (max-width: 768px) {
            .notification-item {
                padding: 15px;
            }
            
            .stats-card h3 {
                font-size: 2rem;
            }
            
            .search-box {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Page Header -->
        <div class="page-header text-center mb-5">
            <div class="container">
                <h1 class="display-5 fw-bold mb-3">
                    <i class="bi bi-bell-fill me-3"></i>Job Notifications
                </h1>
                <p class="lead mb-4">Stay updated with the latest government job notifications and exam schedules</p>
                <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-light btn-lg" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Print Page
                    </button>
                    <a href="notifications.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-arrow-clockwise me-2"></i>Reset Filters
                    </a>
                </div>
            </div>
        </div>

<!-- Search and Filter Section -->
<div class="search-box">
    <form method="GET" action="notifications.php" class="row g-3">
        <div class="col-md-6">
            <label for="notificationSearch" class="form-label">
                <i class="bi bi-search me-1"></i>Search Notifications
            </label>
            <input type="text" class="form-control" id="notificationSearch" name="search" 
                   placeholder="Search by notification title..." 
                   value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-4">
            <label for="dateFilter" class="form-label">
                <i class="bi bi-calendar me-1"></i>Date Filter
            </label>
            <select class="form-select" id="dateFilter" name="date">
                <option value="">All Dates</option>
                <?php foreach ($dates as $date): ?>
                    <option value="<?php echo $date; ?>" 
                            <?php echo $date_filter === $date ? 'selected' : ''; ?>>
                        <?php echo date('M d, Y', strtotime($date)); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>Search
            </button>
        </div>
    </form>
</div>

<!-- Results Summary -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0">
        <strong><?php echo count($notifications); ?></strong> notification(s) found
        <?php if (!empty($search) || !empty($date_filter)): ?>
            for your search criteria
        <?php endif; ?>
    </p>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" onclick="toggleView('list')">
            <i class="bi bi-list me-1"></i>List
        </button>
        <button class="btn btn-outline-secondary btn-sm" onclick="toggleView('grid')">
            <i class="bi bi-grid me-1"></i>Grid
        </button>
    </div>
</div>

<!-- Notifications List View -->
<div id="listView">
    <?php if (empty($notifications)): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>
            No notifications found matching your criteria. Try adjusting your search or filter options.
        </div>
    <?php else: ?>
        <?php foreach ($notifications as $notification): ?>
            <div class="notification-item">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="notification-title mb-1"><?php echo htmlspecialchars($notification['title']); ?></h5>
                            <small class="notification-date" data-date="<?php echo $notification['date']; ?>">
                                <i class="bi bi-calendar me-1"></i>
                                <?php echo date('M d, Y', strtotime($notification['date'])); ?>
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            <?php $link = $notification['link'] ?? ''; if (empty($link)) { $link = getFallbackLink($notification['title'] ?? ''); } ?>
                            <?php if (!empty($link)): ?>
                                <a href="<?php echo htmlspecialchars($link); ?>" 
                                   class="btn btn-primary btn-sm" target="_blank">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>View Details
                                </a>
                                <button class="btn btn-outline-primary btn-sm copy-link" 
                                        data-link="<?php echo htmlspecialchars($link); ?>">
                                    <i class="bi bi-clipboard me-1"></i>Copy Link
                                </button>
                            <?php else: ?>
                                <span class="text-muted small">No external link available</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-flex flex-column gap-2">
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>Active
                            </span>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                <?php $createdAt = $notification['created_at'] ?? ($notification['date'] ?? null); echo $createdAt ? date('h:i A', strtotime($createdAt)) : ''; ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Notifications Grid View (Hidden by default) -->
<div id="gridView" class="d-none">
    <?php if (empty($notifications)): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>
            No notifications found matching your criteria. Try adjusting your search or filter options.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($notifications as $notification): ?>
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Active
                                </span>
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>
                                    <?php echo date('M d, Y', strtotime($notification['date'])); ?>
                                </small>
                            </div>
                            
                            <h6 class="card-title notification-title mb-3"><?php echo htmlspecialchars($notification['title']); ?></h6>
                            
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    Posted: <?php echo date('h:i A', strtotime($notification['created_at'])); ?>
                                </small>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <?php $link = $notification['link'] ?? ''; if (empty($link)) { $link = getFallbackLink($notification['title'] ?? ''); } ?>
                                <?php if (!empty($link)): ?>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo htmlspecialchars($link); ?>" 
                                           class="btn btn-primary btn-sm" target="_blank">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Open
                                        </a>
                                        <button class="btn btn-outline-primary btn-sm copy-link" 
                                                data-link="<?php echo htmlspecialchars($link); ?>" title="Copy link">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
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
        </div>
    <?php endif; ?>
</div>

<!-- Quick Links Section -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Quick Links to Official Websites
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://upsc.gov.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-building me-2"></i>UPSC Official
                        </a>
                    </div>
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://ssc.nic.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-person-badge me-2"></i>SSC Official
                        </a>
                    </div>
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://ibps.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-bank me-2"></i>IBPS Official
                        </a>
                    </div>
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://rrb.gov.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-train-front me-2"></i>Railway Official
                        </a>
                    </div>
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://joinindianarmy.nic.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-shield-check me-2"></i>Defence Official
                        </a>
                    </div>
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://ctet.nic.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-mortarboard me-2"></i>CTET Official
                        </a>
                    </div>
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://employment.gov.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-briefcase me-2"></i>Employment Portal
                        </a>
                    </div>
                    <div class="col-md-4 col-lg-3 mb-3">
                        <a href="https://ncs.gov.in" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="bi bi-search me-2"></i>NCS Portal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Notifications Section -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Latest Notifications
                </h5>
            </div>
            <div class="card-body">
                <?php
                $stmt = $pdo->query("SELECT * FROM notifications ORDER BY date DESC LIMIT 5");
                $latest_notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                
                <div class="row">
                    <?php foreach ($latest_notifications as $notification): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>Latest
                                        </span>
                                        <small class="text-muted">
                                            <?php echo date('M d', strtotime($notification['date'])); ?>
                                        </small>
                                    </div>
                                    <h6 class="card-title"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <?php $link = $notification['link'] ?? ''; if (empty($link)) { $link = getFallbackLink($notification['title'] ?? ''); } ?>
                                        <?php if (!empty($link)): ?>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo htmlspecialchars($link); ?>" 
                                                   class="btn btn-primary btn-sm" target="_blank">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i>Open
                                                </a>
                                                <button class="btn btn-outline-primary btn-sm copy-link" 
                                                        data-link="<?php echo htmlspecialchars($link); ?>" title="Copy link">
                                                    <i class="bi bi-clipboard"></i>
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                <i class="bi bi-link-45deg me-1"></i>No Link
                                            </button>
                                        <?php endif; ?>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?php echo date('Y', strtotime($notification['date'])); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification Statistics -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    Notification Statistics
                </h5>
            </div>
            <div class="card-body">
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM notifications");
                $total_notifications = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                
                $stmt = $pdo->query("SELECT COUNT(*) as this_month FROM notifications WHERE MONTH(date) = MONTH(CURRENT_DATE()) AND YEAR(date) = YEAR(CURRENT_DATE())");
                $this_month = $stmt->fetch(PDO::FETCH_ASSOC)['this_month'];
                
                $stmt = $pdo->query("SELECT COUNT(*) as this_week FROM notifications WHERE YEARWEEK(date) = YEARWEEK(CURRENT_DATE())");
                $this_week = $stmt->fetch(PDO::FETCH_ASSOC)['this_week'];
                ?>
                
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h3><?php echo $total_notifications; ?></h3>
                            <p>Total Notifications</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h3><?php echo $this_month; ?></h3>
                            <p>This Month</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <h3><?php echo $this_week; ?></h3>
                            <p>This Week</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle between list and grid view
function toggleView(view) {
    const listView = document.getElementById('listView');
    const gridView = document.getElementById('gridView');
    const listBtn = document.querySelector('[onclick="toggleView(\'list\')"]');
    const gridBtn = document.querySelector('[onclick="toggleView(\'grid\')"]');
    
    if (view === 'list') {
        listView.classList.remove('d-none');
        gridView.classList.add('d-none');
        listBtn.classList.remove('btn-outline-secondary');
        listBtn.classList.add('btn-secondary');
        gridBtn.classList.remove('btn-secondary');
        gridBtn.classList.add('btn-outline-secondary');
    } else {
        listView.classList.add('d-none');
        gridView.classList.remove('d-none');
        gridBtn.classList.remove('btn-outline-secondary');
        gridBtn.classList.add('btn-secondary');
        listBtn.classList.remove('btn-secondary');
        listBtn.classList.add('btn-outline-secondary');
    }
    
    // Save preference to localStorage
    localStorage.setItem('notificationView', view);
}

// Copy link functionality
document.addEventListener('DOMContentLoaded', function() {
    // Handle copy link buttons
    document.querySelectorAll('.copy-link').forEach(button => {
        button.addEventListener('click', function() {
            const link = this.getAttribute('data-link');
            
            // Try to use the modern clipboard API
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(link).then(() => {
                    showNotification('Link copied to clipboard!', 'success');
                    updateCopyButton(this, true);
                }).catch(() => {
                    fallbackCopyTextToClipboard(link, this);
                });
            } else {
                // Fallback for older browsers
                fallbackCopyTextToClipboard(link, this);
            }
        });
    });
    
    // Load saved view preference
    const savedView = localStorage.getItem('notificationView');
    if (savedView) {
        toggleView(savedView);
    }
    
    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add loading states for external links
    document.querySelectorAll('a[target="_blank"]').forEach(link => {
        link.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Opening...';
            
            setTimeout(() => {
                this.innerHTML = originalText;
            }, 2000);
        });
    });
});

// Fallback copy function for older browsers
function fallbackCopyTextToClipboard(text, button) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand('copy');
        if (successful) {
            showNotification('Link copied to clipboard!', 'success');
            updateCopyButton(button, true);
        } else {
            showNotification('Failed to copy link. Please copy manually.', 'error');
        }
    } catch (err) {
        showNotification('Copy not supported. Please copy manually.', 'warning');
    }
    
    document.body.removeChild(textArea);
}

// Update copy button appearance
function updateCopyButton(button, success) {
    const originalContent = button.innerHTML;
    
    if (success) {
        button.innerHTML = '<i class="bi bi-check me-1"></i>Copied!';
        button.classList.add('btn-success');
        button.classList.remove('btn-outline-primary');
    }
    
    setTimeout(() => {
        button.innerHTML = originalContent;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-primary');
    }, 2000);
}

// Show notification function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Search functionality enhancement
function enhanceSearch() {
    const searchInput = document.getElementById('notificationSearch');
    const dateFilter = document.getElementById('dateFilter');
    
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            if (this.value.length > 2 || this.value.length === 0) {
                highlightSearchTerms(this.value);
            }
        }, 300));
    }
}

// Debounce function for search
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Highlight search terms
function highlightSearchTerms(searchTerm) {
    const titles = document.querySelectorAll('.notification-title');
    
    titles.forEach(title => {
        const originalText = title.textContent;
        if (searchTerm && searchTerm.length > 0) {
            const highlightedText = originalText.replace(
                new RegExp(searchTerm, 'gi'),
                '<mark>$&</mark>'
            );
            title.innerHTML = highlightedText;
        } else {
            title.textContent = originalText;
        }
    });
}

// Initialize enhanced features
document.addEventListener('DOMContentLoaded', function() {
    enhanceSearch();
});

// Print functionality
function printPage() {
    window.print();
}
</script>

    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
