@echo off
echo ========================================
echo XAMPP Sendmail Configuration Helper
echo ========================================
echo.

echo This script will help you configure sendmail.ini for Gmail SMTP.
echo.
echo Before running this script, make sure you have:
echo 1. Gmail 2-Step Verification enabled
echo 2. A Gmail App Password generated
echo.

set /p app_password="Enter your Gmail App Password (16 characters): "

if "%app_password%"=="" (
    echo Error: App password cannot be empty.
    pause
    exit /b 1
)

echo.
echo Creating sendmail.ini configuration...
echo.

set sendmail_path=C:\xampp\sendmail\sendmail.ini

echo [sendmail] > "%sendmail_path%"
echo smtp_server=smtp.gmail.com >> "%sendmail_path%"
echo smtp_port=587 >> "%sendmail_path%"
echo smtp_ssl=tls >> "%sendmail_path%"
echo auth_username=examsetuu@gmail.com >> "%sendmail_path%"
echo auth_password=%app_password% >> "%sendmail_path%"
echo force_sender=examsetuu@gmail.com >> "%sendmail_path%"
echo hostname=localhost >> "%sendmail_path%"

echo.
echo ========================================
echo Configuration Complete!
echo ========================================
echo.
echo sendmail.ini has been configured with:
echo - SMTP Server: smtp.gmail.com
echo - Port: 587
echo - Username: examsetuu@gmail.com
echo - App Password: %app_password%
echo.
echo Next steps:
echo 1. Restart Apache in XAMPP Control Panel
echo 2. Test email at: http://localhost/exam%%20setu/xampp_mail_setup.php
echo.
pause
