<?php
require_once 'includes/config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Base directory for textbooks
$baseDir = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'Textbooks');

// Log the request for debugging
error_log("Download request: " . $_SERVER['REQUEST_URI']);
error_log("Base directory: " . $baseDir);

// Validate query parameter
$relative = isset($_GET['file']) ? $_GET['file'] : '';
if ($relative === '') {
    error_log("Missing file parameter");
    http_response_code(400);
    echo 'Missing file parameter';
    exit;
}

error_log("Requested file: " . $relative);

// Disallow directory traversal
if (strpos($relative, '..') !== false) {
    error_log("Directory traversal attempt: " . $relative);
    http_response_code(400);
    echo 'Invalid path';
    exit;
}

// Resolve path and ensure it is within the base directory
$targetPath = realpath($baseDir . DIRECTORY_SEPARATOR . $relative);
error_log("Target path: " . $targetPath);

if ($targetPath === false || strpos($targetPath, $baseDir) !== 0) {
    error_log("File not found or outside base directory. Target: " . $targetPath . ", Base: " . $baseDir);
    http_response_code(404);
    echo 'File not found';
    exit;
}

// Ensure it is a PDF
if (strtolower(pathinfo($targetPath, PATHINFO_EXTENSION)) !== 'pdf') {
    error_log("Non-PDF file requested: " . $targetPath);
    http_response_code(400);
    echo 'Only PDF files can be downloaded';
    exit;
}

// Check if file exists and is readable
if (!file_exists($targetPath) || !is_readable($targetPath)) {
    error_log("File not accessible: " . $targetPath);
    http_response_code(404);
    echo 'File not accessible';
    exit;
}

// Get file info
$fileSize = filesize($targetPath);
$fileName = basename($targetPath);

error_log("Serving file: " . $fileName . " (Size: " . $fileSize . " bytes)");

// Set proper headers for PDF download
header('Content-Type: application/pdf');
header('Content-Length: ' . $fileSize);
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

// Clear any output buffers
while (ob_get_level()) {
    ob_end_clean();
}

// Read and output the file
readfile($targetPath);
exit;
