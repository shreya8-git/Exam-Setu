<?php
require_once 'includes/config.php';
$page_title = 'Page Not Found';
include 'includes/header.php';
?>

<div class="row">
    <div class="col-12 text-center">
        <div class="py-5">
            <h1 class="display-1 text-muted">404</h1>
            <h2 class="mb-4">Page Not Found</h2>
            <p class="lead mb-4">The page you're looking for doesn't exist or has been moved.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>Go Home
                </a>
                <a href="exams.php" class="btn btn-outline-primary">
                    <i class="fas fa-book me-2"></i>Browse Exams
                </a>
                <a href="contact.php" class="btn btn-outline-secondary">
                    <i class="fas fa-envelope me-2"></i>Contact Us
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
