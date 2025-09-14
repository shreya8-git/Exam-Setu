<?php
require_once 'includes/config.php';
$page_title = 'Footer Test';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Test - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main {
            flex: 1 0 auto;
            margin-top: 1rem;
        }
        
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="container my-4">
        <div class="row">
            <div class="col-12">
                <h1>Footer Test Page</h1>
                <p>This page is designed to test if the footer is properly positioned at the bottom.</p>
                
                <!-- Add some content to make the page longer -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Test Content</h5>
                        <p class="card-text">This is some test content to ensure the page has enough height to test the footer positioning.</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">More Test Content</h5>
                        <p class="card-text">Additional content to make the page longer and test the sticky footer behavior.</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Even More Content</h5>
                        <p class="card-text">More content to ensure the footer stays at the bottom of the viewport when there's not enough content.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
