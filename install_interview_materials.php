<?php
/**
 * Interview Materials Database Installation Script
 * Run this file to set up the interview_materials table and sample data
 */

require_once 'includes/config.php';

$page_title = 'Install Interview Materials Database';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDBConnection();
        
        // Create interview_materials table
        $createTableSQL = "
        CREATE TABLE IF NOT EXISTS interview_materials (
            id INT PRIMARY KEY AUTO_INCREMENT,
            exam_id INT NOT NULL,
            title VARCHAR(200) NOT NULL,
            content TEXT NOT NULL,
            material_type ENUM('Question Bank', 'Tips', 'Mock Interview', 'Success Stories', 'Dos and Don\'ts', 'Other') DEFAULT 'Other',
            difficulty_level ENUM('Beginner', 'Intermediate', 'Advanced') DEFAULT 'Intermediate',
            is_featured BOOLEAN DEFAULT FALSE,
            tags VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
        )";
        
        $pdo->exec($createTableSQL);
        
        // Insert sample interview materials for UPSC Civil Services
        $upscMaterials = [
            [
                'exam_id' => 1,
                'title' => 'UPSC Interview: Common Questions and Answers',
                'content' => "Here are some frequently asked questions in UPSC interviews:\n\n1. Tell us about yourself?\n- Keep it concise, focus on your background, education, and why you chose civil services\n- Mention your achievements briefly\n- Show your passion for public service\n\n2. Why do you want to join civil services?\n- Emphasize your desire to serve the nation\n- Mention specific areas where you want to make a difference\n- Show understanding of the challenges and responsibilities\n\n3. What are your hobbies?\n- Choose hobbies that show your personality\n- Be prepared to discuss them in detail\n- Show how they help in stress management\n\n4. Current affairs questions\n- Stay updated with recent developments\n- Have opinions on major issues\n- Be balanced in your views\n\n5. Questions on your optional subject\n- Know your subject thoroughly\n- Be ready for cross-questions\n- Show analytical thinking",
                'material_type' => 'Question Bank',
                'difficulty_level' => 'Beginner',
                'is_featured' => 1,
                'tags' => 'UPSC, Interview, Common Questions, Preparation'
            ],
            [
                'exam_id' => 1,
                'title' => 'UPSC Interview: Dos and Don\'ts',
                'content' => "DOs:\n- Dress formally and professionally\n- Maintain good posture and eye contact\n- Be honest about what you don't know\n- Show confidence but not arrogance\n- Listen carefully to questions\n- Answer concisely and clearly\n- Show genuine interest in public service\n- Stay calm under pressure\n\nDON'Ts:\n- Don't argue with the panel\n- Don't give vague answers\n- Don't show overconfidence\n- Don't criticize government policies harshly\n- Don't be defensive\n- Don't use technical jargon unnecessarily\n- Don't show political bias\n- Don't rush through answers",
                'material_type' => 'Dos and Don\'ts',
                'difficulty_level' => 'Beginner',
                'is_featured' => 1,
                'tags' => 'UPSC, Interview, Etiquette, Tips'
            ],
            [
                'exam_id' => 1,
                'title' => 'UPSC Interview: Mock Interview Questions',
                'content' => "Mock Interview Session 1:\n\nPanel: Good morning. Please introduce yourself.\nCandidate: Good morning sir/ma'am. I am [Name], from [Place]. I completed my [Degree] from [University] and currently working as [Profession]. I have always been interested in public service and chose civil services to contribute to nation-building.\n\nPanel: What do you think about the current education system in India?\nCandidate: The Indian education system has both strengths and areas for improvement. On the positive side, we have institutions like IITs, IIMs, and central universities that produce world-class professionals. However, there are challenges like:\n- Quality of education in rural areas\n- Rote learning vs. critical thinking\n- Skill development and employability\n- Digital divide\n\nI believe we need to focus on holistic development, practical learning, and ensuring equal opportunities for all.",
                'material_type' => 'Mock Interview',
                'difficulty_level' => 'Intermediate',
                'is_featured' => 1,
                'tags' => 'UPSC, Mock Interview, Education System, Current Affairs'
            ]
        ];
        
        // Insert sample interview materials for KAS
        $kasMaterials = [
            [
                'exam_id' => 2,
                'title' => 'KAS Interview: Karnataka-Specific Questions',
                'content' => "KAS Interview: Karnataka-Focused Questions and Answers\n\n1. Tell us about Karnataka's administrative structure?\nKarnataka follows a three-tier administrative system:\n- State level: Chief Minister and Council of Ministers\n- District level: Deputy Commissioner (DC)\n- Taluk level: Tahsildar\n\n2. What are the major challenges in Karnataka?\n- Water scarcity and irrigation issues\n- Urban-rural development gap\n- Industrial development vs. environmental protection\n- Regional disparities between North and South Karnataka\n- Infrastructure development in rural areas\n\n3. How can you contribute to Karnataka's development?\n- Focus on local governance improvement\n- Promote sustainable development\n- Bridge urban-rural divide\n- Preserve cultural heritage\n- Support skill development programs\n\n4. Current issues in Karnataka?\n- Cauvery water dispute\n- Industrial development in Bengaluru\n- Rural infrastructure\n- Agricultural reforms\n- Tourism development",
                'material_type' => 'Question Bank',
                'difficulty_level' => 'Beginner',
                'is_featured' => 1,
                'tags' => 'KAS, Karnataka, Interview, Administration'
            ],
            [
                'exam_id' => 2,
                'title' => 'KAS Interview: Administrative Knowledge',
                'content' => "KAS Interview: Administrative Knowledge and Skills\n\n1. Constitutional Framework:\n- Understanding of federal structure\n- State government powers and functions\n- Local self-government (Panchayati Raj)\n- Administrative tribunals\n\n2. Karnataka Government Structure:\n- Governor's role and powers\n- Chief Minister and Council of Ministers\n- State Legislature\n- High Court and judicial system\n\n3. District Administration:\n- Deputy Commissioner's role\n- Revenue and law and order functions\n- Coordination with other departments\n- Public grievance redressal\n\n4. Development Programs:\n- Government schemes and programs\n- Implementation challenges\n- Monitoring and evaluation\n- Public participation\n\n5. Sample Questions:\n- How would you handle a law and order situation?\n- What is your approach to rural development?\n- How can you improve public service delivery?\n- Role of technology in administration",
                'material_type' => 'Tips',
                'difficulty_level' => 'Intermediate',
                'is_featured' => 1,
                'tags' => 'KAS, Administration, Karnataka, Interview'
            ]
        ];
        
        // Insert all materials
        $insertSQL = "INSERT INTO interview_materials (exam_id, title, content, material_type, difficulty_level, is_featured, tags) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($insertSQL);
        
        foreach ($upscMaterials as $material) {
            $stmt->execute([
                $material['exam_id'],
                $material['title'],
                $material['content'],
                $material['material_type'],
                $material['difficulty_level'],
                $material['is_featured'],
                $material['tags']
            ]);
        }
        
        foreach ($kasMaterials as $material) {
            $stmt->execute([
                $material['exam_id'],
                $material['title'],
                $material['content'],
                $material['material_type'],
                $material['difficulty_level'],
                $material['is_featured'],
                $material['tags']
            ]);
        }
        
        // Create indexes for better performance
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_interview_materials_exam_id ON interview_materials(exam_id)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_interview_materials_type ON interview_materials(material_type)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_interview_materials_featured ON interview_materials(is_featured)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_interview_materials_created ON interview_materials(created_at)");
        
        $success_message = "Interview materials database setup completed successfully!";
        
    } catch (Exception $e) {
        $error_message = "Error setting up database: " . $e->getMessage();
    }
}

// Check current status
$tableExists = false;
$materialCount = 0;

try {
    $pdo = getDBConnection();
    $tableExists = $pdo->query("SHOW TABLES LIKE 'interview_materials'")->rowCount() > 0;
    
    if ($tableExists) {
        $materialCount = $pdo->query("SELECT COUNT(*) FROM interview_materials")->fetchColumn();
    }
} catch (Exception $e) {
    $error_message = "Database connection error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="bi bi-database me-2"></i>Interview Materials Database Setup
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($success_message)): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="bi bi-check-circle me-2"></i><?php echo $success_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <h5>Current Status:</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Interview Materials Table
                                    <?php if ($tableExists): ?>
                                        <span class="badge bg-success">Exists</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Missing</span>
                                    <?php endif; ?>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Sample Materials
                                    <?php if ($tableExists && $materialCount > 0): ?>
                                        <span class="badge bg-success"><?php echo $materialCount; ?> materials</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">No materials</span>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </div>
                        
                        <?php if (!$tableExists || $materialCount == 0): ?>
                            <form method="POST" class="mb-4">
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-info-circle me-2"></i>What this will do:</h6>
                                    <ul class="mb-0">
                                        <li>Create the interview_materials table</li>
                                        <li>Insert sample interview preparation materials for UPSC and KAS</li>
                                        <li>Set up proper database indexes for performance</li>
                                        <li>Enable full functionality of the interview preparation page</li>
                                    </ul>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-database me-2"></i>Setup Interview Materials Database
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-success">
                                <h6><i class="bi bi-check-circle me-2"></i>Setup Complete!</h6>
                                <p class="mb-0">Your interview materials database is ready. You can now:</p>
                                <ul class="mb-0">
                                    <li>View comprehensive interview preparation materials</li>
                                    <li>Access UPSC and KAS specific content</li>
                                    <li>Use filters and search functionality</li>
                                    <li>Practice with mock interview questions</li>
                                </ul>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="interview-preparation.php" class="btn btn-success">
                                    <i class="bi bi-person-check me-2"></i>Go to Interview Preparation
                                </a>
                                <a href="index.php" class="btn btn-outline-primary">
                                    <i class="bi bi-house me-2"></i>Return to Homepage
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <hr class="my-4">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Manual Setup Option:</h6>
                                <p class="small text-muted">If you prefer to set up manually, download the SQL script and run it in your database.</p>
                                <a href="create_interview_materials_table.sql" class="btn btn-outline-secondary btn-sm" download>
                                    <i class="bi bi-download me-1"></i>Download SQL Script
                                </a>
                            </div>
                            <div class="col-md-6">
                                <h6>Need Help?</h6>
                                <p class="small text-muted">If you encounter any issues, check your database connection and ensure you have proper permissions.</p>
                                <a href="test_db.php" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-tools me-1"></i>Test Database Connection
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
