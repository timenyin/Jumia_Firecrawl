<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

class NotificationService {
    private static function getMailer() {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = getenv('SMTP_HOST') ?: 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('SMTP_USER') ?: 'user';
        $mail->Password   = getenv('SMTP_PASS') ?: 'pass';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = getenv('SMTP_PORT') ?: 2525;
        $mail->setFrom('no-reply@firelytics.com', 'FireflowAlerts');
        return $mail;
    }

    public static function sendResetEmail($toEmail, $name, $token) {
        try {
            $mail = self::getMailer();
            $mail->addAddress($toEmail, $name);
            $mail->isHTML(true);
            $mail->Subject = 'Reset Your FireflowPassword';
            
            $html = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: 'Inter', Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
                    .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
                    .header { background-color: #0f172a; padding: 30px; text-align: center; }
                    .header h1 { color: #ccff00; margin: 0; font-size: 24px; letter-spacing: -0.5px; }
                    .content { padding: 40px 30px; }
                    .content h2 { color: #0f172a; margin-top: 0; font-size: 20px; }
                    .content p { color: #475569; font-size: 16px; line-height: 1.6; }
                    .code-container { text-align: center; margin: 35px 0; background: #fef2f2; padding: 20px; border-radius: 8px; border: 2px dashed #fecaca; }
                    .code { font-family: 'ui-monospace', monospace; font-size: 32px; font-weight: 700; color: #dc2626; letter-spacing: 10px; }
                    .footer { background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 13px; color: #64748b; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Fireflow</h1>
                    </div>
                    <div class='content'>
                        <h2>Password Reset Request</h2>
                        <p>Hi {$name},</p>
                        <p>We received a request to reset your password. Please use the 6-digit reset code below to proceed:</p>
                        <div class='code-container'><span class='code'>{$token}</span></div>
                        <p style='font-size: 14px; color: #64748b;'>This code will expire in 60 seconds. If you didn't request this, you can safely ignore this email.</p>
                    </div>
                    <div class='footer'>&copy; " . date('Y') . " FireflowSystem. All rights reserved.</div>
                </div>
            </body>
            </html>";

            $mail->Body = $html;
            $mail->AltBody = "Hi {$name},\n\nYour Fireflowpassword reset code is: {$token}";
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: {$e->getMessage()}");
            return false;
        }
    }

    public static function sendVerificationEmail($toEmail, $name, $code) {
        try {
            $mail = self::getMailer();
            $mail->addAddress($toEmail, $name);
            $mail->isHTML(true);
            $mail->Subject = 'Verify Your FireflowAccount';

            $html = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: 'Inter', Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
                    .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
                    .header { background-color: #0f172a; padding: 30px; text-align: center; }
                    .header h1 { color: #ccff00; margin: 0; font-size: 24px; letter-spacing: -0.5px; }
                    .content { padding: 40px 30px; }
                    .content h2 { color: #0f172a; margin-top: 0; font-size: 20px; }
                    .content p { color: #475569; font-size: 16px; line-height: 1.6; }
                    .code-container { text-align: center; margin: 35px 0; background: #f1f5f9; padding: 20px; border-radius: 8px; border: 2px dashed #cbd5e1; }
                    .code { font-family: 'ui-monospace', monospace; font-size: 32px; font-weight: 700; color: #0f172a; letter-spacing: 10px; }
                    .footer { background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 13px; color: #64748b; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'><h1>Firelytics</h1></div>
                    <div class='content'>
                        <h2>Verify Your Email</h2>
                        <p>Hi {$name},</p>
                        <p>Thanks for joining Firelytics! Please use the 6-digit verification code below to complete your registration:</p>
                        <div class='code-container'><span class='code'>{$code}</span></div>
                        <p style='font-size: 14px; color: #64748b;'>If you didn't create an account with us, you can safely ignore this email.</p>
                    </div>
                    <div class='footer'>&copy; " . date('Y') . " FireflowDecision Engine. All rights reserved.</div>
                </div>
            </body>
            </html>";

            $mail->Body = $html;
            $mail->AltBody = "Hi {$name},\n\nYour Fireflowverification code is: {$code}";
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: {$e->getMessage()}");
            return false;
        }
    }

    public static function sendWelcomeEmail($toEmail, $name) {
        try {
            $mail = self::getMailer();
            $mail->addAddress($toEmail, $name);
            $mail->isHTML(true);
            $mail->Subject = 'Welcome to Fireflow🚀';

            $html = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: 'Inter', Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
                    .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
                    .header { background-color: #0f172a; padding: 30px; text-align: center; }
                    .header h1 { color: #ccff00; margin: 0; font-size: 24px; letter-spacing: -0.5px; }
                    .content { padding: 40px 30px; }
                    .content h2 { color: #0f172a; margin-top: 0; font-size: 20px; }
                    .content p { color: #475569; font-size: 16px; line-height: 1.6; }
                    .btn { display: inline-block; padding: 12px 24px; background-color: #ccff00; color: #0f172a; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 20px; }
                    .footer { background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 13px; color: #64748b; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'><h1>Fireflow</h1></div>
                    <div class='content'>
                        <h2>Welcome to the Decision Engine, {$name}!</h2>
                        <p>We're thrilled to have you on board. Fireflow is designed to help you make smarter e-commerce decisions with real-time data.</p>
                        <p>You've successfully connected your Google account. You can now start tracking products and setting up price alerts.</p>
                        <a href='http://localhost/Fireflow/index.php' class='btn'>Go to Dashboard</a>
                    </div>
                    <div class='footer'>&copy; " . date('Y') . " FireflowSystem. All rights reserved.</div>
                </div>
            </body>
            </html>";

            $mail->Body = $html;
            $mail->AltBody = "Hi {$name},\n\nWelcome to Fireflow! Your account is ready.";
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: {$e->getMessage()}");
            return false;
        }
    }

    public static function sendResetConfirmationEmail($toEmail, $name) {
        try {
            $mail = self::getMailer();
            $mail->addAddress($toEmail, $name);
            $mail->isHTML(true);
            $mail->Subject = 'Security Alert: Password Changed';

            $html = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: 'Inter', Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
                    .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
                    .header { background-color: #0f172a; padding: 30px; text-align: center; }
                    .header h1 { color: #ccff00; margin: 0; font-size: 24px; letter-spacing: -0.5px; }
                    .content { padding: 40px 30px; }
                    .content h2 { color: #0f172a; margin-top: 0; font-size: 20px; }
                    .content p { color: #475569; font-size: 16px; line-height: 1.6; }
                    .footer { background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 13px; color: #64748b; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'><h1>Fireflow</h1></div>
                    <div class='content'>
                        <h2>Password Updated Successfully</h2>
                        <p>Hi {$name},</p>
                        <p>Your password was successfully changed on " . date('M d, Y') . " at " . date('H:i') . ".</p>
                        <p>If you did not perform this action, please contact our support team immediately or reset your password again.</p>
                    </div>
                    <div class='footer'>&copy; " . date('Y') . " FireflowSystem. All rights reserved.</div>
                </div>
            </body>
            </html>";

            $mail->Body = $html;
            $mail->AltBody = "Hi {$name},\n\nYour Fireflowpassword was successfully updated.";
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: {$e->getMessage()}");
            return false;
        }
    }
}
