<?php
class EmailHelper {
    public static function send($to, $subject, $message) {
        if (empty($to)) {
            return false;
        }

        // HTML Email Template
        $htmlMessage = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #374151; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
                .header { background: linear-gradient(to right, #4f46e5, #7c3aed); padding: 24px; text-align: center; }
                .header h1 { color: #ffffff; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -0.5px; }
                .content { padding: 40px 24px; background-color: #ffffff; border: 1px solid #e5e7eb; border-top: none; }
                .footer { text-align: center; padding: 24px; font-size: 13px; color: #6b7280; background-color: #f9fafb; border: 1px solid #e5e7eb; border-top: none; }
                .btn { display: inline-block; padding: 12px 24px; background-color: #4f46e5; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: 600; margin: 20px 0; }
                .alert-icon { font-size: 24px; margin-bottom: 10px; display: inline-block; }
            </style>
        </head>
        <body style="background-color: #f3f4f6; padding: 20px;">
            <div class="container">
                <div class="header">
                    <h1>' . SITENAME . '</h1>
                </div>
                <div class="content">
                    ' . $message . '
                </div>
                <div class="footer">
                    <p>&copy; ' . date('Y') . ' ' . SITENAME . '. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ';

        // Headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= 'From: ' . SITENAME . ' <no-reply@' . $_SERVER['HTTP_HOST'] . '>' . "\r\n";
        $headers .= 'X-Mailer: PHP/' . phpversion();

        // Use standard mail function (Localhost might utilize Sendmail or similar)
        // For production, PHPMailer or SwiftMailer is recommended
        return mail($to, $subject, $htmlMessage, $headers);
    }
}
