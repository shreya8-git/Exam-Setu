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
    echo 'Only PDF files can be viewed';
    exit;
}

// Check if file exists and is readable
if (!file_exists($targetPath) || !is_readable($targetPath)) {
    http_response_code(404);
    echo 'File not accessible';
    exit;
}

$page_title = 'Read Textbook';
$fileName = basename($relative);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Read Textbook</title>
    <?php include 'includes/head.php'; ?>
    <!-- PDF.js library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js"></script>
    <style>
        html, body { 
            height: 100%; 
            margin: 0;
            padding: 0;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .pdf-container { 
            flex: 1;
            min-height: 500px;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        #pdf-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: auto;
        }
        #pdf-viewer {
            width: 100%;
            height: 100%;
            border: none;
        }
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            font-size: 18px;
            color: #666;
        }
        .error-message {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
            text-align: center;
            color: #dc3545;
        }
        .error-message i {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .pdf-controls {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.9);
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .pdf-controls button {
            margin: 0 5px;
            padding: 5px 10px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 3px;
            cursor: pointer;
        }
        .pdf-controls button:hover {
            background: #0056b3;
        }
        .pdf-controls button:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="flex-grow-1 d-flex flex-column">
        <div class="container-fluid py-3">
            <div class="container mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h5 mb-0"><i class="bi bi-eye me-2"></i>Reading: <?php echo htmlspecialchars($fileName); ?></h1>
                    <div>
                        <a class="btn btn-sm btn-outline-secondary me-2" href="textbooks.php">
                            <i class="bi bi-arrow-left me-1"></i>Back to Textbooks
                        </a>
                        <a class="btn btn-sm btn-success" href="download-pdf.php?file=<?php echo urlencode($relative); ?>" download>
                            <i class="bi bi-download me-1"></i>Download
                        </a>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <div class="card h-100">
                    <div class="pdf-container">
                        <div class="pdf-controls">
                            <button id="prev-page" disabled>Previous</button>
                            <span id="page-info">Page <span id="page-num">1</span> of <span id="page-count">1</span></span>
                            <button id="next-page" disabled>Next</button>
                            <button id="zoom-in">Zoom In</button>
                            <button id="zoom-out">Zoom Out</button>
                        </div>
                        <div id="pdf-content">
                            <div class="loading">
                                <i class="bi bi-hourglass-split me-2"></i>Loading PDF...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Set up PDF.js worker
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let pdfDoc = null;
        let pageNum = 1;
        let pageRendering = false;
        let pageNumPending = null;
        let scale = 1.5;
        let canvas = null;
        let ctx = null;

        // Get PDF file URL
        const pdfUrl = 'serve-pdf.php?file=<?php echo urlencode($relative); ?>';

        // Load the PDF
        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdfDoc_) {
            pdfDoc = pdfDoc_;
            document.getElementById('page-count').textContent = pdfDoc.numPages;
            
            // Initial/first page rendering
            renderPage(pageNum);
        }).catch(function(error) {
            console.error('Error loading PDF:', error);
            document.getElementById('pdf-content').innerHTML = `
                <div class="error-message">
                    <i class="bi bi-exclamation-triangle"></i>
                    <h3>Error Loading PDF</h3>
                    <p>Unable to load the PDF file. Please try again or download the file instead.</p>
                    <a href="download-pdf.php?file=<?php echo urlencode($relative); ?>" class="btn btn-primary">
                        <i class="bi bi-download me-1"></i>Download PDF
                    </a>
                </div>
            `;
        });

        function renderPage(num) {
            pageRendering = true;
            
            // Get page
            pdfDoc.getPage(num).then(function(page) {
                // Create canvas
                if (!canvas) {
                    canvas = document.createElement('canvas');
                    ctx = canvas.getContext('2d');
                    document.getElementById('pdf-content').innerHTML = '';
                    document.getElementById('pdf-content').appendChild(canvas);
                }

                const viewport = page.getViewport({scale: scale});
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // Render PDF page into canvas context
                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                
                const renderTask = page.render(renderContext);

                // Wait for rendering to finish
                renderTask.promise.then(function() {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        // New page rendering is pending
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });

            // Update page counters
            document.getElementById('page-num').textContent = num;
            
            // Update button states
            document.getElementById('prev-page').disabled = num <= 1;
            document.getElementById('next-page').disabled = num >= pdfDoc.numPages;
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        function onPrevPage() {
            if (pageNum <= 1) {
                return;
            }
            pageNum--;
            queueRenderPage(pageNum);
        }

        function onNextPage() {
            if (pageNum >= pdfDoc.numPages) {
                return;
            }
            pageNum++;
            queueRenderPage(pageNum);
        }

        function onZoomIn() {
            scale += 0.2;
            queueRenderPage(pageNum);
        }

        function onZoomOut() {
            if (scale <= 0.5) return;
            scale -= 0.2;
            queueRenderPage(pageNum);
        }

        // Event listeners
        document.getElementById('prev-page').addEventListener('click', onPrevPage);
        document.getElementById('next-page').addEventListener('click', onNextPage);
        document.getElementById('zoom-in').addEventListener('click', onZoomIn);
        document.getElementById('zoom-out').addEventListener('click', onZoomOut);
    </script>
</body>
</html>


