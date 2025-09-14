<?php
/**
 * XAMPP Mail Setup Helper
 * This script helps configure XAMPP to send emails through Gmail SMTP
 */

echo "<h2>XAMPP Mail Setup Helper</h2>";

// Check current mail settings
echo "<h3>Current Mail Settings:</h3>";
echo "<p><strong>SMTP:</strong> " . ini_get('SMTP') . "</p>";
echo "<p><strong>SMTP Port:</strong> " . ini_get('smtp_port') . "</p>";
echo "<p><strong>Sendmail Path:</strong> " . ini_get('sendmail_path') . "</p>";

echo "<h3>Step-by-Step Setup Instructions:</h3>";

echo "<h4>Step 1: Configure php.ini</h4>";
echo "<ol>";
echo "<li>Open XAMPP Control Panel</li>";
echo "<li>Click 'Config' button for Apache</li>";
echo "<li>Select 'php.ini'</li>";
echo "<li>Press Ctrl+F and search for '[mail function]'</li>";
echo "<li>Update these lines:</li>";
echo "</ol>";
echo "<pre style='background:#f5f5f5; padding:10px; border:1px solid #ddd;'>";
echo "[mail function]
SMTP = localhost
smtp_port = 25
sendmail_from = noreply@localhost
sendmail_path = \"C:\\xampp\\sendmail\\sendmail.exe\" -t</pre>";

echo "<h4>Step 2: Configure sendmail.ini</h4>";
echo "<ol>";
echo "<li>Go to folder: <strong>C:\\xampp\\sendmail\\</strong></li>";
echo "<li>Open <strong>sendmail.ini</strong> in Notepad</li>";
echo "<li>Replace the entire content with:</li>";
echo "</ol>";
echo "<pre style='background:#f5f5f5; padding:10px; border:1px solid #ddd;'>";
echo "[sendmail]
smtp_server=smtp.gmail.com
smtp_port=587
smtp_ssl=tls
auth_username=examsetuu@gmail.com
auth_password=YOUR_APP_PASSWORD_HERE
force_sender=examsetuu@gmail.com
hostname=localhost</pre>";

echo "<h4>Step 3: Get Gmail App Password</h4>";
echo "<ol>";
echo "<li>Go to <a href='https://myaccount.google.com/' target='_blank'>Google Account Settings</a></li>";
echo "<li>Click 'Security' in the left menu</li>";
echo "<li>Enable '2-Step Verification' if not already enabled</li>";
echo "<li>Go to 'App passwords' (under 2-Step Verification)</li>";
echo "<li>Select 'Mail' and 'Other (Custom name)'</li>";
echo "<li>Enter 'XAMPP' as the name</li>";
echo "<li>Click 'Generate'</li>";
echo "<li>Copy the 16-character password</li>";
echo "<li>Replace 'YOUR_APP_PASSWORD_HERE' in sendmail.ini with this password</li>";
echo "</ol>";

echo "<h4>Step 4: Restart Services</h4>";
echo "<ol>";
echo "<li>Stop Apache in XAMPP Control Panel</li>";
echo "<li>Start Apache again</li>";
echo "<li>Wait 30 seconds for services to restart</li>";
echo "</ol>";

echo "<h3>Test Email Function:</h3>";
if (isset($_POST['test_email'])) {
    $to = 'examsetuu@gmail.com';
    $subject = 'Test Email from XAMPP - ' . date('Y-m-d H:i:s');
    $message = "This is a test email to verify mail configuration.
    
    Sent from: " . $_SERVER['HTTP_HOST'] . "
    Time: " . date('Y-m-d H:i:s') . "
    
    If you receive this email, your configuration is working!";
    
    $headers = "From: noreply@" . $_SERVER['HTTP_HOST'] . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    
    // Suppress warnings for clean output
    error_reporting(0);
    $result = @mail($to, $subject, $message, $headers);
    
    if ($result) {
        echo "<p style='color:green; font-weight:bold;'>✅ Test email sent successfully!</p>";
        echo "<p>Check your Gmail inbox (and spam folder) for the test email.</p>";
    } else {
        echo "<p style='color:red; font-weight:bold;'>❌ Test email failed.</p>";
        echo "<p><strong>Common issues:</strong></p>";
        echo "<ul>";
        echo "<li>Gmail app password not configured correctly</li>";
        echo "<li>2-Step Verification not enabled</li>";
        echo "<li>Apache not restarted after configuration</li>";
        echo "<li>Firewall blocking port 587</li>";
        echo "</ul>";
        echo "<p><strong>Next steps:</strong></p>";
        echo "<ol>";
        echo "<li>Double-check your Gmail app password</li>";
        echo "<li>Restart Apache in XAMPP Control Panel</li>";
        echo "<li>Try the test again</li>";
        echo "</ol>";
    }
}

echo "<form method='post'>";
echo "<button type='submit' name='test_email' style='background:#007bff; color:white; padding:15px 30px; border:none; border-radius:5px; font-size:16px; font-weight:bold;'>Send Test Email</button>";
echo "</form>";

echo "<h3>Alternative Solution (Works Now):</h3>";
echo "<p>While you configure email, all contact queries are automatically saved to the database and can be viewed in the admin panel:</p>";
echo "<p><a href='admin/contact_queries.php' target='_blank' style='background:#28a745; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;'>📧 View Contact Queries</a></p>";
echo "<p><a href='admin/email_notifications.php' target='_blank' style='background:#17a2b8; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;'>📬 View Email Logs</a></p>";

echo "<h3>Quick Troubleshooting:</h3>";
echo "<div style='background:#f8f9fa; padding:15px; border-left:4px solid #007bff; margin:20px 0;'>";
echo "<h4>If emails still don't work:</h4>";
echo "<ul>";
echo "<li><strong>Check Gmail:</strong> Make sure 2-Step Verification is enabled</li>";
echo "<li><strong>App Password:</strong> Generate a new app password specifically for 'Mail'</li>";
echo "<li><strong>Restart Apache:</strong> Always restart Apache after changing php.ini</li>";
echo "<li><strong>Check Spam:</strong> Test emails might go to spam folder</li>";
echo "<li><strong>Use Admin Panel:</strong> All queries are saved in database regardless of email status</li>";
echo "</ul>";
echo "</div>";
?>
