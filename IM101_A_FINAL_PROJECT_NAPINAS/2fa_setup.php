<?php
/**
 * 2FA/OTP Setup Script
 * Run this once to set up the login_otp table automatically
 * After running, you can delete this file or use it to verify setup
 */

session_start();
require __DIR__ . '/includes/db.php';

$status = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_2fa'])) {
    // Create login_otp table
    $sql = "CREATE TABLE IF NOT EXISTS `login_otp` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `email` varchar(255) NOT NULL,
        `otp` varchar(6) NOT NULL,
        `expires_at` datetime NOT NULL,
        `used` tinyint(1) DEFAULT 0,
        `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`),
        KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

    if ($conn->query($sql) === TRUE) {
        $status = "✅ login_otp table created successfully!";
    } else {
        $error = "❌ Error creating table: " . $conn->error;
    }
}

// Check if table already exists
$check_table = $conn->query("SHOW TABLES LIKE 'login_otp'");
$table_exists = $check_table->num_rows > 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Setup - SK CONNECT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', system-ui, Arial, sans-serif;
            background: linear-gradient(135deg, #e63b2e, #ffd166, #0056a6);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
            padding: 50px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 32px;
            color: #0056a6;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 16px;
        }

        .status-box {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .status-success {
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            color: #2e7d32;
        }

        .status-error {
            background: #ffebee;
            border-left: 4px solid #f44336;
            color: #c62828;
        }

        .status-warning {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            color: #e65100;
        }

        .checklist {
            background: #f5f5f5;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .checklist h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .checklist-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 15px;
        }

        .checklist-item:last-child {
            border-bottom: none;
        }

        .check-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .check-icon.done {
            background: #4caf50;
            color: white;
        }

        .check-icon.pending {
            background: #ffc107;
            color: white;
        }

        .check-icon.error {
            background: #f44336;
            color: white;
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        button {
            padding: 14px 30px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', Arial, sans-serif;
        }

        .btn-primary {
            background: linear-gradient(45deg, #e63b2e, #0056a6);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(230, 59, 46, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
            border: 2px solid #ddd;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .info-section {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #0056a6;
            margin-bottom: 20px;
        }

        .info-section h4 {
            color: #0056a6;
            margin-bottom: 10px;
        }

        .info-section p {
            color: #0056a6;
            margin: 8px 0;
            font-size: 14px;
            line-height: 1.6;
        }

        code {
            background: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }

        .success-message {
            text-align: center;
            padding: 30px;
            background: #e8f5e9;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success-message h2 {
            color: #2e7d32;
            margin-bottom: 10px;
        }

        .success-message p {
            color: #558b2f;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 2FA Setup</h1>
            <p>Two-Factor Authentication Configuration</p>
        </div>

        <?php if ($status): ?>
            <div class="status-box status-success">
                <?php echo $status; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="status-box status-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="checklist">
            <h3>📋 Setup Checklist</h3>
            
            <div class="checklist-item">
                <div class="check-icon <?php echo $table_exists ? 'done' : 'pending'; ?>">
                    <?php echo $table_exists ? '✓' : '1'; ?>
                </div>
                <div>
                    <strong><?php echo $table_exists ? '[Complete]' : '[Pending]'; ?> Create login_otp Table</strong>
                    <p style="margin: 5px 0 0 0; color: #666; font-size: 13px;">
                        <?php echo $table_exists ? 'login_otp table exists in database.' : 'Click button below to create the table.'; ?>
                    </p>
                </div>
            </div>

            <div class="checklist-item">
                <div class="check-icon done">✓</div>
                <div>
                    <strong>[Complete] Files Added</strong>
                    <p style="margin: 5px 0 0 0; color: #666; font-size: 13px;">
                        All necessary files have been created:<br>
                        • <code>includes/otp_helper.php</code><br>
                        • <code>ALL_PHP/verify_login_otp.php</code>
                    </p>
                </div>
            </div>

            <div class="checklist-item">
                <div class="check-icon done">✓</div>
                <div>
                    <strong>[Complete] Index.php Updated</strong>
                    <p style="margin: 5px 0 0 0; color: #666; font-size: 13px;">
                        Login page now sends OTP after password verification.
                    </p>
                </div>
            </div>

            <div class="checklist-item">
                <div class="check-icon pending">2</div>
                <div>
                    <strong>[Required] Configure Email Settings</strong>
                    <p style="margin: 5px 0 0 0; color: #666; font-size: 13px;">
                        Update Gmail credentials in <code>includes/otp_helper.php</code>:
                    </p>
                </div>
            </div>
        </div>

        <div class="info-section">
            <h4>⚙️ Email Configuration Required</h4>
            <p><strong>File to edit:</strong> <code>includes/otp_helper.php</code></p>
            <p>Find these lines and update with your Gmail credentials:</p>
            <p style="margin-top: 10px; padding: 10px; background: #fff; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 12px;">
                $mail->Username = 'your-email@gmail.com';<br>
                $mail->Password = 'your-app-password';
            </p>
            <p style="margin-top: 10px;"><strong>How to get App Password:</strong></p>
            <ol style="margin-left: 20px; color: #0056a6;">
                <li>Go to Google Account security settings</li>
                <li>Enable 2-Step Verification</li>
                <li>Create "App passwords"</li>
                <li>Copy the 16-character password provided</li>
            </ol>
        </div>

        <?php if (!$table_exists): ?>
        <form method="POST">
            <div class="button-group">
                <button type="submit" name="setup_2fa" class="btn-primary">Create login_otp Table</button>
            </div>
        </form>
        <?php else: ?>
        <div class="success-message">
            <h2>✅ Setup Complete!</h2>
            <p>The login_otp table has been created successfully.</p>
            <p><strong>Next Step:</strong> Configure your email settings in <code>includes/otp_helper.php</code></p>
        </div>

        <div class="button-group">
            <a href="ALL_PHP/index.php" style="text-decoration: none;">
                <button class="btn-primary">Go to Login Page</button>
            </a>
            <a href="2FA_SETUP_GUIDE.md" style="text-decoration: none;">
                <button class="btn-secondary">View Setup Guide</button>
            </a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
