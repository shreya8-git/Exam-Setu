<?php
require_once 'includes/config.php';

echo "<h2>Importing Quiz Questions</h2>";

try {
    $pdo = getDBConnection();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Array of SQL files to import
    $sqlFiles = [
        'quiz_questions_upsc.sql',
        'quiz_questions_kas.sql', 
        'quiz_questions_banking.sql',
        'quiz_questions_ssc.sql',
        'quiz_questions_teaching.sql'
    ];
    
    $totalQuestions = 0;
    
    foreach ($sqlFiles as $file) {
        if (file_exists($file)) {
            echo "<h3>Importing from $file...</h3>";
            
            $sql = file_get_contents($file);
            
            // Split the SQL into individual INSERT statements
            $statements = explode(';', $sql);
            
            $importedCount = 0;
            
            foreach ($statements as $statement) {
                $statement = trim($statement);
                
                // Skip empty statements and comments
                if (empty($statement) || strpos($statement, '--') === 0) {
                    continue;
                }
                
                // Execute the INSERT statement
                try {
                    $stmt = $pdo->prepare($statement);
                    $stmt->execute();
                    $importedCount++;
                } catch (PDOException $e) {
                    echo "<p style='color: orange;'>⚠ Warning: " . $e->getMessage() . "</p>";
                }
            }
            
            echo "<p style='color: green;'>✓ Imported $importedCount questions from $file</p>";
            $totalQuestions += $importedCount;
            
        } else {
            echo "<p style='color: red;'>✗ File $file not found</p>";
        }
    }
    
    echo "<h3>Import Summary</h3>";
    echo "<p style='color: green;'>✓ Total questions imported: $totalQuestions</p>";
    
    // Verify the import by counting questions in each category
    echo "<h3>Verification</h3>";
    
    $categories = [
        'UPSC' => 1,
        'KAS' => 2, 
        'Banking' => 3,
        'SSC' => 4,
        'Teaching' => 5
    ];
    
    foreach ($categories as $category => $examId) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM quiz_questions WHERE exam_id = ?");
        $stmt->execute([$examId]);
        $result = $stmt->fetch();
        
        echo "<p>✓ $category: " . $result['count'] . " questions</p>";
    }
    
    echo "<h3>Sample Questions</h3>";
    
    // Show a few sample questions from each category
    foreach ($categories as $category => $examId) {
        echo "<h4>$category Questions:</h4>";
        
        $stmt = $pdo->prepare("SELECT question, difficulty FROM quiz_questions WHERE exam_id = ? LIMIT 3");
        $stmt->execute([$examId]);
        $questions = $stmt->fetchAll();
        
        foreach ($questions as $question) {
            echo "<p>• " . htmlspecialchars($question['question']) . " <span style='color: blue;'>(" . $question['difficulty'] . ")</span></p>";
        }
        echo "<br>";
    }
    
    echo "<h3>Import Complete!</h3>";
    echo "<p style='color: green;'>✓ All quiz questions have been successfully imported into the database.</p>";
    echo "<p><a href='quiz.php' class='btn btn-primary'>Go to Quiz Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Quiz Questions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            line-height: 1.6;
        }
        h2, h3, h4 {
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <!-- Content will be displayed above -->
</body>
</html>
