<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

$page_title = 'Exams';

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

// Build query
$pdo = getDBConnection();
$where_conditions = [];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(name LIKE ? OR eligibility LIKE ? OR pattern LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if (!empty($category)) {
    $where_conditions[] = "c.name = ?";
    $params[] = $category;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "SELECT e.*, c.name as category_name FROM exams e 
          JOIN categories c ON e.category_id = c.id 
          $where_clause ORDER BY e.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$stmt = $pdo->query("SELECT DISTINCT c.name as category FROM exams e 
                     JOIN categories c ON e.category_id = c.id 
                     ORDER BY c.name");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Browse and search through all available government examinations including UPSC, SSC, Banking, Railways, Defence, Teaching, and State PSC exams.">
    
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <div class="mb-3 mb-md-0">
                <h1 class="h2 mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Government Exams
                </h1>
                <p class="text-muted mb-0">Browse and search through all available government examinations</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print
                </button>
                <a href="exams.php" class="btn btn-primary">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </div>

<!-- Search and Filter Section -->
<div class="search-box">
    <form method="GET" action="exams.php" class="row g-3">
        <div class="col-md-6">
            <label for="examSearch" class="form-label">
                <i class="bi bi-search me-1"></i>Search Exams
            </label>
            <input type="text" class="form-control" id="examSearch" name="search" 
                   placeholder="Search by exam name, eligibility, or pattern..." 
                   value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-4">
            <label for="categoryFilter" class="form-label">
                <i class="bi bi-funnel me-1"></i>Category Filter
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
        <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>Search
            </button>
        </div>
    </form>
</div>

        <!-- Results Summary -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <p class="mb-0 mb-2 mb-md-0">
                <strong><?php echo count($exams); ?></strong> exam(s) found
                <?php if (!empty($search) || !empty($category)): ?>
                    for your search criteria
                <?php endif; ?>
            </p>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-outline-secondary btn-sm" onclick="toggleView('grid')">
                    <i class="bi bi-grid me-1"></i>Grid
                </button>
                <button class="btn btn-outline-secondary btn-sm" onclick="toggleView('list')">
                    <i class="bi bi-list me-1"></i>List
                </button>
            </div>
        </div>

<!-- Exams Grid View -->
<div id="gridView" class="row">
    <?php if (empty($exams)): ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle me-2"></i>
                No exams found matching your criteria. Try adjusting your search or filter options.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($exams as $exam): ?>
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card exam-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="category-badge category-<?php echo strtolower(str_replace(' ', '-', $exam['category'])); ?>">
                                <?php echo htmlspecialchars($exam['category']); ?>
                            </span>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <?php if ($exam['official_website']): ?>
                                        <li><a class="dropdown-item" href="<?php echo htmlspecialchars($exam['official_website']); ?>" target="_blank">
                                            <i class="bi bi-eye me-2"></i>View Details
                                        </a></li>
                                    <?php else: ?>
                                        <li><a class="dropdown-item" href="exam-details.php?id=<?php echo $exam['id']; ?>">
                                            <i class="bi bi-eye me-2"></i>View Details
                                        </a></li>
                                    <?php endif; ?>
                                    <?php if (!empty($exam['syllabus_link'])): ?>
                                        <?php if (filter_var($exam['syllabus_link'], FILTER_VALIDATE_URL)): ?>
                                            <li><a class="dropdown-item" href="<?php echo htmlspecialchars($exam['syllabus_link']); ?>" target="_blank">
                                                <i class="bi bi-globe me-2"></i>View on Official Website
                                            </a></li>
                                        <?php else: ?>
                                            <li><a class="dropdown-item" href="<?php echo htmlspecialchars($exam['syllabus_link']); ?>" target="_blank">
                                                <i class="bi bi-download me-2"></i>Download Syllabus
                                            </a></li>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="question-papers.php?exam_id=<?php echo $exam['id']; ?>">
                                        <i class="bi bi-file-pdf me-2"></i>Question Papers
                                    </a></li>
                                </ul>
                            </div>
                        </div>
                        
                        <h5 class="card-title exam-name mb-3"><?php echo htmlspecialchars($exam['name']); ?></h5>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                Added: <?php echo date('M d, Y', strtotime($exam['created_at'])); ?>
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="text-primary">Eligibility:</strong>
                            <p class="small mb-2"><?php echo htmlspecialchars(substr($exam['eligibility'], 0, 150)); ?>...</p>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="text-primary">Exam Pattern:</strong>
                            <p class="small mb-2"><?php echo htmlspecialchars(substr($exam['pattern'], 0, 150)); ?>...</p>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="text-primary">Important Dates:</strong>
                            <p class="small mb-0"><?php echo htmlspecialchars($exam['dates']); ?></p>
                        </div>
                        
                                                 <div class="d-flex justify-content-between align-items-center flex-wrap">
                             <?php if ($exam['official_website']): ?>
                                 <a href="<?php echo htmlspecialchars($exam['official_website']); ?>" class="btn btn-primary btn-sm" target="_blank">
                                     <i class="bi bi-eye me-1"></i>View Details
                                 </a>
                             <?php else: ?>
                                 <a href="exam-details.php?id=<?php echo $exam['id']; ?>" class="btn btn-primary btn-sm">
                                     <i class="bi bi-eye me-1"></i>View Details
                                 </a>
                             <?php endif; ?>
                             <div class="d-flex gap-1 flex-wrap">
                                 <?php if (!empty($exam['syllabus_link'])): ?>
                                     <?php if (filter_var($exam['syllabus_link'], FILTER_VALIDATE_URL)): ?>
                                         <a href="<?php echo htmlspecialchars($exam['syllabus_link']); ?>" class="btn btn-outline-success btn-sm" target="_blank" 
                                            data-bs-toggle="tooltip" title="View on Official Website">
                                             <i class="bi bi-globe"></i>
                                         </a>
                                     <?php else: ?>
                                         <a href="<?php echo htmlspecialchars($exam['syllabus_link']); ?>" class="btn btn-outline-success btn-sm" target="_blank" 
                                            data-bs-toggle="tooltip" title="Download Syllabus">
                                             <i class="bi bi-link-45deg"></i>
                                         </a>
                                     <?php endif; ?>
                                 <?php endif; ?>
                                 <a href="question-papers.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-outline-info btn-sm"
                                    data-bs-toggle="tooltip" title="View Question Papers">
                                     <i class="bi bi-file-pdf"></i>
                                 </a>
                             </div>
                         </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Exams List View (Hidden by default) -->
<div id="listView" class="d-none">
    <?php if (empty($exams)): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>
            No exams found matching your criteria. Try adjusting your search or filter options.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Exam Name</th>
                        <th>Category</th>
                        <th>Eligibility</th>
                        <th>Important Dates</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exams as $exam): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($exam['name']); ?></strong>
                                <br>
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>
                                    Added: <?php echo date('M d, Y', strtotime($exam['created_at'])); ?>
                                </small>
                            </td>
                            <td>
                                <span class="category-badge category-<?php echo strtolower(str_replace(' ', '-', $exam['category'])); ?>">
                                    <?php echo htmlspecialchars($exam['category']); ?>
                                </span>
                            </td>
                            <td>
                                <small><?php echo htmlspecialchars(substr($exam['eligibility'], 0, 100)); ?>...</small>
                            </td>
                            <td>
                                <small><?php echo htmlspecialchars($exam['dates']); ?></small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <?php if ($exam['official_website']): ?>
                                        <a href="<?php echo htmlspecialchars($exam['official_website']); ?>" class="btn btn-primary" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="exam-details.php?id=<?php echo $exam['id']; ?>" class="btn btn-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!empty($exam['syllabus_link'])): ?>
                                        <?php if (filter_var($exam['syllabus_link'], FILTER_VALIDATE_URL)): ?>
                                            <a href="<?php echo htmlspecialchars($exam['syllabus_link']); ?>" class="btn btn-success" target="_blank">
                                                <i class="bi bi-globe"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo htmlspecialchars($exam['syllabus_link']); ?>" class="btn btn-success" target="_blank">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <a href="question-papers.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-info">
                                        <i class="bi bi-file-pdf"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Category Quick Links -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Browse by Category
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($categories as $cat): ?>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="exams.php?category=<?php echo urlencode($cat); ?>" 
                               class="btn btn-outline-primary w-100 text-start">
                                <i class="bi bi-arrow-right me-2"></i>
                                <?php echo htmlspecialchars($cat); ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleView(view) {
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');
    
    if (view === 'grid') {
        gridView.classList.remove('d-none');
        listView.classList.add('d-none');
    } else {
        gridView.classList.add('d-none');
        listView.classList.remove('d-none');
    }
}
</script>

    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
