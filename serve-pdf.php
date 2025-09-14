<?php
require_once 'includes/config.php';

// Base directory for textbooks
$baseDir = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'Textbooks');

// Validate query parameter
$relative = isset($_GET['file']) ? $_GET['file'] : '';
if ($relative === '') {
    http_response_code(400);
    echo 'Missing file parameter';
    exit;
}

// Disallow directory traversal
if (strpos($relative, '..') !== false) {
    http_response_code(400);
    echo 'Invalid path';
    exit;
}

// Resolve path and ensure it is within the base directory
$targetPath = realpath($baseDir . DIRECTORY_SEPARATOR . $relative);
if ($targetPath === false || strpos($targetPath, $baseDir) !== 0) {
    http_response_code(404);
    echo 'File not found';
    exit;
}

// Ensure it is a PDF
if (strtolower(pathinfo($targetPath, PATHINFO_EXTENSION)) !== 'pdf') {
    http_response_code(400);
    echo 'Only PDF files can be served';
    exit;
}

// Check if file exists and is readable
if (!file_exists($targetPath) || !is_readable($targetPath)) {
    http_response_code(404);
    echo 'File not accessible';
    exit;
}

// Get file info
$fileSize = filesize($targetPath);
$fileName = basename($targetPath);

// Set proper headers for PDF serving
header('Content-Type: application/pdf');
header('Content-Length: ' . $fileSize);
header('Content-Disposition: inline; filename="' . $fileName . '"');
header('Cache-Control: public, max-age=3600');
header('Accept-Ranges: bytes');

// Clear any output buffers
while (ob_get_level()) {
    ob_end_clean();
}

// Read and output the file
readfile($targetPath);
exit;
