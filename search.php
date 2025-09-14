<?php
require_once 'includes/config.php';

$search_query = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
$search_type = isset($_GET['type']) ? sanitizeInput($_GET['type']) : 'all';

$page_title = 'Search Results';

if (empty($search_query)) {
    redirect('index.php');
}

$pdo = getDBConnection();
$results = [];

// Search in exams
if ($search_type === 'all' || $search_type === 'exams') {
    $stmt = $pdo->prepare("
        SELECT * FROM exams 
        WHERE name LIKE ? OR description LIKE ? OR category LIKE ? OR eligibility LIKE ? OR pattern LIKE ?
        ORDER BY exam_date ASC
    ");
    $search_term = "%$search_query%";
    $stmt->execute([$search_term, $search_term, $search_term, $search_term, $search_term]);
    $results['exams'] = $stmt->fetchAll();
}

// Search in question papers
if ($search_type === 'all' || $search_type === 'papers') {
    $stmt = $pdo->prepare("
        SELECT qp.*, e.name as exam_name, e.category 
        FROM question_papers qp 
        JOIN exams e ON qp.exam_id = e.id 
        WHERE e.name LIKE ? OR qp.file_name LIKE ? OR e.category LIKE ?
        ORDER BY qp.year DESC
    ");
    $search_term = "%$search_query%";
    $stmt->execute([$search_term, $search_term, $search_term]);
    $results['papers'] = $stmt->fetchAll();
}

// Search in notifications
if ($search_type === 'all' || $search_type === 'notifications') {
    $stmt = $pdo->prepare("
        SELECT * FROM notifications 
        WHERE (title LIKE ? OR content LIKE ?) AND status = 'active'
        ORDER BY notification_date DESC
    ");
    $search_term = "%$search_query%";
    $stmt->execute([$search_term, $search_term]);
    $results['notifications'] = $stmt->fetchAll();
}

// Count total results
$total_results = 0;
foreach ($results as $type => $type_results) {
    $total_results += count($type_results);
}

include 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Search Results</h1>
    </div>
</div>

<!-- Search Form -->
<div class="row mb-4">
    <div class="col-lg-8">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" name="q" 
                       placeholder="Search..." value="<?php echo htmlspecialchars($search_query); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="all" <?php echo $search_type === 'all' ? 'selected' : ''; ?>>All</option>
                    <option value="exams" <?php echo $search_type === 'exams' ? 'selected' : ''; ?>>Exams</option>
                    <option value="papers" <?php echo $search_type === 'papers' ? 'selected' : ''; ?>>Question Papers</option>
                    <option value="notifications" <?php echo $search_type === 'notifications' ? 'selected' : ''; ?>>Notifications</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Search
                </button>
            </div>
        </form>
    </div>
    <div class="col-lg-4 text-end">
        <span class="text-muted"><?php echo $total_results; ?> result(s) found for "<?php echo htmlspecialchars($search_query); ?>"</span>
    </div>
</div>

<?php if ($total_results === 0): ?>
<div class="row">
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-search fa-2x mb-3"></i>
            <h5>No results found</h5>
            <p>Try different keywords or browse our categories:</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="exams.php" class="btn btn-outline-primary">Browse Exams</a>
                <a href="papers.php" class="btn btn-outline-success">Question Papers</a>
                <a href="notifications.php" class="btn btn-outline-warning">Notifications</a>
            </div>
        </div>
    </div>
</div>
<?php else: ?>

<!-- Search Results -->
<?php if (isset($results['exams']) && !empty($results['exams'])): ?>
<section class="mb-5">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">
                <i class="fas fa-book text-primary me-2"></i>
                Exams (<?php echo count($results['exams']); ?>)
            </h3>
        </div>
    </div>
    <div class="row">
        <?php foreach ($results['exams'] as $exam): ?>
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="badge badge-<?php echo $exam['status']; ?>"><?php echo ucfirst($exam['status']); ?></span>
                    <small class="text-white"><?php echo formatDate($exam['exam_date']); ?></small>
                </div>
                <div class="card-body">
                    <h6 class="card-title"><?php echo htmlspecialchars($exam['name']); ?></h6>
                    <p class="text-muted mb-2"><?php echo htmlspecialchars($exam['category']); ?></p>
                    <p class="card-text"><?php echo substr(htmlspecialchars($exam['description']), 0, 100); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Last Date: <?php echo formatDate($exam['last_date']); ?></small>
                        <?php if ($exam['official_website']): ?>
                            <a href="<?php echo htmlspecialchars($exam['official_website']); ?>" class="btn btn-sm btn-primary" target="_blank">
                                View Details
                            </a>
                        <?php else: ?>
                            <a href="exam-details.php?id=<?php echo $exam['id']; ?>" class="btn btn-sm btn-primary">
                                View Details
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if (isset($results['papers']) && !empty($results['papers'])): ?>
<section class="mb-5">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">
                <i class="fas fa-file-pdf text-success me-2"></i>
                Question Papers (<?php echo count($results['papers']); ?>)
            </h3>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Exam Name</th>
                                    <th>Category</th>
                                    <th>Year</th>
                                    <th>File Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results['papers'] as $paper): ?>
                                <tr>
                                    <td>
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
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($paper['category']); ?></span></td>
                                    <td><strong><?php echo $paper['year']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($paper['file_name']); ?></td>
                                    <td>
                                        <a href="<?php echo htmlspecialchars($paper['file_path']); ?>" 
                                           class="btn btn-sm btn-success" target="_blank">
                                            <i class="fas fa-download"></i>
                                        </a>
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
</section>
<?php endif; ?>

<?php if (isset($results['notifications']) && !empty($results['notifications'])): ?>
<section class="mb-5">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-3">
                <i class="fas fa-bell text-warning me-2"></i>
                Notifications (<?php echo count($results['notifications']); ?>)
            </h3>
        </div>
    </div>
    <div class="row">
        <?php foreach ($results['notifications'] as $notification): ?>
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="card-title">
                                <i class="fas fa-bell text-primary me-2"></i>
                                <?php echo htmlspecialchars($notification['title']); ?>
                            </h6>
                            <p class="card-text text-muted">
                                <?php echo htmlspecialchars($notification['content']); ?>
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?php echo formatDate($notification['notification_date']); ?>
                            </small>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <?php if ($notification['link']): ?>
                            <a href="<?php echo htmlspecialchars($notification['link']); ?>" 
                               class="btn btn-sm btn-outline-primary" target="_blank">
                                <i class="fas fa-external-link-alt me-1"></i>Read More
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>

<!-- Search Suggestions -->
<?php if ($total_results > 0): ?>
<section class="mt-5">
    <div class="row">
        <div class="col-12">
            <h4 class="mb-3">Related Searches</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2">
                <?php
                $suggestions = [
                    'UPSC', 'SSC', 'Banking', 'Railway', 'Defence', 'Teaching',
                    '2024', '2023', 'Question Paper', 'Syllabus', 'Notification'
                ];
                
                foreach ($suggestions as $suggestion):
                    if (stripos($suggestion, $search_query) !== false || stripos($search_query, $suggestion) !== false):
                ?>
                <a href="search.php?q=<?php echo urlencode($suggestion); ?>" 
                   class="btn btn-outline-secondary btn-sm">
                    <?php echo htmlspecialchars($suggestion); ?>
                </a>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Back to Top Button -->
<button id="backToTop" class="btn btn-primary position-fixed bottom-0 end-0 m-3" style="display: none; z-index: 1000;">
    <i class="fas fa-arrow-up"></i>
</button>

<?php include 'includes/footer.php'; ?>
