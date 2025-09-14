<?php
require_once 'includes/config.php';

$pdo = getDBConnection();

// Get exam ID from URL
$exam_id = (int)($_GET['id'] ?? 0);
if ($exam_id <= 0) {
    redirect('exams.php');
}

// Get exam data
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exam) {
    redirect('exams.php');
}

// Get question papers for this exam
$stmt = $pdo->prepare("SELECT * FROM question_papers WHERE exam_id = ? ORDER BY year DESC");
$stmt->execute([$exam_id]);
$question_papers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get resources for this exam (commented out until resources table is created)
// $stmt = $pdo->prepare("SELECT * FROM resources WHERE exam_id = ? ORDER BY created_at DESC");
// $stmt->execute([$exam_id]);
// $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
$resources = []; // Empty array for now

// Get related exams (same category)
$stmt = $pdo->prepare("SELECT id, name, category, dates FROM exams WHERE category = ? AND id != ? ORDER BY id DESC LIMIT 5");
$stmt->execute([$exam['category'], $exam_id]);
$related_exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get exam status
$exam_status = getExamStatus($exam['dates']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($exam['name']); ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Get complete information about <?php echo htmlspecialchars($exam['name']); ?> including eligibility, exam pattern, syllabus, and important dates.">
    
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="exams.php">Exams</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($exam['name']); ?></li>
            </ol>
        </nav>
        
        <!-- Exam Header -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-3">
                    <h1 class="h2 mb-0"><?php echo htmlspecialchars($exam['name']); ?></h1>
                    <span class="badge bg-<?php echo $exam_status === 'Upcoming' ? 'warning' : ($exam_status === 'Active' ? 'success' : 'secondary'); ?> ms-3">
                        <?php echo $exam_status; ?>
                    </span>
                </div>
                <p class="text-muted mb-2">
                    <i class="bi bi-tag me-2"></i>
                    <strong>Category:</strong> <?php echo htmlspecialchars($exam['category']); ?>
                </p>
                <p class="text-muted mb-0">
                    <i class="bi bi-clock me-2"></i>
                    <strong>Last Updated:</strong> <?php echo getTimeAgo($exam['updated_at']); ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-grid gap-2 d-md-block">
                    <a href="exams.php" class="btn btn-outline-primary">
                        <i class="bi bi-list me-1"></i>View All Exams
                    </a>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Exam Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="h5 mb-0">
                            <i class="bi bi-info-circle me-2"></i>Exam Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6 class="text-primary">Eligibility Criteria</h6>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($exam['eligibility'])); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="text-primary">Exam Pattern</h6>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($exam['pattern'])); ?></p>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <h6 class="text-primary">Important Dates</h6>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($exam['dates'])); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Syllabus & Resources -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="h5 mb-0">
                            <i class="bi bi-book me-2"></i>Syllabus & Study Resources
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if ($exam['syllabus_file']): ?>
                            <div class="mb-3">
                                <h6 class="text-success">Syllabus File</h6>
                                <a href="uploads/<?php echo htmlspecialchars($exam['syllabus_file']); ?>" 
                                   target="_blank" class="btn btn-outline-success">
                                    <i class="bi bi-download me-2"></i>Download Syllabus
                                </a>
                                <small class="text-muted d-block mt-1">PDF syllabus file</small>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($resources)): ?>
                            <h6 class="text-primary mt-4">Additional Study Resources</h6>
                            <div class="row">
                                <?php foreach ($resources as $resource): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo htmlspecialchars($resource['title']); ?></h6>
                                                <p class="card-text small"><?php echo htmlspecialchars($resource['description']); ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <a href="<?php echo htmlspecialchars($resource['link']); ?>" 
                                                       target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-link-45deg me-1"></i>Access Resource
                                                    </a>
                                                    <span class="badge bg-<?php echo $resource['is_free'] ? 'success' : 'warning'; ?>">
                                                        <?php echo $resource['is_free'] ? 'Free' : 'Paid'; ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Question Papers -->
                <?php if (!empty($question_papers)): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="h5 mb-0">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Previous Year Question Papers
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Year</th>
                                        <th>Paper Type</th>
                                        <th>Source</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($question_papers as $paper): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary"><?php echo $paper['year']; ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($paper['paper_type']); ?></td>
                                            <td>
                                                <small class="text-muted"><?php echo htmlspecialchars($paper['source']); ?></small>
                                            </td>
                                            <td>
                                                <a href="<?php echo htmlspecialchars($paper['paper_link']); ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-download me-1"></i>Download
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-lightning me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">

                            
                            <?php if ($exam['syllabus_file']): ?>
                                <a href="uploads/<?php echo htmlspecialchars($exam['syllabus_file']); ?>" 
                                   target="_blank" class="btn btn-outline-success">
                                    <i class="bi bi-download me-2"></i>Download Syllabus
                                </a>
                            <?php endif; ?>
                            
                            <a href="question-papers.php?exam_id=<?php echo $exam_id; ?>" class="btn btn-outline-info">
                                <i class="bi bi-file-earmark-pdf me-2"></i>View All Papers
                            </a>
                            
                            <a href="notifications.php" class="btn btn-outline-warning">
                                <i class="bi bi-bell me-2"></i>Latest Updates
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Exam Status -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>Exam Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <div class="display-6 text-<?php echo $exam_status === 'Upcoming' ? 'warning' : ($exam_status === 'Active' ? 'success' : 'secondary'); ?>">
                                <?php echo $exam_status; ?>
                            </div>
                            <p class="text-muted small">Current Status</p>
                        </div>
                        
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                Last updated: <?php echo formatDate($exam['updated_at']); ?>
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Related Exams -->
                <?php if (!empty($related_exams)): ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-arrow-right-circle me-2"></i>Related Exams
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php foreach ($related_exams as $related): ?>
                                <a href="exam-details.php?id=<?php echo $related['id']; ?>" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($related['name']); ?></h6>
                                        <small class="text-muted">
                                            <span class="badge bg-secondary">
                                                <?php echo htmlspecialchars($related['category']); ?>
                                            </span>
                                        </small>
                                    </div>
                                    <small class="text-muted"><?php echo htmlspecialchars($related['category']); ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
