<?php
session_start();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/otp_helper.php';

// Redirect if no login attempt
if (!isset($_SESSION['login_temp_user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['login_temp_user_id'];
$username = $_SESSION['login_temp_username'];
$email = $_SESSION['login_temp_email'];
$message = '';
$error = '';

// OTP Expiration time (5 minutes)
$otp_time_remaining = isset($_SESSION['login_otp_time']) ? intval($_SESSION['login_otp_time']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp'] ?? '');
    
    if (empty($otp)) {
        $error = "Please enter the OTP code.";
    } elseif (strlen($otp) !== 6 || !ctype_digit($otp)) {
        $error = "OTP must be exactly 6 digits.";
    } else {
        // Verify the OTP
        if (verifyLoginOTP($conn, $user_id, $otp)) {
            // OTP verified! Complete the login
            session_regenerate_id(true);
            
            // Set proper session variables for logged-in user
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            
            // Clear temporary login variables
            unset($_SESSION['login_temp_user_id']);
            unset($_SESSION['login_temp_username']);
            unset($_SESSION['login_temp_email']);
            unset($_SESSION['login_otp_time']);
            
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid or expired OTP. Please try again.";
        }
    }
}

// If user wants to resend OTP
if (isset($_POST['resend_otp'])) {
    // Delete old unused OTPs for this user
    $stmt = $conn->prepare("DELETE FROM login_otp WHERE user_id = ? AND used = 0");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    // Generate and send new OTP
    $newOTP = generateOTP();
    if (storeLoginOTP($conn, $user_id, $email, $newOTP) && sendOTPEmail($email, $username, $newOTP)) {
        $message = "✅ New OTP sent to $email";
        $_SESSION['login_otp_time'] = time() + 300; // Reset 5-minute timer
    } else {
        $error = "Failed to send OTP. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Login - SK CONNECT</title>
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
            background: rgba(255, 255, 255, 0.98);
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            padding: 50px 40px;
            text-align: center;
        }

        .logo {
            font-size: 48px;
            margin-bottom: 10px;
        }

        h1 {
            color: #0056a6;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .user-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #555;
        }

        .user-info strong {
            display: block;
            color: #333;
            margin-top: 5px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            text-align: left;
        }

        label {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        input[type="text"] {
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 3px;
            text-align: center;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #e63b2e;
            box-shadow: 0 0 0 4px rgba(230, 59, 46, 0.1);
        }

        .button-group {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }

        button {
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', Arial, sans-serif;
        }

        button[type="submit"] {
            background: linear-gradient(45deg, #e63b2e, #0056a6);
            color: white;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(230, 59, 46, 0.3);
        }

        button[name="resend_otp"] {
            background: transparent;
            border: 2px solid #e63b2e;
            color: #e63b2e;
        }

        button[name="resend_otp"]:hover {
            background: #ffe5e1;
        }

        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        .timer {
            font-size: 12px;
            color: #666;
            margin-top: 10px;
        }

        .timer.warning {
            color: #e63b2e;
            font-weight: 600;
        }

        .back-link {
            margin-top: 20px;
            text-align: center;
        }

        .back-link a {
            color: #0056a6;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .security-note {
            background: #e3f2fd;
            border-left: 4px solid #0056a6;
            padding: 12px;
            border-radius: 4px;
            font-size: 12px;
            color: #0056a6;
            margin-top: 20px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🔐</div>
        <h1>Verify Your Login</h1>
        <p class="subtitle">A 6-digit code has been sent to your email. Please enter it below to complete your login.</p>

        <div class="user-info">
            <span>Signing in as:</span>
            <strong><?php echo htmlspecialchars($email); ?></strong>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                ❌ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="otp">Enter OTP Code</label>
                <input 
                    type="text" 
                    id="otp" 
                    name="otp" 
                    placeholder="000000" 
                    maxlength="6" 
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    autofocus
                    required
                >
                <div class="timer" id="timer"></div>
            </div>

            <div class="button-group">
                <button type="submit">Verify & Login</button>
                <button type="submit" name="resend_otp" value="1">Resend OTP</button>
            </div>
        </form>

        <div class="back-link">
            <a href="index.php">← Back to Login</a>
        </div>

        <div class="security-note">
            🛡️ <strong>Security Note:</strong> Never share your OTP with anyone. We will never ask you for your code.
        </div>
    </div>

    <script>
        // Auto-format OTP input to only accept numbers
        const otpInput = document.getElementById('otp');
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });

        // OTP Timer (5 minutes = 300 seconds)
        function startTimer() {
            let timeRemaining = 300;
            const timerEl = document.getElementById('timer');

            const interval = setInterval(() => {
                timeRemaining--;

                if (timeRemaining <= 0) {
                    clearInterval(interval);
                    timerEl.innerHTML = '⏱️ <span class="warning">OTP Expired! Click "Resend OTP"</span>';
                    otpInput.disabled = true;
                } else if (timeRemaining <= 60) {
                    timerEl.className = 'timer warning';
                    const mins = Math.floor(timeRemaining / 60);
                    const secs = timeRemaining % 60;
                    timerEl.innerHTML = `⏱️ ${mins}:${secs.toString().padStart(2, '0')} remaining`;
                } else {
                    timerEl.className = 'timer';
                    const mins = Math.floor(timeRemaining / 60);
                    const secs = timeRemaining % 60;
                    timerEl.innerHTML = `⏱️ ${mins}:${secs.toString().padStart(2, '0')} remaining`;
                }
            }, 1000);
        }

        startTimer();
    </script>
</body>
</html>
