<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

$page_title = 'Interview Preparation';

// Get filter parameters
$exam_id = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;
$material_type = isset($_GET['type']) ? sanitizeInput($_GET['type']) : '';

// Initialize variables
$interview_materials = [];
$featured_materials = [];
$material_types = [];
$exams = [];

try {
// Build query for interview materials
$pdo = getDBConnection();
    
    // Check if interview_materials table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'interview_materials'")->rowCount() > 0;
    
    if ($tableExists) {
$where_conditions = [];
$params = [];

if ($exam_id > 0) {
    $where_conditions[] = "exam_id = ?";
    $params[] = $exam_id;
}

if (!empty($material_type)) {
    $where_conditions[] = "material_type = ?";
    $params[] = $material_type;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "SELECT im.*, e.name as exam_name, e.category as exam_category 
          FROM interview_materials im 
          JOIN exams e ON im.exam_id = e.id 
          $where_clause 
          ORDER BY im.is_featured DESC, im.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$interview_materials = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get available material types and exams for filter
$stmt = $pdo->query("SELECT DISTINCT material_type FROM interview_materials ORDER BY material_type");
$material_types = $stmt->fetchAll(PDO::FETCH_COLUMN);

$stmt = $pdo->query("SELECT id, name, category FROM exams WHERE category IN ('UPSC Civil Services', 'Karnataka Administrative Services (KAS)') ORDER BY category, name");
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get featured materials
$stmt = $pdo->query("SELECT im.*, e.name as exam_name, e.category as exam_category 
                      FROM interview_materials im 
                      JOIN exams e ON im.exam_id = e.id 
                      WHERE im.is_featured = 1 
                      ORDER BY im.created_at DESC LIMIT 6");
$featured_materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Table doesn't exist, provide fallback content
        $material_types = ['Question Bank', 'Tips', 'Mock Interview', 'Success Stories', 'Dos and Don\'ts'];
        $exams = [
            ['id' => 1, 'name' => 'UPSC Civil Services', 'category' => 'UPSC Civil Services'],
            ['id' => 2, 'name' => 'Karnataka Administrative Services (KAS)', 'category' => 'Karnataka Administrative Services (KAS)']
        ];
    }
} catch (Exception $e) {
    // Handle database errors gracefully
    $material_types = ['Question Bank', 'Tips', 'Mock Interview', 'Success Stories', 'Dos and Don\'ts'];
    $exams = [
        ['id' => 1, 'name' => 'UPSC Civil Services', 'category' => 'UPSC Civil Services'],
        ['id' => 2, 'name' => 'Karnataka Administrative Services (KAS)', 'category' => 'Karnataka Administrative Services (KAS)']
    ];
}

// Fallback content when no materials are available
$fallback_materials = [
    [
        'title' => 'UPSC Interview: Essential Preparation Guide',
        'content' => 'Master your UPSC interview with our comprehensive preparation guide. Learn about common questions, dos and don\'ts, and success strategies.',
        'material_type' => 'Question Bank',
        'exam_name' => 'UPSC Civil Services',
        'exam_category' => 'UPSC Civil Services',
        'difficulty_level' => 'Beginner'
    ],
    [
        'title' => 'KAS Interview: Karnataka Administration Focus',
        'content' => 'Prepare for KAS interview with Karnataka-specific knowledge. Understand administrative structure, current issues, and practical scenarios.',
        'material_type' => 'Tips',
        'exam_name' => 'Karnataka Administrative Services (KAS)',
        'exam_category' => 'Karnataka Administrative Services (KAS)',
        'difficulty_level' => 'Intermediate'
    ],
    [
        'title' => 'Interview Success: Common Questions & Answers',
        'content' => 'Get ready for common interview questions with expert answers. Practice your responses and build confidence for the big day.',
        'material_type' => 'Mock Interview',
        'exam_name' => 'UPSC Civil Services',
        'exam_category' => 'UPSC Civil Services',
        'difficulty_level' => 'Beginner'
    ],
    [
        'title' => 'Current Affairs: Interview Preparation',
        'content' => 'Stay updated with current affairs for your interview. Learn how to analyze issues and express your views effectively.',
        'material_type' => 'Tips',
        'exam_name' => 'UPSC Civil Services',
        'exam_category' => 'UPSC Civil Services',
        'difficulty_level' => 'Intermediate'
    ]
];

// Use fallback materials if no database materials are available
if (empty($interview_materials)) {
    $interview_materials = $fallback_materials;
}

if (empty($featured_materials)) {
    $featured_materials = array_slice($fallback_materials, 0, 3);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Comprehensive interview preparation materials for UPSC Civil Services and Karnataka Administrative Services (KAS). Get question banks, tips, mock interviews, and success stories.">
    
    <?php include 'includes/head.php'; ?>
    <style>
        .interview-card {
            border-left: 4px solid #28a745;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .interview-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .material-type-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .material-type-Question\ Bank { background: #e3f2fd; color: #0d47a1; }
        .material-type-Tips { background: #f3e5f5; color: #4a148c; }
        .material-type-Mock\ Interview { background: #e8f5e8; color: #1b5e20; }
        .material-type-Success\ Stories { background: #fff3e0; color: #e65100; }
        .material-type-Dos\ and\ Don\'ts { background: #fce4ec; color: #880e4f; }
        .material-type-Other { background: #f1f8e9; color: #33691e; }
        .featured-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .exam-category-badge {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }
        .exam-category-UPSC\ Civil\ Services { background: #fff3e0; color: #e65100; }
        .exam-category-Karnataka\ Administrative\ Services\ \(KAS\) { background: #fce4ec; color: #880e4f; }
        .content-preview {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
            border-left: 3px solid #28a745;
        }
        .success-story {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
        }
        .tips-section {
            background: #e8f5e8;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
        }
        .mock-interview-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
        }
        .difficulty-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
        }
        .difficulty-Beginner { background: #d4edda; color: #155724; }
        .difficulty-Intermediate { background: #fff3cd; color: #856404; }
        .difficulty-Advanced { background: #f8d7da; color: #721c24; }
        .comprehensive-guide {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
        }
        .field-specific-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        
        /* Notification styles */
        .alert {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
            border-radius: 8px;
        }
        
        /* Bookmark button states */
        .btn-bookmarked {
            background-color: #007bff !important;
            border-color: #007bff !important;
            color: white !important;
        }
        
        .btn-bookmarked:hover {
            background-color: #0056b3 !important;
            border-color: #0056b3 !important;
        }
        
        /* Bookmark section styling */
        .bookmark-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .bookmark-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-success mb-3">
                <i class="bi bi-person-check me-3"></i>Interview Preparation
            </h1>
            <p class="lead text-muted">Master your interview skills with comprehensive preparation materials for UPSC Civil Services and Karnataka Administrative Services (KAS)</p>
        </div>

        <!-- Database Setup Notice -->
        <?php if (empty($interview_materials) || !isset($tableExists) || !$tableExists): ?>
            <div class="alert alert-info" role="alert">
                <h5><i class="bi bi-info-circle me-2"></i>Database Setup Required</h5>
                <p class="mb-2">To access the full interview preparation materials, please run the database setup script.</p>
                <a href="create_interview_materials_table.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-database me-1"></i>Setup Database
                </a>
                <a href="create_interview_materials_table.sql" class="btn btn-outline-primary btn-sm ms-2" download>
                    <i class="bi bi-download me-1"></i>Download SQL Script
                </a>
                <small class="d-block mt-2">Run the setup script or download the SQL file to create the interview_materials table.</small>
            </div>
        <?php endif; ?>

        <!-- Test Modal Button (for debugging) -->
        <div class="alert alert-warning" role="alert">
            <h6><i class="bi bi-exclamation-triangle me-2"></i>Testing Modal Functionality</h6>
            <p class="mb-2">Click the buttons below to test if the modal system is working:</p>
            <button class="btn btn-warning btn-sm me-2" onclick="simpleModalTest()">
                <i class="bi bi-play-circle me-1"></i>Test Basic JS
            </button>
            <button class="btn btn-warning btn-sm" onclick="testModal()">
                <i class="bi bi-play-circle me-1"></i>Test Modal
            </button>
        </div>

        <!-- Featured Materials -->
        <?php if (!empty($featured_materials)): ?>
            <div class="featured-section">
                <h3 class="mb-4">
                    <i class="bi bi-star-fill me-2"></i>Featured Interview Materials
                </h3>
                <div class="row">
                    <?php foreach ($featured_materials as $material): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-transparent border-light text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="material-type-badge material-type-<?php echo str_replace(' ', '\\', $material['material_type']); ?>">
                                            <?php echo $material['material_type']; ?>
                                        </span>
                                        <span class="exam-category-badge exam-category-<?php echo str_replace(' ', '\\', $material['exam_category']); ?>">
                                            <?php echo $material['exam_category']; ?>
                                        </span>
                                    </div>
                                    <h6 class="card-title"><?php echo htmlspecialchars($material['title']); ?></h6>
                                    <p class="card-text small"><?php echo htmlspecialchars(substr($material['content'], 0, 120)); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small><?php echo $material['exam_name']; ?></small>
                                            <button class="btn btn-outline-light btn-sm" onclick="showMaterialDetail('<?php echo htmlspecialchars($material['title']); ?>', '<?php echo htmlspecialchars($material['content']); ?>', '<?php echo htmlspecialchars($material['material_type']); ?>', '<?php echo htmlspecialchars($material['exam_name']); ?>')">
                                            Read More
                                            </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Comprehensive Interview Guide -->
        <div class="comprehensive-guide">
            <h3 class="mb-4">
                <i class="bi bi-book me-2"></i>Comprehensive Interview Preparation Guide
            </h3>
            <div class="row">
                <div class="col-md-6">
                    <h5>UPSC Civil Services Interview</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle me-2"></i>Personality Assessment</li>
                        <li><i class="bi bi-check-circle me-2"></i>Current Affairs Knowledge</li>
                        <li><i class="bi bi-check-circle me-2"></i>Optional Subject Mastery</li>
                        <li><i class="bi bi-check-circle me-2"></i>Administrative Aptitude</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5>KAS Interview Preparation</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle me-2"></i>Karnataka Administration</li>
                        <li><i class="bi bi-check-circle me-2"></i>State-specific Knowledge</li>
                        <li><i class="bi bi-check-circle me-2"></i>Practical Problem Solving</li>
                        <li><i class="bi bi-check-circle me-2"></i>Local Governance</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Field-Specific Preparation -->
        <div class="field-specific-section">
            <h4 class="mb-3">
                <i class="bi bi-gear me-2"></i>Field-Specific Interview Preparation
            </h4>
            <div class="row">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-building display-4 text-primary mb-3"></i>
                            <h5 class="card-title">Administrative Services</h5>
                            <p class="card-text">Focus on governance, public administration, and policy implementation.</p>
                            <button class="btn btn-primary btn-sm" onclick="showFieldGuide('Administrative Services')">Learn More</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-graph-up display-4 text-success mb-3"></i>
                            <h5 class="card-title">Economic Development</h5>
                            <p class="card-text">Understand economic policies, development programs, and financial management.</p>
                            <button class="btn btn-success btn-sm" onclick="showFieldGuide('Economic Development')">Learn More</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-people display-4 text-info mb-3"></i>
                            <h5 class="card-title">Social Welfare</h5>
                            <p class="card-text">Learn about social programs, education, healthcare, and community development.</p>
                            <button class="btn btn-info btn-sm" onclick="showFieldGuide('Social Welfare')">Learn More</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Tips Section -->
        <div class="tips-section">
            <h4 class="mb-3">
                <i class="bi bi-lightbulb me-2"></i>Quick Interview Tips
            </h4>
            <div class="row">
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Dress professionally and maintain good posture</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Maintain eye contact and speak clearly</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Be honest about what you don't know</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Show genuine interest in public service</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Stay updated with current affairs</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Practice mock interviews regularly</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Know your optional subjects well</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Be prepared for situational questions</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="interview-preparation.php" class="row g-3">
                    <div class="col-md-4">
                        <label for="examFilter" class="form-label">
                            <i class="bi bi-mortarboard me-1"></i>Select Exam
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
                    <div class="col-md-4">
                        <label for="typeFilter" class="form-label">
                            <i class="bi bi-collection me-1"></i>Material Type
                        </label>
                        <select class="form-select" id="typeFilter" name="type">
                            <option value="">All Types</option>
                            <?php foreach ($material_types as $type): ?>
                                <option value="<?php echo htmlspecialchars($type); ?>" 
                                        <?php echo $material_type === $type ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($type); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-search me-1"></i>Filter Materials
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Summary -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">
                <i class="bi bi-list-ul me-2"></i>Interview Materials
                <span class="badge bg-success ms-2"><?php echo count($interview_materials); ?></span>
            </h4>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-success" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print
                </button>
                <a href="interview-preparation.php" class="btn btn-success">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </div>

        <?php if (!empty($interview_materials)): ?>
            <!-- Interview Materials List -->
            <div class="row">
                <?php foreach ($interview_materials as $material): ?>
                    <div class="col-lg-6 mb-4">
                        <div class="card interview-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="material-type-badge material-type-<?php echo str_replace(' ', '\\', $material['material_type']); ?>">
                                        <?php echo $material['material_type']; ?>
                                    </span>
                                    <span class="exam-category-badge exam-category-<?php echo str_replace(' ', '\\', $material['exam_category']); ?>">
                                        <?php echo $material['exam_category']; ?>
                                    </span>
                                </div>
                                
                                <h5 class="card-title"><?php echo htmlspecialchars($material['title']); ?></h5>
                                
                                <div class="content-preview">
                                    <p class="card-text mb-0"><?php echo htmlspecialchars(substr($material['content'], 0, 200)); ?>...</p>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Exam:</strong> <?php echo htmlspecialchars($material['exam_name']); ?>
                                    <?php if (isset($material['difficulty_level'])): ?>
                                        <span class="difficulty-badge difficulty-<?php echo $material['difficulty_level']; ?> ms-2">
                                            <?php echo $material['difficulty_level']; ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success btn-sm" onclick="showMaterialDetail('<?php echo htmlspecialchars($material['title']); ?>', '<?php echo htmlspecialchars($material['content']); ?>', '<?php echo htmlspecialchars($material['material_type']); ?>', '<?php echo htmlspecialchars($material['exam_name']); ?>')">
                                        <i class="bi bi-eye me-1"></i>Read Full
                                    </button>
                                    <button class="btn btn-outline-primary btn-sm" onclick="bookmarkMaterial('<?php echo htmlspecialchars($material['title']); ?>', '<?php echo htmlspecialchars($material['material_type']); ?>', '<?php echo htmlspecialchars($material['exam_name']); ?>')">
                                        <i class="bi bi-bookmark me-1"></i>Bookmark
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <!-- No Materials Found -->
            <div class="text-center py-5">
                <i class="bi bi-person-check display-1 text-muted mb-4"></i>
                <h3 class="text-muted">No Interview Materials Found</h3>
                <p class="text-muted">Try adjusting your filters or check back later for new materials.</p>
                <a href="interview-preparation.php" class="btn btn-success">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Filters
                </a>
            </div>
        <?php endif; ?>

        <!-- Mock Interview Section -->
        <div class="mock-interview-card text-center mt-5">
            <h3 class="mb-3">
                <i class="bi bi-camera-video me-2"></i>Practice Mock Interviews
            </h3>
            <p class="mb-4">Get hands-on experience with our interactive mock interview sessions. Practice with real questions and get expert feedback.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <button class="btn btn-light btn-lg" onclick="startMockInterview('UPSC')">
                    <i class="bi bi-play-circle me-2"></i>UPSC Mock Interview
                </button>
                <button class="btn btn-outline-light btn-lg" onclick="startMockInterview('KAS')">
                    <i class="bi bi-play-circle me-2"></i>KAS Mock Interview
                </button>
                <a href="quiz.php?category=Interview%20Preparation" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-question-circle me-2"></i>Interview Quiz
                </a>
            </div>
        </div>

        <!-- Success Stories Section -->
        <div class="success-story mt-5">
            <h3 class="mb-4">
                <i class="bi bi-trophy me-2"></i>Success Stories
            </h3>
            <div class="row">
                <div class="col-md-6">
                    <h5>UPSC CSE Success Story</h5>
                    <p>"The interview preparation materials helped me understand what the panel expects. The mock interviews were particularly useful in building confidence."</p>
                    <small class="text-muted">- UPSC CSE 2023 Topper</small>
                </div>
                <div class="col-md-6">
                    <h5>KAS Success Story</h5>
                    <p>"The Karnataka-specific interview questions and tips were invaluable. Understanding local administration and culture made a huge difference."</p>
                    <small class="text-muted">- KAS 2023 Selected Candidate</small>
                </div>
            </div>
        </div>

        <!-- Bookmarks Section -->
        <div class="card mt-5">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="bi bi-bookmark-star me-2"></i>My Bookmarks
                </h4>
            </div>
            <div class="card-body">
                <div id="bookmarksContainer">
                    <p class="text-muted text-center">No bookmarks yet. Click the bookmark button on any material to save it here.</p>
                </div>
            </div>
        </div>

        <!-- Quick Links Section -->
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-question-circle display-4 text-success mb-3"></i>
                        <h5 class="card-title">Practice Quiz</h5>
                        <p class="card-text">Test your interview knowledge with quiz questions.</p>
                        <a href="quiz.php" class="btn btn-success">Start Quiz</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-newspaper display-4 text-primary mb-3"></i>
                        <h5 class="card-title">Current Affairs</h5>
                        <p class="card-text">Stay updated with latest developments.</p>
                        <a href="current-affairs.php" class="btn btn-primary">Read News</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <i class="bi bi-book display-4 text-info mb-3"></i>
                        <h5 class="card-title">Study Resources</h5>
                        <p class="card-text">Access comprehensive study materials.</p>
                        <a href="resources.php" class="btn btn-info">Browse Resources</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Material Detail Modal -->
    <div class="modal fade" id="materialDetailModal" tabindex="-1" aria-labelledby="materialDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="materialDetailModalLabel">Interview Material Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="materialDetailContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printMaterial()">Print</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Field Guide Modal -->
    <div class="modal fade" id="fieldGuideModal" tabindex="-1" aria-labelledby="fieldGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fieldGuideModalLabel">Field-Specific Guide</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="fieldGuideContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Bookmark functionality
        function bookmarkMaterial(materialTitle, materialType, examName) {
            // Create a bookmark object with more details
            const bookmark = {
                title: materialTitle,
                type: materialType || 'Unknown',
                exam: examName || 'Unknown',
                date: new Date().toLocaleDateString(),
                timestamp: Date.now()
            };
            
            // Get existing bookmarks
            let bookmarks = JSON.parse(localStorage.getItem('interviewBookmarks') || '[]');
            
            // Check if already bookmarked
            const existingIndex = bookmarks.findIndex(b => b.title === materialTitle);
            
            if (existingIndex === -1) {
                // Add new bookmark
                bookmarks.push(bookmark);
                localStorage.setItem('interviewBookmarks', JSON.stringify(bookmarks));
                
                // Show success message
                showNotification('Material bookmarked successfully!', 'success');
                
                // Update bookmark button appearance
                updateBookmarkButton(materialTitle, true);
            } else {
                // Remove bookmark
                bookmarks.splice(existingIndex, 1);
                localStorage.setItem('interviewBookmarks', JSON.stringify(bookmarks));
                
                // Show removal message
                showNotification('Bookmark removed!', 'info');
                
                // Update bookmark button appearance
                updateBookmarkButton(materialTitle, false);
            }
        }

        // Show material detail in modal
        function showMaterialDetail(title, content, materialType, examName) {
            try {
                console.log('=== Opening modal for: ===');
                console.log('Title:', title);
                console.log('Content length:', content ? content.length : 'undefined');
                console.log('Material type:', materialType);
                console.log('Exam name:', examName);
                
                // First, try to use the fallback modal (more reliable)
                console.log('Using fallback modal for better compatibility');
                showFallbackModal(title, content, materialType, examName);
                
                // Also try the Bootstrap modal if available
                try {
                    const modalElement = document.getElementById('materialDetailModal');
                    const modalLabel = document.getElementById('materialDetailModalLabel');
                    const modalContent = document.getElementById('materialDetailContent');
                    
                    if (modalElement && modalLabel && modalContent) {
                        console.log('Bootstrap modal elements found, attempting to use...');
                        
                        // Format the content properly
                        let formattedContent = content || 'Content not available';
                        formattedContent = formattedContent.replace(/\n/g, '<br>');
                        
                        // Add material type and exam info at the top
                        const headerInfo = `
                            <div class="mb-3 p-3 bg-light rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Material Type:</strong> <span class="badge bg-primary">${materialType || 'Unknown'}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Exam:</strong> <span class="badge bg-success">${examName || 'Unknown'}</span>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        // Set modal title and content
                        modalLabel.textContent = title;
                        modalContent.innerHTML = headerInfo + formattedContent;
                        
                        // Try to show the modal using Bootstrap 5
                        if (typeof bootstrap !== 'undefined') {
                            const modal = new bootstrap.Modal(modalElement);
                            modal.show();
                            console.log('Bootstrap modal shown successfully');
                        } else {
                            console.log('Bootstrap not loaded, fallback modal already shown');
                        }
                    } else {
                        console.log('Bootstrap modal elements not found, using fallback only');
                    }
                    
                } catch (bootstrapError) {
                    console.error('Bootstrap modal error:', bootstrapError);
                    console.log('Continuing with fallback modal only');
                }
                
            } catch (error) {
                console.error('Error in showMaterialDetail:', error);
                // Last resort: show content in alert
                alert(`Error: ${error.message}\n\nTitle: ${title}\n\nContent: ${content ? content.substring(0, 200) + '...' : 'No content'}`);
            }
        }

        // Fallback modal function
        function showFallbackModal(title, content, materialType, examName) {
            console.log('Using fallback modal method');
            
            // Create a simple modal overlay
            const overlay = document.createElement('div');
            overlay.id = 'fallbackModalOverlay';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.8);
                z-index: 9999;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            `;
            
            // Create modal content
            const modalBox = document.createElement('div');
            modalBox.style.cssText = `
                background: white;
                padding: 30px;
                border-radius: 12px;
                max-width: 90%;
                max-height: 90%;
                overflow-y: auto;
                position: relative;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                border: 2px solid #007bff;
            `;
            
            // Format content with better styling
            let formattedContent = content || 'Content not available';
            formattedContent = formattedContent.replace(/\n/g, '<br>');
            
            modalBox.innerHTML = `
                <div style="margin-bottom: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px;">
                    <h3 style="color: #007bff; margin-bottom: 15px;">${title}</h3>
                    <div style="margin-bottom: 15px;">
                        <span style="background: #007bff; color: white; padding: 6px 12px; border-radius: 20px; margin-right: 15px; font-weight: bold;">${materialType || 'Unknown'}</span>
                        <span style="background: #28a745; color: white; padding: 6px 12px; border-radius: 20px; font-weight: bold;">${examName || 'Unknown'}</span>
                    </div>
                </div>
                <div style="line-height: 1.8; font-size: 16px; color: #333;">${formattedContent}</div>
                <div style="margin-top: 20px; text-align: center;">
                    <button onclick="printFallbackContent('${title}', '${formattedContent}')" style="
                        background: #28a745;
                        color: white;
                        border: none;
                        padding: 10px 25px;
                        border-radius: 25px;
                        cursor: pointer;
                        font-size: 16px;
                        font-weight: bold;
                        margin-right: 10px;
                    ">Print</button>
                    <button onclick="closeFallbackModal()" style="
                        background: #007bff;
                        color: white;
                        border: none;
                        padding: 10px 25px;
                        border-radius: 25px;
                        cursor: pointer;
                        font-size: 16px;
                        font-weight: bold;
                    ">Close</button>
                </div>
                <button onclick="closeFallbackModal()" style="
                    position: absolute;
                    top: 15px;
                    right: 15px;
                    background: #dc3545;
                    color: white;
                    border: none;
                    border-radius: 50%;
                    width: 35px;
                    height: 35px;
                    cursor: pointer;
                    font-size: 20px;
                    font-weight: bold;
                ">&times;</button>
            `;
            
            overlay.appendChild(modalBox);
            document.body.appendChild(overlay);
            
            // Close on overlay click
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    closeFallbackModal();
                }
            });
            
            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeFallbackModal();
                }
            });
            
            console.log('Fallback modal shown successfully');
        }

        // Close fallback modal
        function closeFallbackModal() {
            const overlay = document.getElementById('fallbackModalOverlay');
            if (overlay) {
                overlay.remove();
                console.log('Fallback modal closed');
            }
        }

        // Print fallback content
        function printFallbackContent(title, content) {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>${title}</title>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
                            h1 { color: #007bff; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
                            .content { margin-top: 20px; }
                            @media print { body { margin: 0; } }
                        </style>
                    </head>
                    <body>
                        <h1>${title}</h1>
                        <div class="content">${content}</div>
                    </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        // Show notification
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Add to page
            document.body.appendChild(notification);
            
            // Auto-remove after 3 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 3000);
        }

        // Update bookmark button appearance
        function updateBookmarkButton(materialTitle, isBookmarked) {
            // Find all bookmark buttons for this material
            const buttons = document.querySelectorAll(`button[onclick*="${materialTitle}"]`);
            
            buttons.forEach(button => {
                if (button.innerHTML.includes('bookmark')) {
                    if (isBookmarked) {
                        button.className = button.className.replace('btn-outline-primary', 'btn-primary');
                        button.innerHTML = '<i class="bi bi-bookmark-fill me-1"></i>Bookmarked';
                    } else {
                        button.className = button.className.replace('btn-primary', 'btn-outline-primary');
                        button.innerHTML = '<i class="bi bi-bookmark me-1"></i>Bookmark';
                    }
                }
            });
        }

        // Check bookmark status on page load
        function checkBookmarkStatus() {
            const bookmarks = JSON.parse(localStorage.getItem('interviewBookmarks') || '[]');
            
            // Update all bookmark buttons
            document.querySelectorAll('button[onclick*="bookmarkMaterial"]').forEach(button => {
                const onclick = button.getAttribute('onclick');
                const titleMatch = onclick.match(/bookmarkMaterial\('([^']+)'/);
                
                if (titleMatch) {
                    const title = titleMatch[1];
                    const isBookmarked = bookmarks.some(b => b.title === title);
                    updateBookmarkButton(title, isBookmarked);
                }
            });
        }

        // Show field-specific guide
        function showFieldGuide(field) {
            const guides = {
                'Administrative Services': `
                    <h4>Administrative Services Interview Preparation</h4>
                    <p><strong>Key Focus Areas:</strong></p>
                    <ul>
                        <li>Public Administration Principles</li>
                        <li>Government Structure and Functions</li>
                        <li>Policy Implementation and Evaluation</li>
                        <li>Public Service Delivery</li>
                        <li>Administrative Ethics and Values</li>
                    </ul>
                    <p><strong>Sample Questions:</strong></p>
                    <ul>
                        <li>How would you handle a public grievance?</li>
                        <li>What is your approach to policy implementation?</li>
                        <li>How can you improve administrative efficiency?</li>
                    </ul>
                `,
                'Economic Development': `
                    <h4>Economic Development Interview Preparation</h4>
                    <p><strong>Key Focus Areas:</strong></p>
                    <ul>
                        <li>Economic Policies and Reforms</li>
                        <li>Development Programs and Schemes</li>
                        <li>Financial Management and Budgeting</li>
                        <li>Industrial and Agricultural Development</li>
                        <li>Infrastructure Planning</li>
                    </ul>
                    <p><strong>Sample Questions:</strong></p>
                    <ul>
                        <li>How can we promote economic growth in rural areas?</li>
                        <li>What are the challenges in implementing economic reforms?</li>
                        <li>How should we balance development and environment?</li>
                    </ul>
                `,
                'Social Welfare': `
                    <h4>Social Welfare Interview Preparation</h4>
                    <p><strong>Key Focus Areas:</strong></p>
                    <ul>
                        <li>Education and Healthcare Systems</li>
                        <li>Social Security and Welfare Programs</li>
                        <li>Community Development and Empowerment</li>
                        <li>Gender Equality and Women Empowerment</li>
                        <li>Rural and Urban Development</li>
                    </ul>
                    <p><strong>Sample Questions:</strong></p>
                    <ul>
                        <li>How can we improve the quality of education?</li>
                        <li>What are the challenges in healthcare delivery?</li>
                        <li>How should we address social inequalities?</li>
                    </ul>
                `
            };
            
            document.getElementById('fieldGuideModalLabel').textContent = field + ' Guide';
            document.getElementById('fieldGuideContent').innerHTML = guides[field] || '<p>Guide not available for this field.</p>';
            new bootstrap.Modal(document.getElementById('fieldGuideModal')).show();
        }

        // Start mock interview
        function startMockInterview(examType) {
            const questions = {
                'UPSC': [
                    'Tell us about yourself and your background.',
                    'Why do you want to join civil services?',
                    'What are your views on current economic policies?',
                    'How would you handle a crisis situation?',
                    'What is your understanding of good governance?'
                ],
                'KAS': [
                    'Introduce yourself and your connection to Karnataka.',
                    'What do you know about Karnataka\'s administrative structure?',
                    'How can you contribute to Karnataka\'s development?',
                    'What are the major challenges facing the state?',
                    'How would you handle a law and order situation?'
                ]
            };
            
            let currentQuestion = 0;
            const questionList = questions[examType];
            
            function askQuestion() {
                if (currentQuestion < questionList.length) {
                    const answer = prompt(`Question ${currentQuestion + 1}: ${questionList[currentQuestion]}\n\nPlease provide your answer:`);
                    if (answer !== null) {
                        currentQuestion++;
                        if (currentQuestion < questionList.length) {
                            setTimeout(askQuestion, 1000);
                        } else {
                            alert('Mock interview completed! Great job!');
                        }
                    }
                }
            }
            
            askQuestion();
        }

        // Print material
        function printMaterial() {
            const content = document.getElementById('materialDetailContent').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head><title>Interview Material</title></head>
                    <body>${content}</body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        // Display bookmarks
        function displayBookmarks() {
            const bookmarks = JSON.parse(localStorage.getItem('interviewBookmarks') || '[]');
            const container = document.getElementById('bookmarksContainer');
            
            if (bookmarks.length === 0) {
                container.innerHTML = '<p class="text-muted text-center">No bookmarks yet. Click the bookmark button on any material to save it here.</p>';
                return;
            }
            
            let html = '<div class="row">';
            bookmarks.forEach((bookmark, index) => {
                html += `
                    <div class="col-md-6 mb-3">
                        <div class="card border-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">${bookmark.type}</span>
                                    <span class="badge bg-success">${bookmark.exam}</span>
                                </div>
                                <h6 class="card-title">${bookmark.title}</h6>
                                <p class="card-text small text-muted">Bookmarked on ${bookmark.date}</p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-warning btn-sm" onclick="showBookmarkedMaterial('${bookmark.title}')">
                                        <i class="bi bi-eye me-1"></i>View
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm" onclick="removeBookmark('${bookmark.title}')">
                                        <i class="bi bi-trash me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
        }

        // Show bookmarked material
        function showBookmarkedMaterial(title) {
            // Find the material in the page content
            const materials = <?php echo json_encode($interview_materials); ?>;
            const material = materials.find(m => m.title === title);
            
            if (material) {
                showMaterialDetail(material.title, material.content, material.material_type, material.exam_name);
            } else {
                // Try to find in fallback materials
                const fallbackMaterials = <?php echo json_encode($fallback_materials); ?>;
                const fallbackMaterial = fallbackMaterials.find(m => m.title === title);
                
                if (fallbackMaterial) {
                    showMaterialDetail(fallbackMaterial.title, fallbackMaterial.content, fallbackMaterial.material_type, fallbackMaterial.exam_name);
                } else {
                    showNotification('Material not found. It may have been removed.', 'warning');
                }
            }
        }

        // Remove bookmark
        function removeBookmark(title) {
            let bookmarks = JSON.parse(localStorage.getItem('interviewBookmarks') || '[]');
            bookmarks = bookmarks.filter(b => b.title !== title);
            localStorage.setItem('interviewBookmarks', JSON.stringify(bookmarks));
            
            // Update bookmark button appearance
            updateBookmarkButton(title, false);
            
            // Refresh bookmarks display
            displayBookmarks();
            
            showNotification('Bookmark removed successfully!', 'success');
        }

        // Auto-refresh materials every hour
        setInterval(function() {
            console.log('Checking for new interview materials...');
        }, 60 * 60 * 1000);

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Test modal function
        function testModal() {
            console.log('Testing modal functionality...');
            showMaterialDetail(
                'Test Material Title', 
                'This is a test content to verify that the modal system is working correctly.\n\nIt should display:\n- Line breaks\n- Multiple paragraphs\n- Proper formatting',
                'Test Type',
                'Test Exam'
            );
        }

        // Simple modal test function
        function simpleModalTest() {
            alert('Basic JavaScript is working! Now testing modal...');
            testModal();
        }

        // Initialize page functionality
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, initializing functionality...');
            
            // Check bookmark status for all materials
            checkBookmarkStatus();
            
            // Display existing bookmarks
            displayBookmarks();
            
            // Test if Bootstrap is loaded
            if (typeof bootstrap !== 'undefined') {
                console.log('Bootstrap is loaded successfully');
            } else {
                console.error('Bootstrap is not loaded');
            }
        });
    </script>
</body>
</html>
