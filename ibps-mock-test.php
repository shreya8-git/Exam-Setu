<?php
require_once 'includes/config.php';

$page_title = 'IBPS PO Mock Test - Prelims';

// Get questions from database
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE exam_id = 3 ORDER BY id LIMIT 100");
$stmt->execute();
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If no questions in database, use hardcoded questions
if (empty($questions)) {
    $questions = [
        [
            'id' => 1,
            'question' => 'What is the full form of IBPS?',
            'option_a' => 'Indian Banking Personnel Selection',
            'option_b' => 'Institute of Banking Personnel Selection',
            'option_c' => 'Indian Banking and Personnel Services',
            'option_d' => 'Institute of Banking and Personnel Services',
            'correct_answer' => 'B',
            'explanation' => 'IBPS stands for Institute of Banking Personnel Selection.',
            'difficulty' => 'Easy'
        ],
        [
            'id' => 2,
            'question' => 'Which of the following is NOT a function of RBI?',
            'option_a' => 'Monetary Policy',
            'option_b' => 'Banking Regulation',
            'option_c' => 'Fiscal Policy',
            'option_d' => 'Currency Management',
            'correct_answer' => 'C',
            'explanation' => 'Fiscal Policy is the responsibility of the Government, not RBI.',
            'difficulty' => 'Medium'
        ],
        [
            'id' => 3,
            'question' => 'What is the current repo rate in India (as of 2025)?',
            'option_a' => '6.25%',
            'option_b' => '6.50%',
            'option_c' => '6.75%',
            'option_d' => '7.00%',
            'correct_answer' => 'B',
            'explanation' => 'The current repo rate is 6.50% as set by RBI.',
            'difficulty' => 'Medium'
        ],
        [
            'id' => 4,
            'question' => 'Which bank is known as the "Banker to the Government"?',
            'option_a' => 'SBI',
            'option_b' => 'RBI',
            'option_c' => 'HDFC Bank',
            'option_d' => 'ICICI Bank',
            'correct_answer' => 'B',
            'explanation' => 'RBI is known as the Banker to the Government.',
            'difficulty' => 'Easy'
        ],
        [
            'id' => 5,
            'question' => 'What does NPA stand for in banking?',
            'option_a' => 'Non-Performing Asset',
            'option_b' => 'Non-Payment Account',
            'option_c' => 'National Payment Authority',
            'option_d' => 'New Payment Account',
            'correct_answer' => 'A',
            'explanation' => 'NPA stands for Non-Performing Asset.',
            'difficulty' => 'Easy'
        ]
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="IBPS PO Mock Test with questions on Reasoning, Quantitative Aptitude, English Language, and General Awareness.">
    
    <?php include 'includes/head.php'; ?>
    
    <style>
        .question-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 20px;
            background: #fff;
        }
        
        .question-number {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 15px;
            display: inline-block;
        }
        
        .options {
            margin-top: 15px;
        }
        
        .option {
            padding: 10px 15px;
            margin: 5px 0;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .option:hover {
            background: #f8f9fa;
        }
        
        .option.selected {
            background: #28a745;
            color: white;
            border-color: #28a745;
        }
        
        .option.correct {
            background: #28a745;
            color: white;
            border-color: #28a745;
        }
        
        .option.incorrect {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }
        
        .explanation {
            margin-top: 15px;
            padding: 15px;
            background: #e9ecef;
            border-radius: 5px;
            display: none;
        }
        
        .timer {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            z-index: 1000;
        }
        
        .test-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        
        .submit-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="test-header">
        <div class="container">
            <h1 class="text-center mb-3">
                <i class="bi bi-bank me-2"></i>
                IBPS PO Mock Test
            </h1>
            <p class="text-center mb-0">Prelims - 100 Questions</p>
        </div>
    </div>
    
    <div class="timer" id="timer">
        <i class="bi bi-clock me-2"></i>
        <span id="timeLeft">01:00:00</span>
    </div>
    
    <div class="container my-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Instructions
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li><strong>Total Questions:</strong> 100</li>
                            <li><strong>Time Limit:</strong> 1 hour</li>
                            <li><strong>Marks per question:</strong> 1</li>
                            <li><strong>Negative marking:</strong> -0.25 per wrong answer</li>
                            <li><strong>Total Marks:</strong> 100</li>
                        </ul>
                    </div>
                </div>
                
                <form id="mockTestForm">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="question-card" id="question-<?php echo $question['id']; ?>">
                            <div class="question-number">Q<?php echo $index + 1; ?></div>
                            
                            <div class="question-text">
                                <p class="mb-3"><?php echo htmlspecialchars($question['question']); ?></p>
                            </div>
                            
                            <div class="options">
                                <div class="option" data-question="<?php echo $question['id']; ?>" data-option="A">
                                    <strong>A.</strong> <?php echo htmlspecialchars($question['option_a']); ?>
                                </div>
                                <div class="option" data-question="<?php echo $question['id']; ?>" data-option="B">
                                    <strong>B.</strong> <?php echo htmlspecialchars($question['option_b']); ?>
                                </div>
                                <div class="option" data-question="<?php echo $question['id']; ?>" data-option="C">
                                    <strong>C.</strong> <?php echo htmlspecialchars($question['option_c']); ?>
                                </div>
                                <div class="option" data-question="<?php echo $question['id']; ?>" data-option="D">
                                    <strong>D.</strong> <?php echo htmlspecialchars($question['option_d']); ?>
                                </div>
                            </div>
                            
                            <div class="explanation" id="explanation-<?php echo $question['id']; ?>">
                                <strong>Explanation:</strong> <?php echo htmlspecialchars($question['explanation']); ?>
                            </div>
                            
                            <input type="hidden" name="answers[<?php echo $question['id']; ?>]" id="answer-<?php echo $question['id']; ?>" value="">
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="text-center mb-5">
                        <button type="submit" class="btn btn-success btn-lg submit-btn">
                            <i class="bi bi-check-circle me-2"></i>
                            Submit Test
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Timer functionality
        let timeLeft = 60 * 60; // 1 hour in seconds
        const timerElement = document.getElementById('timeLeft');
        
        function updateTimer() {
            const hours = Math.floor(timeLeft / 3600);
            const minutes = Math.floor((timeLeft % 3600) / 60);
            const seconds = timeLeft % 60;
            
            timerElement.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                alert('Time is up! Submitting test automatically.');
                submitTest();
                return;
            }
            
            timeLeft--;
            setTimeout(updateTimer, 1000);
        }
        
        // Option selection
        document.querySelectorAll('.option').forEach(option => {
            option.addEventListener('click', function() {
                const questionId = this.dataset.question;
                const selectedOption = this.dataset.option;
                
                // Remove selected class from other options in same question
                document.querySelectorAll(`[data-question="${questionId}"]`).forEach(opt => {
                    opt.classList.remove('selected');
                });
                
                // Add selected class to clicked option
                this.classList.add('selected');
                
                // Update hidden input
                document.getElementById(`answer-${questionId}`).value = selectedOption;
            });
        });
        
        // Form submission
        document.getElementById('mockTestForm').addEventListener('submit', function(e) {
            e.preventDefault();
            submitTest();
        });
        
        function submitTest() {
            const answers = {};
            let answeredCount = 0;
            
            document.querySelectorAll('input[name^="answers"]').forEach(input => {
                const questionId = input.name.match(/\[(\d+)\]/)[1];
                const answer = input.value;
                answers[questionId] = answer;
                if (answer) answeredCount++;
            });
            
            if (answeredCount === 0) {
                alert('Please answer at least one question before submitting.');
                return;
            }
            
            // Calculate results
            let correctAnswers = 0;
            let totalMarks = 0;
            
            <?php foreach ($questions as $question): ?>
                const question<?php echo $question['id']; ?>Answer = answers['<?php echo $question['id']; ?>'];
                if (question<?php echo $question['id']; ?>Answer === '<?php echo $question['correct_answer']; ?>') {
                    correctAnswers++;
                    totalMarks += 1;
                } else if (question<?php echo $question['id']; ?>Answer) {
                    totalMarks -= 0.25;
                }
            <?php endforeach; ?>
            
            // Show results
            const resultHtml = `
                <div class="modal fade" id="resultModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Test Results</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <div class="card bg-primary text-white">
                                            <div class="card-body">
                                                <h3>${correctAnswers}</h3>
                                                <p>Correct Answers</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-success text-white">
                                            <div class="card-body">
                                                <h3>${totalMarks.toFixed(2)}</h3>
                                                <p>Total Marks</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-info text-white">
                                            <div class="card-body">
                                                <h3>${answeredCount}</h3>
                                                <p>Questions Attempted</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="ibps-mock-test.php" class="btn btn-primary">Take Test Again</a>
                                    <a href="resources.php" class="btn btn-success">View Study Resources</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', resultHtml);
            new bootstrap.Modal(document.getElementById('resultModal')).show();
        }
        
        // Start timer
        updateTimer();
    </script>
</body>
</html>
