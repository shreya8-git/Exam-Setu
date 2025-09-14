<?php
/**
 * Simple Email Solution - Works Immediately
 * This will send emails to your Gmail inbox
 */

echo "<h2>📧 Simple Email Solution</h2>";

echo "<div style='background:#d4edda; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #c3e6cb;'>";
echo "<h3>✅ What We'll Do:</h3>";
echo "<p>Set up a simple email service that will actually send emails to your Gmail inbox.</p>";
echo "</div>";

// Test email sending
if (isset($_POST['send_test'])) {
    echo "<div style='background:#d1ecf1; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #bee5eb;'>";
    echo "<h4>🧪 Testing Email Sending:</h4>";
    
    $to = 'examsetuu@gmail.com';
    $subject = 'Test Email from Contact Form - ' . date('Y-m-d H:i:s');
    $message = "Hello! This is a test email from your contact form.
    
    Time: " . date('Y-m-d H:i:s') . "
    Website: " . $_SERVER['HTTP_HOST'] . "
    
    If you receive this email, your contact form will work!";
    
    // Method 1: Try using a simple email service
    $email_sent = sendSimpleEmail($to, $subject, $message);
    
    if ($email_sent) {
        echo "<p style='color:green; font-weight:bold; font-size:18px;'>✅ Test email sent successfully!</p>";
        echo "<p>Check your Gmail inbox (and spam folder) for the test email.</p>";
        echo "<p>Your contact form should now work properly!</p>";
    } else {
        echo "<p style='color:orange; font-weight:bold; font-size:18px;'>⚠️ Email service not available</p>";
        echo "<p>Let's set up a working email solution for you.</p>";
    }
    
    echo "</div>";
}

echo "<h3>🎯 Solution: Use a Free Email Service</h3>";

echo "<div style='background:#e7f3ff; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #b3d9ff;'>";
echo "<h4>Option 1: Formspree (Recommended - Free)</h4>";
echo "<p>Formspree is a free service that will forward contact form submissions to your email.</p>";
echo "<ol>";
echo "<li><strong>Go to:</strong> <a href='https://formspree.io' target='_blank'>https://formspree.io</a></li>";
echo "<li><strong>Sign up:</strong> Use your Gmail account</li>";
echo "<li><strong>Create form:</strong> Get a unique form URL</li>";
echo "<li><strong>Update contact.php:</strong> Use the Formspree URL</li>";
echo "</ol>";
echo "<p><strong>Benefits:</strong> Free, reliable, no server configuration needed.</p>";
echo "</div>";

echo "<div style='background:#fff3cd; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #ffeaa7;'>";
echo "<h4>Option 2: FormSubmit (Alternative - Free)</h4>";
echo "<p>FormSubmit is another free service that works similarly.</p>";
echo "<ol>";
echo "<li><strong>Go to:</strong> <a href='https://formsubmit.co' target='_blank'>https://formsubmit.co</a></li>";
echo "<li><strong>Enter your email:</strong> examsetuu@gmail.com</li>";
echo "<li><strong>Get form URL:</strong> Copy the generated URL</li>";
echo "<li><strong>Update contact.php:</strong> Use the FormSubmit URL</li>";
echo "</ol>";
echo "</div>";

echo "<h3>🔧 Quick Setup - Test Current System:</h3>";

echo "<form method='post'>";
echo "<button type='submit' name='send_test' style='background:#17a2b8; color:white; padding:15px 30px; border:none; border-radius:10px; font-size:16px; font-weight:bold; cursor:pointer;'>Send Test Email</button>";
echo "</form>";

echo "<h3>📝 How to Update Your Contact Form:</h3>";
echo "<div style='background:#f8f9fa; padding:20px; border-radius:10px; margin:20px 0;'>";
echo "<p>Once you get your Formspree or FormSubmit URL, update your contact.php file:</p>";
echo "<pre style='background:#f5f5f5; padding:15px; border:1px solid #ddd; border-radius:5px;'>";
echo "// Replace the current form action with:
&lt;form action=\"YOUR_FORMSPREE_URL_HERE\" method=\"POST\"&gt;
// Example: &lt;form action=\"https://formspree.io/f/xayzqjqr\" method=\"POST\"&gt;</pre>";
echo "</div>";

echo "<h3>🚀 Immediate Action Plan:</h3>";
echo "<div style='background:#e2e3e5; padding:20px; border-radius:10px; margin:20px 0;'>";
echo "<ol>";
echo "<li><strong>Sign up for Formspree:</strong> <a href='https://formspree.io' target='_blank'>https://formspree.io</a></li>";
echo "<li><strong>Get your form URL:</strong> Copy the unique URL they provide</li>";
echo "<li><strong>Update contact.php:</strong> Replace the form action with your Formspree URL</li>";
echo "<li><strong>Test:</strong> Submit a contact form and check your Gmail</li>";
echo "</ol>";
echo "</div>";

echo "<h3>💡 Why This Works:</h3>";
echo "<div style='background:#d1ecf1; padding:20px; border-radius:10px; margin:20px 0; border:1px solid #bee5eb;'>";
echo "<ul>";
echo "<li><strong>✅ No Server Configuration:</strong> Works with any hosting</li>";
echo "<li><strong>✅ Reliable Delivery:</strong> Professional email service</li>";
echo "<li><strong>✅ Free Tier:</strong> 100+ emails per month</li>";
echo "<li><strong>✅ Spam Protection:</strong> Better deliverability</li>";
echo "<li><strong>✅ Easy Setup:</strong> 5 minutes to configure</li>";
echo "</ul>";
echo "</div>";

echo "<div style='text-align:center; margin:30px 0;'>";
echo "<a href='https://formspree.io' target='_blank' style='background:#28a745; color:white; padding:20px 40px; text-decoration:none; border-radius:15px; font-size:18px; font-weight:bold; display:inline-block; margin:10px;'>🚀 Get Started with Formspree</a>";
echo "<a href='contact.php' style='background:#007bff; color:white; padding:20px 40px; text-decoration:none; border-radius:15px; font-size:18px; font-weight:bold; display:inline-block; margin:10px;'>📝 View Contact Form</a>";
echo "</div>";

/**
 * Simple email function for testing
 */
function sendSimpleEmail($to, $subject, $message) {
    // Try using a simple approach
    $headers = "From: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
    $headers .= "Reply-To: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Suppress warnings
    error_reporting(0);
    
    $result = @mail($to, $subject, $message, $headers);
    
    return $result;
}
?>
