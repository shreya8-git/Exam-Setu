<?php
require_once 'includes/config.php';

$page_title = 'Mock Tests';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Practice mock tests for UPSC, IBPS PO, CTET, KAS, and SSC CGL exams with detailed solutions and performance analysis.">
    
    <?php include 'includes/head.php'; ?>
    
    <style>
        .mock-test-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        
        .mock-test-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .test-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .upsc-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .ibps-icon {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .ctet-icon {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: #212529;
        }
        
        .kas-icon {
            background: linear-gradient(135deg, #6f42c1 0%, #e83e8c 100%);
            color: white;
        }
        
        .ssc-icon {
            background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
            color: white;
        }
        
        .test-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 14px;
            color: #6c757d;
        }
        
        .difficulty-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .difficulty-easy {
            background: #d4edda;
            color: #155724;
        }
        
        .difficulty-medium {
            background: #fff3cd;
            color: #856404;
        }
        
        .difficulty-hard {
            background: #f8d7da;
            color: #721c24;
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 mb-3">
                        <i class="bi bi-mortarboard me-3"></i>
                        Mock Tests
                    </h1>
                    <p class="lead mb-0">
                        Practice with our comprehensive mock tests designed to help you excel in your target exams
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="text-center mb-4">
                    <i class="bi bi-list-check me-2"></i>
                    Available Mock Tests
                </h2>
                <p class="text-center text-muted">
                    Choose from our collection of mock tests designed by experts to match the actual exam pattern
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- UPSC Mock Test -->
            <div class="col-lg-4 col-md-6">
                <div class="card mock-test-card">
                    <div class="card-body text-center p-4">
                        <div class="test-icon upsc-icon mx-auto">
                            <i class="bi bi-award"></i>
                        </div>
                        <h4 class="card-title mb-3">UPSC Civil Services</h4>
                        <p class="card-text text-muted mb-3">
                            Comprehensive mock test covering History, Polity, Economy, Geography, Science & Current Affairs
                        </p>
                        <div class="test-stats">
                            <span><i class="bi bi-question-circle me-1"></i>100 Questions</span>
                            <span><i class="bi bi-clock me-1"></i>2 Hours</span>
                            <span class="difficulty-badge difficulty-hard">Hard</span>
                        </div>
                        <div class="mt-4">
                            <a href="upsc-mock-test.php" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-play-circle me-2"></i>
                                Start Test
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- IBPS PO Mock Test -->
            <div class="col-lg-4 col-md-6">
                <div class="card mock-test-card">
                    <div class="card-body text-center p-4">
                        <div class="test-icon ibps-icon mx-auto">
                            <i class="bi bi-bank"></i>
                        </div>
                        <h4 class="card-title mb-3">IBPS PO</h4>
                        <p class="card-text text-muted mb-3">
                            Banking exam mock test with questions on Reasoning, Quantitative Aptitude, English & General Awareness
                        </p>
                        <div class="test-stats">
                            <span><i class="bi bi-question-circle me-1"></i>100 Questions</span>
                            <span><i class="bi bi-clock me-1"></i>1 Hour</span>
                            <span class="difficulty-badge difficulty-medium">Medium</span>
                        </div>
                        <div class="mt-4">
                            <a href="ibps-mock-test.php" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-play-circle me-2"></i>
                                Start Test
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CTET Mock Test -->
            <div class="col-lg-4 col-md-6">
                <div class="card mock-test-card">
                    <div class="card-body text-center p-4">
                        <div class="test-icon ctet-icon mx-auto">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <h4 class="card-title mb-3">CTET</h4>
                        <p class="card-text text-muted mb-3">
                            Teaching eligibility test with Child Development, Pedagogy, Language, Mathematics & Environmental Studies
                        </p>
                        <div class="test-stats">
                            <span><i class="bi bi-question-circle me-1"></i>100 Questions</span>
                            <span><i class="bi bi-clock me-1"></i>2.5 Hours</span>
                            <span class="difficulty-badge difficulty-medium">Medium</span>
                        </div>
                        <div class="mt-4">
                            <a href="ctet-mock-test.php" class="btn btn-warning btn-lg w-100">
                                <i class="bi bi-play-circle me-2"></i>
                                Start Test
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- KAS Mock Test -->
            <div class="col-lg-4 col-md-6">
                <div class="card mock-test-card">
                    <div class="card-body text-center p-4">
                        <div class="test-icon kas-icon mx-auto">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h4 class="card-title mb-3">KAS</h4>
                        <p class="card-text text-muted mb-3">
                            Karnataka Administrative Services test covering Karnataka History, Geography, Polity & General Knowledge
                        </p>
                        <div class="test-stats">
                            <span><i class="bi bi-question-circle me-1"></i>100 Questions</span>
                            <span><i class="bi bi-clock me-1"></i>2 Hours</span>
                            <span class="difficulty-badge difficulty-hard">Hard</span>
                        </div>
                        <div class="mt-4">
                            <a href="kas-mock-test.php" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-play-circle me-2"></i>
                                Start Test
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- SSC CGL Mock Test -->
            <div class="col-lg-4 col-md-6">
                <div class="card mock-test-card">
                    <div class="card-body text-center p-4">
                        <div class="test-icon ssc-icon mx-auto">
                            <i class="bi bi-building"></i>
                        </div>
                        <h4 class="card-title mb-3">SSC CGL</h4>
                        <p class="card-text text-muted mb-3">
                            Staff Selection Commission test with General Intelligence, Quantitative Aptitude, English & General Knowledge
                        </p>
                        <div class="test-stats">
                            <span><i class="bi bi-question-circle me-1"></i>100 Questions</span>
                            <span><i class="bi bi-clock me-1"></i>1 Hour</span>
                            <span class="difficulty-badge difficulty-medium">Medium</span>
                        </div>
                        <div class="mt-4">
                            <a href="ssc-mock-test.php" class="btn btn-info btn-lg w-100">
                                <i class="bi bi-play-circle me-2"></i>
                                Start Test
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Coming Soon -->
            <div class="col-lg-4 col-md-6">
                <div class="card mock-test-card">
                    <div class="card-body text-center p-4">
                        <div class="test-icon mx-auto" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%); color: white;">
                            <i class="bi bi-plus-circle"></i>
                        </div>
                        <h4 class="card-title mb-3">More Tests</h4>
                        <p class="card-text text-muted mb-3">
                            We're constantly adding new mock tests. Stay tuned for more exam-specific practice tests
                        </p>
                        <div class="test-stats">
                            <span><i class="bi bi-clock me-1"></i>Coming Soon</span>
                            <span><i class="bi bi-star me-1"></i>Premium</span>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-secondary btn-lg w-100" disabled>
                                <i class="bi bi-clock me-2"></i>
                                Coming Soon
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Features Section -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="text-center mb-4">
                    <i class="bi bi-star me-2"></i>
                    Why Choose Our Mock Tests?
                </h3>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                        <h5>Exam Pattern Based</h5>
                        <p class="text-muted">Our tests follow the exact pattern and difficulty level of actual exams</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-graph-up text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h5>Performance Analysis</h5>
                        <p class="text-muted">Get detailed analysis of your performance with topic-wise breakdown</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-lightbulb text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <h5>Detailed Solutions</h5>
                        <p class="text-muted">Every question comes with detailed explanations to help you learn</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-primary text-white text-center">
                    <div class="card-body py-5">
                        <h3 class="mb-3">Ready to Ace Your Exam?</h3>
                        <p class="lead mb-4">Start practicing with our mock tests and improve your chances of success</p>
                        <a href="resources.php" class="btn btn-light btn-lg me-3">
                            <i class="bi bi-book me-2"></i>
                            Study Resources
                        </a>
                        <a href="exams.php" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-list me-2"></i>
                            View All Exams
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
