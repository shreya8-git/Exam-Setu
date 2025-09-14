<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

$page_title = 'Current Affairs';

// Get filter parameters
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$importance = isset($_GET['importance']) ? sanitizeInput($_GET['importance']) : '';
$date_filter = isset($_GET['date']) ? sanitizeInput($_GET['date']) : '';

// Build query for current affairs
$pdo = getDBConnection();
$where_conditions = [];
$params = [];

if (!empty($category)) {
    $where_conditions[] = "category = ?";
    $params[] = $category;
}

if (!empty($importance)) {
    $where_conditions[] = "importance = ?";
    $params[] = $importance;
}

if (!empty($date_filter)) {
    if ($date_filter === 'today') {
        $where_conditions[] = "date = CURDATE()";
    } elseif ($date_filter === 'week') {
        $where_conditions[] = "date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
    } elseif ($date_filter === 'month') {
        $where_conditions[] = "date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    }
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "SELECT * FROM current_affairs $where_clause ORDER BY date DESC, importance DESC, created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$current_affairs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories and importance levels for filter
$stmt = $pdo->query("SELECT DISTINCT category FROM current_affairs ORDER BY category");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

$stmt = $pdo->query("SELECT DISTINCT importance FROM current_affairs ORDER BY importance");
$importance_levels = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get featured current affairs
$stmt = $pdo->query("SELECT * FROM current_affairs WHERE is_featured = 1 ORDER BY date DESC LIMIT 5");
$featured_affairs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Stay updated with the latest current affairs for UPSC Civil Services and Karnataka Administrative Services (KAS) preparation. Real-time news, developments, and analysis.">
    
    <?php include 'includes/head.php'; ?>
    <style>
        .current-affairs-card {
            border-left: 4px solid #007bff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .current-affairs-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .importance-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .importance-High { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .importance-Medium { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .importance-Low { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .category-badge {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }
        .category-National { background: #e3f2fd; color: #0d47a1; }
        .category-International { background: #f3e5f5; color: #4a148c; }
        .category-Karnataka { background: #e8f5e8; color: #1b5e20; }
        .category-UPSC { background: #fff3e0; color: #e65100; }
        .category-KAS { background: #fce4ec; color: #880e4f; }
        .category-Other { background: #f1f8e9; color: #33691e; }
        .featured-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .news-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
        }
        .source-link {
            color: #6c757d;
            text-decoration: none;
            font-size: 14px;
        }
        .source-link:hover {
            color: #007bff;
        }
        .date-badge {
            background: #e9ecef;
            color: #495057;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary mb-3">
                <i class="bi bi-newspaper me-3"></i>Current Affairs
            </h1>
            <p class="lead text-muted">Stay updated with the latest developments for UPSC Civil Services and Karnataka Administrative Services (KAS) preparation</p>
        </div>

        <!-- Featured Current Affairs -->
        <?php if (!empty($featured_affairs)): ?>
            <div class="featured-section">
                <h3 class="mb-4">
                    <i class="bi bi-star-fill me-2"></i>Featured Updates
                </h3>
                <div class="row">
                    <?php foreach ($featured_affairs as $affair): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-transparent border-light text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="category-badge category-<?php echo $affair['category']; ?>">
                                            <?php echo $affair['category']; ?>
                                        </span>
                                        <span class="importance-badge importance-<?php echo $affair['importance']; ?>">
                                            <?php echo $affair['importance']; ?>
                                        </span>
                                    </div>
                                    <h6 class="card-title"><?php echo htmlspecialchars($affair['title']); ?></h6>
                                    <p class="card-text small"><?php echo htmlspecialchars(substr($affair['summary'], 0, 120)); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="date-badge"><?php echo formatDate($affair['date']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="current-affairs.php" class="row g-3">
                    <div class="col-md-3">
                        <label for="categoryFilter" class="form-label">
                            <i class="bi bi-tags me-1"></i>Category
                        </label>
                        <select class="form-select" id="categoryFilter" name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" 
                                        <?php echo $category === $cat ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="importanceFilter" class="form-label">
                            <i class="bi bi-exclamation-triangle me-1"></i>Importance
                        </label>
                        <select class="form-select" id="importanceFilter" name="importance">
                            <option value="">All Levels</option>
                            <?php foreach ($importance_levels as $imp): ?>
                                <option value="<?php echo htmlspecialchars($imp); ?>" 
                                        <?php echo $importance === $imp ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($imp); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="dateFilter" class="form-label">
                            <i class="bi bi-calendar me-1"></i>Time Period
                        </label>
                        <select class="form-select" id="dateFilter" name="date">
                            <option value="">All Time</option>
                            <option value="today" <?php echo $date_filter === 'today' ? 'selected' : ''; ?>>Today</option>
                            <option value="week" <?php echo $date_filter === 'week' ? 'selected' : ''; ?>>This Week</option>
                            <option value="month" <?php echo $date_filter === 'month' ? 'selected' : ''; ?>>This Month</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Summary -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">
                <i class="bi bi-list-ul me-2"></i>Current Affairs
                <span class="badge bg-primary ms-2"><?php echo count($current_affairs); ?></span>
            </h4>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print
                </button>
                <a href="current-affairs.php" class="btn btn-primary">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </div>

        <?php if (!empty($current_affairs)): ?>
            <!-- Current Affairs List -->
            <div class="row">
                <?php foreach ($current_affairs as $affair): ?>
                    <div class="col-lg-6 mb-4">
                        <div class="card current-affairs-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="category-badge category-<?php echo $affair['category']; ?>">
                                        <?php echo $affair['category']; ?>
                                    </span>
                                    <span class="importance-badge importance-<?php echo $affair['importance']; ?>">
                                        <?php echo $affair['importance']; ?>
                                    </span>
                                </div>
                                
                                <h5 class="card-title"><?php echo htmlspecialchars($affair['title']); ?></h5>
                                
                                <div class="news-summary">
                                    <p class="card-text mb-0"><?php echo htmlspecialchars($affair['summary']); ?></p>
                                </div>
                                
                                <?php if ($affair['full_content']): ?>
                                    <div class="mb-3">
                                        <strong>Full Content:</strong>
                                        <p class="small text-muted"><?php echo htmlspecialchars(substr($affair['full_content'], 0, 200)); ?>...</p>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="date-badge">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?php echo formatDate($affair['date']); ?>
                                    </span>
                                    <?php if ($affair['source']): ?>
                                        <small class="text-muted">
                                            Source: <?php echo htmlspecialchars($affair['source']); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <?php if ($affair['source_link']): ?>
                                        <a href="<?php echo htmlspecialchars($affair['source_link']); ?>" class="btn btn-outline-secondary btn-sm" target="_blank">
                                            <i class="bi bi-link-45deg me-1"></i>Source
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination or Load More -->
            <div class="text-center mt-4">
                <button class="btn btn-outline-primary btn-lg">
                    <i class="bi bi-arrow-down me-2"></i>Load More News
                </button>
            </div>

        <?php else: ?>
            <!-- No Current Affairs Found -->
            <div class="text-center py-5">
                <i class="bi bi-newspaper display-1 text-muted mb-4"></i>
                <h3 class="text-muted">No Current Affairs Found</h3>
                <p class="text-muted">Try adjusting your filters or check back later for updates.</p>
                <a href="current-affairs.php" class="btn btn-primary">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Filters
                </a>
            </div>
        <?php endif; ?>

        <!-- Quick Links Section -->
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-question-circle display-4 text-primary mb-3"></i>
                        <h5 class="card-title">Practice Quiz</h5>
                        <p class="card-text">Test your knowledge with current affairs quiz questions.</p>
                        <a href="quiz.php" class="btn btn-primary">Start Quiz</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-book display-4 text-success mb-3"></i>
                        <h5 class="card-title">Study Resources</h5>
                        <p class="card-text">Access comprehensive study materials and guides.</p>
                        <a href="resources.php" class="btn btn-success">Browse Resources</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Auto-refresh current affairs every 30 minutes
        setInterval(function() {
            // You can implement AJAX refresh here for real-time updates
            console.log('Checking for new current affairs...');
        }, 30 * 60 * 1000);

        // Add smooth scrolling for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
