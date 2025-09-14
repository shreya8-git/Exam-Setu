<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

$page_title = 'Question Papers';

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$exam_id = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;
$year = isset($_GET['year']) ? (int)$_GET['year'] : 0;

// Build query
$pdo = getDBConnection();
$where_conditions = [];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "e.name LIKE ?";
    $params[] = "%$search%";
}

if ($exam_id > 0) {
    $where_conditions[] = "qp.exam_id = ?";
    $params[] = $exam_id;
}

if ($year > 0) {
    $where_conditions[] = "qp.year = ?";
    $params[] = $year;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "SELECT qp.*, e.name as exam_name, e.category 
          FROM question_papers qp 
          JOIN exams e ON qp.exam_id = e.id 
          $where_clause 
          ORDER BY qp.year DESC, e.name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$question_papers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get exams for filter
$stmt = $pdo->query("SELECT id, name FROM exams ORDER BY name");
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get years for filter
$stmt = $pdo->query("SELECT DISTINCT year FROM question_papers ORDER BY year DESC");
$years = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question Papers - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Download previous year question papers for government examinations including UPSC, SSC, Banking, Railways, Defence, Teaching, and State PSC exams.">
    
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-0">
            <i class="bi bi-file-pdf me-2"></i>
            Question Papers
        </h1>
        <p class="text-muted mb-0">Download previous year question papers for government examinations</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Print
        </button>
        <a href="question-papers.php" class="btn btn-primary">
            <i class="bi bi-arrow-clockwise me-1"></i>Reset
        </a>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="search-box">
    <form method="GET" action="question-papers.php" class="row g-3">
        <div class="col-md-4">
            <label for="paperSearch" class="form-label">
                <i class="bi bi-search me-1"></i>Search Papers
            </label>
            <input type="text" class="form-control" id="paperSearch" name="search" 
                   placeholder="Search by exam name..." 
                   value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-3">
            <label for="examFilter" class="form-label">
                <i class="bi bi-funnel me-1"></i>Exam Filter
            </label>
            <select class="form-select" id="examFilter" name="exam_id">
                <option value="">All Exams</option>
                <?php foreach ($exams as $exam): ?>
                    <option value="<?php echo $exam['id']; ?>" 
                            <?php echo $exam_id == $exam['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($exam['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="yearFilter" class="form-label">
                <i class="bi bi-calendar me-1"></i>Year Filter
            </label>
            <select class="form-select" id="yearFilter" name="year">
                <option value="">All Years</option>
                <?php foreach ($years as $yr): ?>
                    <option value="<?php echo $yr; ?>" 
                            <?php echo $year == $yr ? 'selected' : ''; ?>>
                        <?php echo $yr; ?>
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
        <strong><?php echo count($question_papers); ?></strong> question paper(s) found
        <?php if (!empty($search) || $exam_id > 0 || $year > 0): ?>
            for your search criteria
        <?php endif; ?>
    </p>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" onclick="toggleView('grid')">
            <i class="bi bi-grid me-1"></i>Grid
        </button>
        <button class="btn btn-outline-secondary btn-sm" onclick="toggleView('list')">
            <i class="bi bi-list me-1"></i>List
        </button>
    </div>
</div>

<!-- Question Papers Grid View -->
<div id="gridView" class="row">
    <?php if (empty($question_papers)): ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle me-2"></i>
                No question papers found matching your criteria. Try adjusting your search or filter options.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($question_papers as $paper): ?>
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="category-badge category-<?php echo strtolower(str_replace(' ', '-', $paper['category'])); ?>">
                                <?php echo htmlspecialchars($paper['category']); ?>
                            </span>
                            <span class="badge bg-secondary">
                                <?php echo $paper['year']; ?>
                            </span>
                        </div>
                        
                        <h5 class="card-title exam-name mb-3"><?php echo htmlspecialchars($paper['exam_name']); ?></h5>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                Year: <?php echo $paper['year']; ?>
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-file-pdf me-1"></i>
                                Question Paper PDF
                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <?php if (!empty($paper['file_path'])): ?>
                                <?php if (filter_var($paper['file_path'], FILTER_VALIDATE_URL)): ?>
                                    <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                       class="btn btn-primary download-btn" target="_blank">
                                        <i class="bi bi-globe me-1"></i>View on Official Website
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                       class="btn btn-primary download-btn" target="_blank">
                                        <i class="bi bi-file-pdf me-1"></i>View Paper
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="#" class="btn btn-primary download-btn disabled" onclick="return false;">
                                    <i class="bi bi-file-pdf me-1"></i>Paper Not Available
                                </a>
                            <?php endif; ?>
                            <?php 
                            // Get exam details to check for official website
                            $exam_stmt = $pdo->prepare("SELECT official_website FROM exams WHERE id = ?");
                            $exam_stmt->execute([$paper['exam_id']]);
                            $exam_details = $exam_stmt->fetch();
                            
                            if ($exam_details && $exam_details['official_website']): ?>
                                <a href="<?php echo htmlspecialchars($exam_details['official_website']); ?>" class="btn btn-outline-primary btn-sm" target="_blank">
                                    <i class="bi bi-eye me-1"></i>View Exam
                                </a>
                            <?php else: ?>
                                <a href="exam-details.php?id=<?php echo $paper['exam_id']; ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>View Exam
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Question Papers List View (Hidden by default) -->
<div id="listView" class="d-none">
    <?php if (empty($question_papers)): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>
            No question papers found matching your criteria. Try adjusting your search or filter options.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Exam Name</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>File</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($question_papers as $paper): ?>
                        <tr class="paper-row">
                            <td>
                                <strong class="exam-name"><?php echo htmlspecialchars($paper['exam_name']); ?></strong>
                            </td>
                            <td>
                                <?php 
                                // Get exam category from exams table
                                $exam_stmt = $pdo->prepare("SELECT category FROM exams WHERE id = ?");
                                $exam_stmt->execute([$paper['exam_id']]);
                                $exam_details = $exam_stmt->fetch();
                                $category = $exam_details ? $exam_details['category'] : 'General';
                                ?>
                                <span class="category-badge category-<?php echo strtolower(str_replace(' ', '-', $category)); ?>">
                                    <?php echo htmlspecialchars($category); ?>
                                </span>
                            </td>
                            <td>
                                <strong class="year"><?php echo $paper['year']; ?></strong>
                            </td>
                            <td>
                                <i class="bi bi-file-pdf text-danger me-2"></i>
                                Question Paper
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <?php if (!empty($paper['file_path'])): ?>
                                        <?php if (filter_var($paper['file_path'], FILTER_VALIDATE_URL)): ?>
                                            <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                               class="btn btn-primary download-btn" target="_blank">
                                                <i class="bi bi-globe"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                               class="btn btn-primary download-btn" target="_blank">
                                                <i class="bi bi-file-pdf"></i>
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="#" class="btn btn-primary download-btn disabled" onclick="return false;">
                                            <i class="bi bi-file-pdf"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php 
                                    // Get exam details to check for official website
                                    $exam_stmt = $pdo->prepare("SELECT official_website FROM exams WHERE id = ?");
                                    $exam_stmt->execute([$paper['exam_id']]);
                                    $exam_details = $exam_stmt->fetch();
                                    
                                    if ($exam_details && $exam_details['official_website']): ?>
                                        <a href="<?php echo htmlspecialchars($exam_details['official_website']); ?>" class="btn btn-outline-primary" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="exam-details.php?id=<?php echo $paper['exam_id']; ?>" class="btn btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Download Section -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Quick Downloads by Category
                </h5>
            </div>
            <div class="card-body">
                <?php
                $stmt = $pdo->query("SELECT e.category, COUNT(qp.id) as paper_count 
                                   FROM exams e 
                                   LEFT JOIN question_papers qp ON e.id = qp.exam_id 
                                   GROUP BY e.category 
                                   ORDER BY paper_count DESC");
                $category_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                
                <div class="row">
                    <?php foreach ($category_stats as $stat): ?>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="question-papers.php?exam_id=<?php 
                                $stmt = $pdo->prepare("SELECT id FROM exams WHERE category = ? LIMIT 1");
                                $stmt->execute([$stat['category']]);
                                $first_exam = $stmt->fetch(PDO::FETCH_ASSOC);
                                echo $first_exam ? $first_exam['id'] : '';
                            ?>" class="btn btn-outline-primary w-100 text-start">
                                <i class="bi bi-arrow-right me-2"></i>
                                <?php echo htmlspecialchars($stat['category']); ?>
                                <span class="badge bg-primary ms-2"><?php echo $stat['paper_count']; ?></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Papers Section -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Recently Added Papers
                </h5>
            </div>
            <div class="card-body">
                <?php
                $stmt = $pdo->query("SELECT qp.*, e.name as exam_name, e.category 
                                   FROM question_papers qp 
                                   JOIN exams e ON qp.exam_id = e.id 
                                   ORDER BY qp.created_at DESC 
                                   LIMIT 6");
                $recent_papers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                
                <div class="row">
                    <?php foreach ($recent_papers as $paper): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="category-badge category-<?php echo strtolower(str_replace(' ', '-', $paper['category'])); ?>">
                                            <?php echo htmlspecialchars($paper['category']); ?>
                                        </span>
                                        <small class="text-muted"><?php echo $paper['year']; ?></small>
                                    </div>
                                    <h6 class="card-title"><?php echo htmlspecialchars($paper['exam_name']); ?></h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <?php if (!empty($paper['file_path'])): ?>
                                            <?php if (filter_var($paper['file_path'], FILTER_VALIDATE_URL)): ?>
                                                <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                                   class="btn btn-primary btn-sm download-btn" target="_blank">
                                                    <i class="bi bi-globe me-1"></i>View on Official Website
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                                   class="btn btn-primary btn-sm download-btn" target="_blank">
                                                    <i class="bi bi-file-pdf me-1"></i>View Paper
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <a href="#" class="btn btn-primary btn-sm download-btn disabled" onclick="return false;">
                                                <i class="bi bi-file-pdf me-1"></i>Paper Not Available
                                            </a>
                                        <?php endif; ?>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?php echo date('M d, Y', strtotime($paper['created_at'])); ?>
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
