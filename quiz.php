<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

$page_title = 'Quiz & Practice Tests';

// Get quiz parameters
$exam_id = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$difficulty = isset($_GET['difficulty']) ? sanitizeInput($_GET['difficulty']) : '';

// Build query for quiz questions
$pdo = getDBConnection();
$where_conditions = [];
$params = [];

if ($exam_id > 0) {
    $where_conditions[] = "exam_id = ?";
    $params[] = $exam_id;
}

if (!empty($category)) {
    $where_conditions[] = "c.name = ?";
    $params[] = $category;
}

if (!empty($difficulty)) {
    $where_conditions[] = "difficulty = ?";
    $params[] = $difficulty;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "SELECT qq.*, e.name as exam_name, c.name as category_name 
          FROM quiz_questions qq 
          JOIN exams e ON qq.exam_id = e.id 
          JOIN categories c ON e.category_id = c.id 
          $where_clause 
          ORDER BY RAND() LIMIT 20";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$quiz_questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get available categories and difficulties
$stmt = $pdo->query("SELECT DISTINCT c.name as category FROM quiz_questions qq 
                     JOIN exams e ON qq.exam_id = e.id 
                     JOIN categories c ON e.category_id = c.id 
                     ORDER BY c.name");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

$stmt = $pdo->query("SELECT DISTINCT difficulty FROM quiz_questions ORDER BY difficulty");
$difficulties = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get exams for filter
$stmt = $pdo->query("SELECT e.id, e.name, c.name as category FROM exams e 
                     JOIN categories c ON e.category_id = c.id 
                     ORDER BY c.name, e.name");
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Practice with interactive quiz questions for UPSC Civil Services and Karnataka Administrative Services (KAS) preparation. Test your knowledge with category-wise and difficulty-based questions.">
    
    <?php include 'includes/head.php'; ?>
    <style>
        .quiz-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .question-card {
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #007bff;
        }
        .option-btn {
            display: block;
            width: 100%;
            text-align: left;
            padding: 15px 20px;
            margin: 10px 0;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            background: #fff;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .option-btn:hover {
            border-color: #007bff;
            background: #f8f9fa;
        }
        .option-btn.selected {
            border-color: #007bff;
            background: #e3f2fd;
        }
        .option-btn.correct {
            border-color: #28a745;
            background: #d4edda;
        }
        .option-btn.incorrect {
            border-color: #dc3545;
            background: #f8d7da;
        }
        .explanation {
            background: #f8f9fa;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            margin-top: 15px;
            border-radius: 5px;
            display: none;
        }
        .quiz-stats {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .difficulty-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .difficulty-Easy { background: #d4edda; color: #155724; }
        .difficulty-Medium { background: #fff3cd; color: #856404; }
        .difficulty-Hard { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary mb-3">
                <i class="bi bi-question-circle me-3"></i>Quiz & Practice Tests
            </h1>
            <p class="lead text-muted">Test your knowledge with interactive quiz questions for UPSC Civil Services and Karnataka Administrative Services (KAS) preparation</p>
        </div>

        <!-- Quiz Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="quiz.php" class="row g-3">
                    <div class="col-md-3">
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
                    <div class="col-md-3">
                        <label for="categoryFilter" class="form-label">
                            <i class="bi bi-tags me-1"></i>Subject Category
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
                        <label for="difficultyFilter" class="form-label">
                            <i class="bi bi-bar-chart me-1"></i>Difficulty Level
                        </label>
                        <select class="form-select" id="difficultyFilter" name="difficulty">
                            <option value="">All Levels</option>
                            <?php foreach ($difficulties as $diff): ?>
                                <option value="<?php echo htmlspecialchars($diff); ?>" 
                                        <?php echo $difficulty === $diff ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($diff); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i>Start Quiz
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($quiz_questions)): ?>
            <!-- Quiz Statistics -->
            <div class="quiz-stats">
                <h4 class="mb-3">
                    <i class="bi bi-info-circle me-2"></i>Quiz Information
                </h4>
                <div class="row">
                    <div class="col-md-3">
                        <div class="h5 text-primary mb-1"><?php echo count($quiz_questions); ?></div>
                        <small class="text-muted">Total Questions</small>
                    </div>
                    <div class="col-md-3">
                        <div class="h5 text-success mb-1">0</div>
                        <small class="text-muted">Correct Answers</small>
                    </div>
                    <div class="col-md-3">
                        <div class="h5 text-warning mb-1">0</div>
                        <small class="text-muted">Attempted</small>
                    </div>
                    <div class="col-md-3">
                        <div class="h5 text-info mb-1">0%</div>
                        <small class="text-muted">Score</small>
                    </div>
                </div>
            </div>

            <!-- Quiz Questions -->
            <div class="quiz-container">
                <?php foreach ($quiz_questions as $index => $question): ?>
                    <div class="question-card" data-question-id="<?php echo $question['id']; ?>">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="mb-0">
                                <span class="badge bg-primary me-2">Q<?php echo $index + 1; ?></span>
                                <?php echo htmlspecialchars($question['question']); ?>
                            </h5>
                            <span class="difficulty-badge difficulty-<?php echo $question['difficulty']; ?>">
                                <?php echo $question['difficulty']; ?>
                            </span>
                        </div>
                        
                        <div class="options-container">
                            <button class="option-btn" data-option="A">
                                <strong>A.</strong> <?php echo htmlspecialchars($question['option_a']); ?>
                            </button>
                            <button class="option-btn" data-option="B">
                                <strong>B.</strong> <?php echo htmlspecialchars($question['option_b']); ?>
                            </button>
                            <button class="option-btn" data-option="C">
                                <strong>C.</strong> <?php echo htmlspecialchars($question['option_c']); ?>
                            </button>
                            <button class="option-btn" data-option="D">
                                <strong>D.</strong> <?php echo htmlspecialchars($question['option_d']); ?>
                            </button>
                        </div>
                        
                        <div class="explanation" id="explanation-<?php echo $question['id']; ?>">
                            <strong>Explanation:</strong> <?php echo htmlspecialchars($question['explanation']); ?>
                        </div>
                        
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-primary check-answer-btn" 
                                    data-question-id="<?php echo $question['id']; ?>"
                                    data-correct="<?php echo $question['correct_answer']; ?>">
                                <i class="bi bi-check-circle me-1"></i>Check Answer
                            </button>
                            <button class="btn btn-sm btn-outline-secondary show-explanation-btn" 
                                    data-question-id="<?php echo $question['id']; ?>">
                                <i class="bi bi-lightbulb me-1"></i>Show Explanation
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Quiz Actions -->
            <div class="text-center mt-4">
                <button class="btn btn-success btn-lg me-3" id="submitQuiz">
                    <i class="bi bi-check2-all me-2"></i>Submit Quiz
                </button>
                <button class="btn btn-outline-primary btn-lg" id="resetQuiz">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Quiz
                </button>
            </div>

        <?php else: ?>
            <!-- No Questions Found -->
            <div class="text-center py-5">
                <i class="bi bi-question-circle display-1 text-muted mb-4"></i>
                <h3 class="text-muted">No Quiz Questions Found</h3>
                <p class="text-muted">Try adjusting your filters or check back later for new questions.</p>
                <a href="quiz.php" class="btn btn-primary">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Filters
                </a>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script>
        let quizScore = 0;
        let attemptedQuestions = 0;
        let totalQuestions = <?php echo count($quiz_questions); ?>;

        // Option selection
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const questionCard = this.closest('.question-card');
                questionCard.querySelectorAll('.option-btn').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        // Check answer
        document.querySelectorAll('.check-answer-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const questionId = this.dataset.questionId;
                const correctAnswer = this.dataset.correct;
                const questionCard = this.closest('.question-card');
                const selectedOption = questionCard.querySelector('.option-btn.selected');
                
                if (!selectedOption) {
                    alert('Please select an answer first!');
                    return;
                }

                const selectedAnswer = selectedOption.dataset.option;
                const allOptions = questionCard.querySelectorAll('.option-btn');
                
                // Mark correct and incorrect answers
                allOptions.forEach(opt => {
                    opt.classList.remove('correct', 'incorrect');
                    if (opt.dataset.option === correctAnswer) {
                        opt.classList.add('correct');
                    } else if (opt.dataset.option === selectedAnswer && selectedAnswer !== correctAnswer) {
                        opt.classList.add('incorrect');
                    }
                });

                // Update score
                if (selectedAnswer === correctAnswer) {
                    quizScore++;
                }
                attemptedQuestions++;
                
                // Update stats
                updateQuizStats();
                
                // Disable further interaction
                this.disabled = true;
                this.textContent = '✓ Answered';
                this.classList.add('btn-success');
            });
        });

        // Show explanation
        document.querySelectorAll('.show-explanation-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const questionId = this.dataset.questionId;
                const explanation = document.getElementById(`explanation-${questionId}`);
                explanation.style.display = explanation.style.display === 'block' ? 'none' : 'block';
                this.textContent = explanation.style.display === 'block' ? 'Hide Explanation' : 'Show Explanation';
            });
        });

        // Update quiz statistics
        function updateQuizStats() {
            const scoreElement = document.querySelector('.quiz-stats .text-success');
            const attemptedElement = document.querySelector('.quiz-stats .text-warning');
            const scorePercentElement = document.querySelector('.quiz-stats .text-info');
            
            if (scoreElement) scoreElement.textContent = quizScore;
            if (attemptedElement) attemptedElement.textContent = attemptedQuestions;
            if (scorePercentElement) {
                const percentage = totalQuestions > 0 ? Math.round((quizScore / totalQuestions) * 100) : 0;
                scorePercentElement.textContent = percentage + '%';
            }
        }

        // Submit quiz
        document.getElementById('submitQuiz')?.addEventListener('click', function() {
            if (attemptedQuestions < totalQuestions) {
                if (confirm('You haven\'t answered all questions. Are you sure you want to submit?')) {
                    showFinalResults();
                }
            } else {
                showFinalResults();
            }
        });

        // Reset quiz
        document.getElementById('resetQuiz')?.addEventListener('click', function() {
            location.reload();
        });

        // Show final results
        function showFinalResults() {
            const percentage = Math.round((quizScore / totalQuestions) * 100);
            let message = `Quiz Completed!\n\n`;
            message += `Total Questions: ${totalQuestions}\n`;
            message += `Correct Answers: ${quizScore}\n`;
            message += `Score: ${percentage}%\n\n`;
            
            if (percentage >= 80) {
                message += 'Excellent! Great job! 🎉';
            } else if (percentage >= 60) {
                message += 'Good! Keep practicing! 👍';
            } else if (percentage >= 40) {
                message += 'Fair! Need more practice. 📚';
            } else {
                message += 'Keep studying! You can do better! 💪';
            }
            
            alert(message);
        }
    </script>
</body>
</html>
