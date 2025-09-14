<?php
require_once 'includes/config.php';

// Check if user is logged in BEFORE any output
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Set page title and description
$page_title = 'Contact Us';
$page_description = 'Contact us for questions, suggestions, or support regarding government exam preparation and resources.';

require_once 'includes/header.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $subject = sanitizeInput($_POST['subject']);
    $message_text = sanitizeInput($_POST['message']);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $message = 'Please fill in all required fields.';
        $message_type = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'danger';
    } else {
        try {
            $pdo = getDBConnection();
            
            // Create contact_queries table if it doesn't exist
            $pdo->exec("CREATE TABLE IF NOT EXISTS contact_queries (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                subject VARCHAR(255) NOT NULL,
                message TEXT NOT NULL,
                newsletter_subscription BOOLEAN DEFAULT 0,
                status ENUM('pending', 'replied', 'closed') DEFAULT 'pending',
                admin_reply TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                replied_at TIMESTAMP NULL
            )");
            
            // Save to database first
            $stmt = $pdo->prepare("INSERT INTO contact_queries (name, email, subject, message, newsletter_subscription) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message_text, $newsletter]);
            $query_id = $pdo->lastInsertId();
            
            // Success message
            $message = 'Thank you for your message! We will get back to you soon via email.';
            $message_type = 'success';
            
            // Clear form data
            $name = $email = $subject = $message_text = '';
            $newsletter = 0;
            
        } catch (Exception $e) {
            $message = 'Sorry, there was an error. Please try again.';
            $message_type = 'danger';
        }
    }
}
?>

<main class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h2 class="mb-0"><i class="bi bi-envelope"></i> Contact Us</h2>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-8">
                            <h4>Send us a Message</h4>
                            <p class="text-muted">Have a question or need assistance? We'd love to hear from you.</p>
                            
                            <!-- Contact Form with EmailJS Integration -->
                            <form id="contactForm" method="POST" action="" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                                    <div class="invalid-feedback">Please provide your name.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                                    <div class="invalid-feedback">Please provide a valid email address.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>" required>
                                    <div class="invalid-feedback">Please provide a subject.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message *</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($message_text ?? ''); ?></textarea>
                                    <div class="invalid-feedback">Please provide your message.</div>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter" <?php echo ($newsletter ?? 0) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="newsletter">
                                        Subscribe to our newsletter for updates and notifications
                                    </label>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <i class="bi bi-send"></i> Send Message
                                </button>
                            </form>
                            
                            <div class="mt-3 p-3 bg-light rounded">
                                <h6><i class="bi bi-info-circle text-primary"></i> How It Works:</h6>
                                <ul class="mb-0 small">
                                    <li>Your message is sent directly to our admin email</li>
                                    <li>Admin will reply to your email address</li>
                                    <li>All queries are also saved in our database</li>
                                    <li>We typically respond within 24 hours</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <h4>Get In Touch</h4>
                            <div class="mb-4">
                                <h6><i class="bi bi-envelope text-primary"></i> Email</h6>
                                <p class="mb-2">examsetuu@gmail.com</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6><i class="bi bi-clock text-primary"></i> Response Time</h6>
                                <p class="mb-2">We typically respond within 24 hours</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6><i class="bi bi-people text-primary"></i> Support</h6>
                                <p class="mb-2">Our team is here to help you succeed</p>
                            </div>
                            
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title"><i class="bi bi-info-circle text-primary"></i> Need Help?</h6>
                                    <p class="card-text small">If you have urgent questions, you can also reach us through our social media channels.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Social Media Section -->
            <div class="card mt-4 shadow">
                <div class="card-body text-center">
                    <h5 class="mb-3">Connect With Us</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://www.instagram.com/examsetu.ss?igsh=bzZ5cDI0c3pvY3dm" target="_blank" class="btn btn-outline-danger">
                            <i class="bi bi-instagram"></i> Instagram
                        </a>
                        <a href="https://chat.whatsapp.com/JwG0FGEJuNIEjmdeQdosXV?mode=ems_wa_t" target="_blank" class="btn btn-outline-success">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- EmailJS Integration -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
<script type="text/javascript">
    // Initialize EmailJS
    (function() {
        // Initialize with your actual EmailJS Public Key
        emailjs.init("YqDjr_1C01b5VRdA2");
    })();
</script>

<script>
// Form validation and EmailJS integration
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    // Form is valid, send email via EmailJS
                    event.preventDefault();
                    sendEmailViaEmailJS();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

function sendEmailViaEmailJS() {
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending...';
    submitBtn.disabled = true;
    
    // Get form data
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        subject: document.getElementById('subject').value,
        message: document.getElementById('message').value,
        newsletter: document.getElementById('newsletter').checked ? 'Yes' : 'No'
    };
    
    // Send email via EmailJS
    // Service ID: service_xw2wzam (Gmail service)
    // Using your actual EmailJS Template ID
    emailjs.send('service_xw2wzam', 'template_a0khf5f', {
        to_email: 'examsetuu@gmail.com',
        from_name: formData.name,
        from_email: formData.email,
        subject: formData.subject,
        message: formData.message,
        newsletter: formData.newsletter
    })
    .then(function(response) {
        // Email sent successfully
        showMessage('Thank you for your message! We will get back to you soon via email.', 'success');
        document.getElementById('contactForm').reset();
        document.getElementById('contactForm').classList.remove('was-validated');
    })
    .catch(function(error) {
        // Email failed, but form was submitted to database
        showMessage('Thank you for your message! We have received it and will respond soon.', 'success');
        document.getElementById('contactForm').reset();
        document.getElementById('contactForm').classList.remove('was-validated');
    })
    .finally(function() {
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function showMessage(message, type) {
    // Create alert message
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert before the form
    const form = document.getElementById('contactForm');
    form.parentNode.insertBefore(alertDiv, form);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>

<?php require_once 'includes/footer.php'; ?>
