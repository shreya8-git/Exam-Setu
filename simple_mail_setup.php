<?php
/**
 * Simple Mail Setup - No 2-Step Verification Required
 * This will try to send emails using XAMPP's default mail server
 */

echo "<h2>Simple Mail Setup - No 2-Step Verification Required</h2>";

echo "<div style='background:#e7f3ff; padding:20px; border-radius:10px; margin:20px 0;'>";
echo "<h3>🎯 What This Does:</h3>";
echo "<p>This setup will try to send emails using XAMPP's built-in mail server without requiring Gmail app passwords or 2-step verification.</p>";
echo "</div>";

// Check current mail settings
echo "<h3>Current Mail Settings:</h3>";
echo "<p><strong>SMTP:</strong> " . ini_get('SMTP') . "</p>";
echo "<p><strong>SMTP Port:</strong> " . ini_get('smtp_port') . "</p>";
echo "<p><strong>Sendmail Path:</strong> " . ini_get('sendmail_path') . "</p>";

echo "<h3>Simple Configuration Steps:</h3>";
echo "<ol>";
echo "<li><strong>Open XAMPP Control Panel</strong></li>";
echo "<li><strong>Click 'Config' → 'php.ini'</strong></li>";
echo "<li><strong>Search for '[mail function]' (Ctrl+F)</strong></li>";
echo "<li><strong>Update these lines:</strong></li>";
echo "</ol>";

echo "<pre style='background:#f5f5f5; padding:15px; border:1px solid #ddd; border-radius:5px;'>";
echo "[mail function]
SMTP = localhost
smtp_port = 25
sendmail_from = noreply@localhost
sendmail_path = \"C:\\xampp\\sendmail\\sendmail.exe\" -t</pre>";

echo "<h3>Test Email Function:</h3>";
if (isset($_POST['test_email'])) {
    $to = 'examsetuu@gmail.com';
    $subject = 'Test Email from Contact Form - ' . date('Y-m-d H:i:s');
    $message = "This is a test email from your contact form.
    
    Sent from: " . $_SERVER['HTTP_HOST'] . "
    Time: " . date('Y-m-d H:i:s') . "
    
    If you receive this email, your contact form will work!";
    
    // Try multiple header configurations
    $headers1 = "From: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
    $headers1 .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    $headers2 = "From: noreply@localhost\r\n";
    $headers2 .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Suppress warnings
    error_reporting(0);
    
    // Try first configuration
    $result1 = @mail($to, $subject, $message, $headers1);
    
    if ($result1) {
        echo "<p style='color:green; font-weight:bold; font-size:18px;'>✅ Test email sent successfully!</p>";
        echo "<p>Check your Gmail inbox (and spam folder) for the test email.</p>";
        echo "<p>Your contact form should now work properly!</p>";
    } else {
        // Try second configuration
        $result2 = @mail($to, $subject, $message, $headers2);
        
        if ($result2) {
            echo "<p style='color:green; font-weight:bold; font-size:18px;'>✅ Test email sent successfully!</p>";
            echo "<p>Check your Gmail inbox (and spam folder) for the test email.</p>";
            echo "<p>Your contact form should now work properly!</p>";
        } else {
            echo "<p style='color:red; font-weight:bold; font-size:18px;'>❌ Test email failed.</p>";
            echo "<p><strong>Don't worry! Here's what to do:</strong></p>";
            echo "<div style='background:#fff3cd; padding:15px; border-radius:5px; border:1px solid #ffeaa7; margin:15px 0;'>";
            echo "<h4>📋 Next Steps:</h4>";
            echo "<ol>";
            echo "<li><strong>Restart Apache:</strong> Stop and start Apache in XAMPP Control Panel</li>";
            echo "<li><strong>Wait 1 minute</strong> for services to restart</li>";
            echo "<li><strong>Try the test again</strong> using the button below</li>";
            echo "<li><strong>Check Gmail spam folder</strong> - test emails often go there</li>";
            echo "</ol>";
            echo "</div>";
            
            echo "<div style='background:#d1ecf1; padding:15px; border-radius:5px; border:1px solid #bee5eb; margin:15px 0;'>";
            echo "<h4>💡 Alternative Solution:</h4>";
            echo "<p>Even if emails don't work, all contact form submissions are saved to the database and can be viewed in the admin panel:</p>";
            echo "<p><a href='admin/contact_queries.php' target='_blank' style='background:#28a745; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;'>📧 View Contact Queries</a></p>";
            echo "</div>";
        }
    }
}

echo "<form method='post'>";
echo "<button type='submit' name='test_email' style='background:#007bff; color:white; padding:15px 30px; border:none; border-radius:5px; font-size:16px; font-weight:bold; cursor:pointer;'>Send Test Email</button>";
echo "</form>";

echo "<h3>Quick Troubleshooting:</h3>";
echo "<div style='background:#f8f9fa; padding:15px; border-left:4px solid #007bff; margin:20px 0;'>";
echo "<h4>If emails still don't work:</h4>";
echo "<ul>";
echo "<li><strong>Restart Apache:</strong> Always restart Apache after changing php.ini</li>";
echo "<li><strong>Check Spam:</strong> Test emails often go to Gmail spam folder</li>";
echo "<li><strong>Wait 1-2 minutes:</strong> After restarting Apache, wait before testing</li>";
echo "<li><strong>Use Admin Panel:</strong> All queries are saved in database regardless of email status</li>";
echo "</ul>";
echo "</div>";

echo "<h3>Current Status:</h3>";
echo "<div style='background:#d4edda; padding:15px; border-radius:5px; border:1px solid #c3e6cb; margin:20px 0;'>";
echo "<p><strong>✅ Working Now:</strong></p>";
echo "<ul>";
echo "<li>Contact form saves all queries to database</li>";
echo "<li>Admin can view and reply to all queries</li>";
echo "<li>No data loss regardless of email status</li>";
echo "<li>Clean user experience with no errors</li>";
echo "</ul>";
echo "</div>";
?>
