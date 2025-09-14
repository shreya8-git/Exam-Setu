<?php
require_once 'includes/config.php';

echo "<h2>Database Connection Test</h2>";

try {
    $pdo = getDBConnection();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Test if tables exist
    $tables = ['categories', 'exams', 'quiz_questions'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✓ Table '$table' exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Table '$table' does not exist</p>";
        }
    }
    
    // Test categories table
    echo "<h3>Categories Table:</h3>";
    $stmt = $pdo->query("SELECT * FROM categories LIMIT 5");
    $categories = $stmt->fetchAll();
    if (count($categories) > 0) {
        echo "<p style='color: green;'>✓ Categories table has data</p>";
        foreach ($categories as $cat) {
            echo "- " . $cat['name'] . "<br>";
        }
    } else {
        echo "<p style='color: orange;'>⚠ Categories table is empty</p>";
    }
    
    // Test exams table
    echo "<h3>Exams Table:</h3>";
    $stmt = $pdo->query("SELECT e.*, c.name as category_name FROM exams e JOIN categories c ON e.category_id = c.id LIMIT 5");
    $exams = $stmt->fetchAll();
    if (count($exams) > 0) {
        echo "<p style='color: green;'>✓ Exams table has data</p>";
        foreach ($exams as $exam) {
            echo "- " . $exam['name'] . " (Category: " . $exam['category_name'] . ")<br>";
        }
    } else {
        echo "<p style='color: orange;'>⚠ Exams table is empty</p>";
    }
    
    // Test quiz_questions table
    echo "<h3>Quiz Questions Table:</h3>";
    $stmt = $pdo->query("SELECT qq.*, e.name as exam_name, c.name as category_name FROM quiz_questions qq JOIN exams e ON qq.exam_id = e.id JOIN categories c ON e.category_id = c.id LIMIT 5");
    $questions = $stmt->fetchAll();
    if (count($questions) > 0) {
        echo "<p style='color: green;'>✓ Quiz questions table has data</p>";
        foreach ($questions as $q) {
            echo "- " . substr($q['question'], 0, 50) . "... (Exam: " . $q['exam_name'] . ", Category: " . $q['category_name'] . ")<br>";
        }
    } else {
        echo "<p style='color: orange;'>⚠ Quiz questions table is empty</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>
