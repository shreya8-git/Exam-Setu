<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

$pdo = getDBConnection();

// Get filter parameters
$category_filter = $_GET['category'] ?? '';
$exam_filter = (int)($_GET['exam'] ?? 0);
$free_only = isset($_GET['free']) && $_GET['free'] === '1';

// Build query for resources
$where_conditions = [];
$params = [];

// Always restrict to YouTube links only
$where_conditions[] = "(r.external_link LIKE ? OR r.external_link LIKE ?)";
$params[] = '%youtube.com%';
$params[] = '%youtu.be%';

if ($category_filter) {
    $where_conditions[] = "r.type = ?";
    $params[] = $category_filter;
}

if ($exam_filter > 0) {
    $where_conditions[] = "r.exam_id = ?";
    $params[] = $exam_filter;
}

// Note: is_free column doesn't exist, so we'll skip this filter for now
// if ($free_only) {
//     $where_conditions[] = "r.is_free = 1";
// }

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get resources
$query = "SELECT r.*, e.name as exam_name, e.category as exam_category 
          FROM resources r 
          LEFT JOIN exams e ON r.exam_id = e.id 
          $where_clause 
          ORDER BY r.type, r.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build available types from filtered dataset
$typesSet = [];
foreach ($resources as $res) {
    if (!empty($res['type'])) {
        $typesSet[$res['type']] = true;
    }
}
$categories = array_keys($typesSet);
sort($categories);

// Get all exams for filter
$stmt = $pdo->query("SELECT id, name, category FROM exams ORDER BY name");
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Stats based on filtered dataset (YouTube only)
$total_resources = count($resources);
$free_resources = $total_resources; // all YouTube links considered free
$examIds = [];
foreach ($resources as $res) {
    if (!empty($res['exam_id'])) {
        $examIds[$res['exam_id']] = true;
    }
}
$exams_covered = count($examIds);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Resources - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Access comprehensive study materials, mock tests, previous papers, and online resources for government exam preparation.">
    
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <h1 class="h2 mb-3">
                    <i class="bi bi-book me-2"></i>Study Resources
                </h1>
                <p class="lead text-muted">
                    Access comprehensive study materials, mock tests, previous papers, and online resources 
                    to ace your government exam preparation.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-grid gap-2 d-md-block">
                    <a href="exams.php" class="btn btn-outline-primary">
                        <i class="bi bi-mortarboard me-2"></i>Browse Exams
                    </a>
                    <a href="question-papers.php" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Question Papers
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <div class="display-6"><?php echo $total_resources; ?></div>
                        <div class="small">Total Resources</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <div class="display-6"><?php echo $free_resources; ?></div>
                        <div class="small">Free Resources</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <div class="display-6"><?php echo $exams_covered; ?></div>
                        <div class="small">Exams Covered</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <div class="display-6"><?php echo count($categories); ?></div>
                        <div class="small">Resource Types</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-funnel me-2"></i>Filter Resources
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="category" class="form-label">Resource Type</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">All Types</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category); ?>" 
                                        <?php echo $category_filter === $category ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="exam" class="form-label">Specific Exam</label>
                        <select class="form-select" id="exam" name="exam">
                            <option value="">All Exams</option>
                            <?php foreach ($exams as $exam): ?>
                                <option value="<?php echo $exam['id']; ?>" 
                                        <?php echo $exam_filter == $exam['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($exam['name']); ?> 
                                    (<?php echo $exam['category']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Price</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="free" name="free" value="1" 
                                   <?php echo $free_only ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="free">
                                Free Resources Only
                            </label>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-2"></i>Apply Filters
                            </button>
                        </div>
                    </div>
                </form>
                
                <?php if ($category_filter || $exam_filter || $free_only): ?>
                    <div class="mt-3">
                        <a href="resources.php" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-circle me-2"></i>Clear Filters
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Resources Grid -->
        <?php if (empty($resources)): ?>
            <div class="text-center py-5">
                <i class="bi bi-book fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">No resources found</h5>
                <p class="text-muted">Try adjusting your filters or check back later for new resources.</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($resources as $resource): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                                                 <span class="badge bg-primary"><?php echo htmlspecialchars($resource['type']); ?></span>
                                 <span class="badge bg-success">Free</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($resource['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($resource['description']); ?></p>
                                
                                <?php if ($resource['exam_name']): ?>
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="bi bi-mortarboard me-1"></i>
                                            <strong>Exam:</strong> <?php echo htmlspecialchars($resource['exam_name']); ?>
                                            <span class="badge bg-secondary ms-1"><?php echo htmlspecialchars($resource['exam_category']); ?></span>
                                        </small>
                                    </div>
                                <?php endif; ?>
                                
                                                                 <div class="d-grid">
                                     <?php if (!empty($resource['external_link'])): ?>
                                         <a href="<?php echo htmlspecialchars($resource['external_link']); ?>" 
                                            target="_blank" class="btn btn-outline-primary">
                                             <i class="bi bi-link-45deg me-2"></i>Access Resource
                                         </a>
                                     <?php elseif (!empty($resource['file_path'])): ?>
                                         <a href="<?php echo htmlspecialchars($resource['file_path']); ?>" 
                                            target="_blank" class="btn btn-outline-primary">
                                             <i class="bi bi-download me-2"></i>Download Resource
                                         </a>
                                     <?php else: ?>
                                         <span class="btn btn-outline-secondary disabled">
                                             <i class="bi bi-exclamation-triangle me-2"></i>No Link Available
                                         </span>
                                     <?php endif; ?>
                                 </div>
                            </div>
                            <div class="card-footer text-muted">
                                <small>
                                    <i class="bi bi-clock me-1"></i>
                                    Added <?php echo getTimeAgo($resource['created_at']); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Resource Categories Info -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>About Resource Categories
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <h6 class="text-primary">Study Material</h6>
                                <p class="small text-muted">Comprehensive notes, guides, and study materials for exam preparation.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 class="text-success">Mock Tests</h6>
                                <p class="small text-muted">Practice tests and mock exams to assess your preparation level.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 class="text-info">Previous Papers</h6>
                                <p class="small text-muted">Previous year question papers with solutions and explanations.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 class="text-warning">Books</h6>
                                <p class="small text-muted">Recommended books and reference materials for various subjects.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 class="text-danger">Online Courses</h6>
                                <p class="small text-muted">Structured online courses and video lectures for exam preparation.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6 class="text-secondary">Other</h6>
                                <p class="small text-muted">Additional resources like apps, tools, and miscellaneous study aids.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Auto-submit form when filters change
        document.getElementById('category').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('exam').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('free').addEventListener('change', function() {
            this.form.submit();
        });
    </script>
</body>
</html>
