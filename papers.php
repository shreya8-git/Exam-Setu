<?php
require_once 'includes/config.php';

$page_title = 'Question Papers';

// Get filter parameters
$exam_filter = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;
$year_filter = isset($_GET['year']) ? (int)$_GET['year'] : 0;
$search_query = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

$pdo = getDBConnection();

// Build query for question papers
$where_conditions = [];
$params = [];

if ($exam_filter) {
    $where_conditions[] = "qp.exam_id = ?";
    $params[] = $exam_filter;
}

if ($year_filter) {
    $where_conditions[] = "qp.year = ?";
    $params[] = $year_filter;
}

if ($search_query) {
    $where_conditions[] = "(e.name LIKE ? OR qp.file_name LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

$query = "SELECT qp.*, e.name as exam_name, e.category 
          FROM question_papers qp 
          JOIN exams e ON qp.exam_id = e.id 
          $where_clause 
          ORDER BY qp.year DESC, e.name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$papers = $stmt->fetchAll();

// Get exams for filter
$stmt = $pdo->prepare("SELECT id, name, category FROM exams ORDER BY name");
$stmt->execute();
$exams = $stmt->fetchAll();

// Get years for filter
$stmt = $pdo->prepare("SELECT DISTINCT year FROM question_papers ORDER BY year DESC");
$stmt->execute();
$years = $stmt->fetchAll();

// Get exam details if filtering by exam
$exam_details = null;
if ($exam_filter) {
    $stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
    $stmt->execute([$exam_filter]);
    $exam_details = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Previous Year Question Papers</h1>
    </div>
</div>

<?php if ($exam_details): ?>
<!-- Exam Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1"><?php echo htmlspecialchars($exam_details['name']); ?></h5>
                        <p class="text-muted mb-0"><?php echo htmlspecialchars($exam_details['category']); ?></p>
                    </div>
                    <?php if ($exam_details['official_website']): ?>
                        <a href="<?php echo htmlspecialchars($exam_details['official_website']); ?>" class="btn btn-outline-primary" target="_blank">
                            <i class="fas fa-eye me-1"></i>View Exam Details
                        </a>
                    <?php else: ?>
                        <a href="exam-details.php?id=<?php echo $exam_details['id']; ?>" class="btn btn-outline-primary">
                            <i class="fas fa-eye me-1"></i>View Exam Details
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Search and Filter Section -->
<div class="row mb-4">
    <div class="col-lg-10">
        <form method="GET" class="row g-3">
            <?php if ($exam_filter): ?>
            <input type="hidden" name="exam_id" value="<?php echo $exam_filter; ?>">
            <?php endif; ?>
            
            <div class="col-md-3">
                <input type="text" class="form-control" name="search" 
                       placeholder="Search papers..." value="<?php echo htmlspecialchars($search_query); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="exam_id">
                    <option value="">All Exams</option>
                    <?php foreach ($exams as $exam): ?>
                    <option value="<?php echo $exam['id']; ?>" 
                            <?php echo $exam_filter == $exam['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($exam['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="year">
                    <option value="">All Years</option>
                    <?php foreach ($years as $year): ?>
                    <option value="<?php echo $year['year']; ?>" 
                            <?php echo $year_filter == $year['year'] ? 'selected' : ''; ?>>
                        <?php echo $year['year']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search me-1"></i>Search
                </button>
                <a href="papers.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Clear
                </a>
            </div>
        </form>
    </div>
    <div class="col-lg-2 text-end">
        <span class="text-muted"><?php echo count($papers); ?> paper(s) found</span>
    </div>
</div>

<?php if (empty($papers)): ?>
<div class="row">
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h5>No question papers found</h5>
            <p>Try adjusting your search criteria or browse all available papers.</p>
            <a href="papers.php" class="btn btn-primary">View All Papers</a>
        </div>
    </div>
</div>
<?php else: ?>

<!-- Papers Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-file-pdf me-2"></i>Available Question Papers</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sortable">
                        <thead>
                            <tr>
                                <th data-sort="exam_name">Exam Name</th>
                                <th data-sort="category">Category</th>
                                <th data-sort="year">Year</th>
                                <th data-sort="file_name">File Name</th>
                                <th data-sort="file_size">Size</th>
                                <th data-sort="upload_date">Upload Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($papers as $paper): ?>
                            <tr>
                                <td data-exam_name="<?php echo htmlspecialchars($paper['exam_name']); ?>">
                                    <?php 
                                    // Get exam details to check for official website
                                    $exam_stmt = $pdo->prepare("SELECT official_website FROM exams WHERE id = ?");
                                    $exam_stmt->execute([$paper['exam_id']]);
                                    $exam_details = $exam_stmt->fetch();
                                    
                                    if ($exam_details && $exam_details['official_website']): ?>
                                        <a href="<?php echo htmlspecialchars($exam_details['official_website']); ?>" 
                                           class="text-decoration-none" target="_blank">
                                            <?php echo htmlspecialchars($paper['exam_name']); ?>
                                        </a>
                                    <?php else: ?>
                                        <a href="exam-details.php?id=<?php echo $paper['exam_id']; ?>" 
                                           class="text-decoration-none">
                                            <?php echo htmlspecialchars($paper['exam_name']); ?>
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td data-category="<?php echo htmlspecialchars($paper['category']); ?>">
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($paper['category']); ?></span>
                                </td>
                                <td data-year="<?php echo $paper['year']; ?>">
                                    <strong><?php echo $paper['year']; ?></strong>
                                </td>
                                <td data-file_name="<?php echo htmlspecialchars($paper['file_name']); ?>">
                                    <?php echo htmlspecialchars($paper['file_name']); ?>
                                </td>
                                <td data-file_size="<?php echo $paper['file_size']; ?>">
                                    <?php echo formatFileSize($paper['file_size']); ?>
                                </td>
                                <td data-upload_date="<?php echo $paper['upload_date']; ?>">
                                    <?php echo formatDate($paper['upload_date']); ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                           class="btn btn-sm btn-success" target="_blank" 
                                           data-bs-toggle="tooltip" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <?php 
                                        // Get exam details to check for official website
                                        $exam_stmt = $pdo->prepare("SELECT official_website FROM exams WHERE id = ?");
                                        $exam_stmt->execute([$paper['exam_id']]);
                                        $exam_details = $exam_stmt->fetch();
                                        
                                        if ($exam_details && $exam_details['official_website']): ?>
                                            <a href="<?php echo htmlspecialchars($exam_details['official_website']); ?>" 
                                               class="btn btn-sm btn-outline-primary" 
                                               data-bs-toggle="tooltip" title="View Exam Details" target="_blank">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="exam-details.php?id=<?php echo $paper['exam_id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" 
                                               data-bs-toggle="tooltip" title="View Exam Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Download All Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-download me-2"></i>Bulk Download</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Download by Category</h6>
                        <?php
                        $categories = [];
                        foreach ($papers as $paper) {
                            $categories[$paper['category']] = ($categories[$paper['category']] ?? 0) + 1;
                        }
                        foreach ($categories as $category => $count):
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?php echo htmlspecialchars($category); ?> (<?php echo $count; ?> papers)</span>
                            <a href="papers.php?category=<?php echo urlencode($category); ?>" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Download All
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-md-6">
                        <h6>Download by Year</h6>
                        <?php
                        $years = [];
                        foreach ($papers as $paper) {
                            $years[$paper['year']] = ($years[$paper['year']] ?? 0) + 1;
                        }
                        krsort($years);
                        foreach ($years as $year => $count):
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?php echo $year; ?> (<?php echo $count; ?> papers)</span>
                            <a href="papers.php?year=<?php echo $year; ?>" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Download All
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<!-- Popular Exams Section -->
<section class="mt-5">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">Popular Exams</h3>
        </div>
    </div>
    <div class="row">
        <?php
        // Get exams with most papers
        $stmt = $pdo->prepare("
            SELECT e.id, e.name, e.category, COUNT(qp.id) as paper_count 
            FROM exams e 
            LEFT JOIN question_papers qp ON e.id = qp.exam_id 
            GROUP BY e.id 
            HAVING paper_count > 0 
            ORDER BY paper_count DESC 
            LIMIT 6
        ");
        $stmt->execute();
        $popular_exams = $stmt->fetchAll();
        
        foreach ($popular_exams as $exam):
        ?>
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-title"><?php echo htmlspecialchars($exam['name']); ?></h6>
                    <p class="text-muted mb-2"><?php echo htmlspecialchars($exam['category']); ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-primary"><?php echo $exam['paper_count']; ?> papers</span>
                        <a href="papers.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-sm btn-outline-primary">
                            View Papers
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Back to Top Button -->
<button id="backToTop" class="btn btn-primary position-fixed bottom-0 end-0 m-3" style="display: none; z-index: 1000;">
    <i class="fas fa-arrow-up"></i>
</button>

<?php include 'includes/footer.php'; ?>
