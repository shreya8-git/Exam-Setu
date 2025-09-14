<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    redirect('login.php');
}

// Configuration
$textbooksBaseDir = __DIR__ . DIRECTORY_SEPARATOR . 'Textbooks';
$textbooksBaseUrl = 'Textbooks'; // relative to web root

// Ensure Textbooks directory exists
if (!is_dir($textbooksBaseDir)) {
    mkdir($textbooksBaseDir, 0755, true);
    error_log("Created Textbooks directory: " . $textbooksBaseDir);
}

// Helper: Scan textbooks directory recursively and group PDFs by subject (top-level subfolder name)
function listTextbooksBySubject(string $baseDir, string $baseUrl): array {
    $subjectsToBooks = [];

    if (!is_dir($baseDir)) {
        return $subjectsToBooks;
    }

    $directoryIterator = new RecursiveDirectoryIterator($baseDir, FilesystemIterator::SKIP_DOTS);
    $iterator = new RecursiveIteratorIterator($directoryIterator);

    foreach ($iterator as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }

        $extension = strtolower($fileInfo->getExtension());
        if ($extension !== 'pdf') {
            continue;
        }

        $filePath = $fileInfo->getPathname();
        $relativePath = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $filePath);
        $relativeUrl = str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);

        // Subject is the first segment of the relative path (top-level folder); if none, use 'General'
        $pathSegments = explode(DIRECTORY_SEPARATOR, $relativePath);
        $subject = count($pathSegments) > 1 ? $pathSegments[0] : 'General';
        
        // Debug: Log the path processing
        error_log("Processing file: " . $filePath);
        error_log("Relative path: " . $relativePath);
        error_log("Subject: " . $subject);

        // File display name without extension
        $displayName = pathinfo($fileInfo->getFilename(), PATHINFO_FILENAME);

        // Build web URL for file
        $fileUrl = $baseUrl . '/' . $relativeUrl;

        // Build viewer URL (use query param; we'll validate in the viewer)
        $viewerUrl = 'textbook-viewer.php?file=' . urlencode($relativeUrl);

        // Size in MB with 2 decimals
        $sizeBytes = $fileInfo->getSize();
        $sizeMB = $sizeBytes > 0 ? number_format($sizeBytes / (1024 * 1024), 2) . ' MB' : '—';

        $subjectsToBooks[$subject][] = [
            'name' => $displayName,
            'file_url' => $fileUrl,
            'viewer_url' => $viewerUrl,
            'relative_path' => $relativePath,
            'size' => $sizeMB,
        ];
    }

    // Sort subjects alphabetically and items by name
    ksort($subjectsToBooks, SORT_NATURAL | SORT_FLAG_CASE);
    foreach ($subjectsToBooks as &$items) {
        usort($items, function ($a, $b) {
            return strcasecmp($a['name'], $b['name']);
        });
    }

    return $subjectsToBooks;
}

$subjects = listTextbooksBySubject($textbooksBaseDir, $textbooksBaseUrl);

// Debug: Log the subjects and file paths
error_log("Textbooks base directory: " . $textbooksBaseDir);
error_log("Textbooks base URL: " . $textbooksBaseUrl);
error_log("Subjects found: " . print_r($subjects, true));

$page_title = 'Textbooks';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Textbooks Library</title>
    <meta name="description" content="Read and download textbooks by subject for UPSC, KAS and more.">
    <?php include 'includes/head.php'; ?>
    <style>
        .file-actions .btn { white-space: nowrap; }
    </style>
    </head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container my-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-2"><i class="bi bi-journal-text me-2"></i>Textbooks Library</h1>
                <p class="text-muted mb-0">Browse subjects and read or download available textbooks (PDF).</p>
                
                <!-- Test download link -->
                <div class="alert alert-info mt-3">
                    <strong>Test Download:</strong> 
                    <a href="download-pdf.php?file=upsc/NCERT-Class-12-Economics-Part-1.pdf" class="btn btn-sm btn-success">
                        <i class="bi bi-download me-1"></i>Test Download NCERT Class 12 Economics
                    </a>
                </div>
            </div>
        </div>

        <?php if (empty($subjects)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>No textbooks found. Add PDF files under the <code>Textbooks/</code> directory.
            </div>
        <?php else: ?>
            <?php foreach ($subjects as $subjectName => $books): ?>
                <section class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0"><i class="bi bi-journal-bookmark me-2"></i><?php echo htmlspecialchars($subjectName); ?></h2>
                        <span class="badge bg-secondary"><?php echo count($books); ?> files</span>
                    </div>

                    <div class="card">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="min-width: 220px;">Title</th>
                                        <th>Size</th>
                                        <th class="text-end" style="min-width: 220px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($books as $book): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($book['name']); ?></td>
                                            <td><?php echo htmlspecialchars($book['size']); ?></td>
                                            <td class="text-end file-actions">
                                                <a class="btn btn-sm btn-primary me-2" href="<?php echo htmlspecialchars($book['viewer_url']); ?>" target="_blank">
                                                    <i class="bi bi-eye me-1"></i>Read
                                                </a>
                                                <a class="btn btn-sm btn-outline-success" href="download-pdf.php?file=<?php echo urlencode($book['relative_path']); ?>" download>
                                                    <i class="bi bi-download me-1"></i>Download
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


