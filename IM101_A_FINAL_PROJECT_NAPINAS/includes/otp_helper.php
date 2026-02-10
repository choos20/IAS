<?php
// OTP Helper Functions
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Generate a 6-digit OTP
function generateOTP() {
    return strval(rand(100000, 999999));
}

// Send OTP via email
function sendOTPEmail($email, $fullname, $otp) {
    try {
        require __DIR__ . '/../vendor/autoload.php';
        
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'napinasritchiebob@gmail.com';
        $mail->Password   = 'ihxcyprwymolfuqt';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        
        $mail->setFrom('napinasritchiebob@gmail.com', 'SK CONNECT - Security');
        $mail->addAddress($email, $fullname);
        
        $mail->isHTML(true);
        $mail->Subject = '🔐 Your SK CONNECT Login Code';
        $mail->Body = "
            <div style='font-family: Poppins, Arial; background: #f5f5f5; padding: 20px; border-radius: 8px;'>
                <h2 style='color: #0056a6;'>Login Verification</h2>
                <p>Hi <strong>$fullname</strong>,</p>
                <p>You're signing in to your SK CONNECT account. To complete your login, please use this verification code:</p>
                <div style='background: #e63b2e; color: white; padding: 20px; border-radius: 8px; text-align: center; margin: 20px 0;'>
                    <h1 style='margin: 0; font-size: 32px; letter-spacing: 5px;'>$otp</h1>
                </div>
                <p><strong>This code expires in 5 minutes.</strong></p>
                <p style='color: #666; font-size: 12px;'>If you didn't try to log in, please ignore this email or change your password immediately.</p>
                <hr style='border: none; border-top: 1px solid #ddd; margin: 20px 0;'>
                <p style='color: #999; font-size: 12px;'>– The SK CONNECT Security Team</p>
            </div>
        ";
        
        return $mail->send();
    } catch (Exception $e) {
        error_log("OTP Email failed: " . $e->getMessage());
        return false;
    }
}

// Store OTP in database
function storeLoginOTP($conn, $user_id, $email, $otp) {
    $expires = date('Y-m-d H:i:s', strtotime('+5 minutes'));
    
    $stmt = $conn->prepare("INSERT INTO login_otp (user_id, email, otp, expires_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $email, $otp, $expires);
    
    return $stmt->execute();
}

// Verify OTP
function verifyLoginOTP($conn, $user_id, $otp) {
    $stmt = $conn->prepare("
        SELECT * FROM login_otp 
        WHERE user_id = ? AND otp = ? AND used = 0 
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->bind_param("is", $user_id, $otp);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Check if OTP is expired
        if (strtotime($row['expires_at']) >= time()) {
            // Mark OTP as used
            $updateStmt = $conn->prepare("UPDATE login_otp SET used = 1 WHERE id = ?");
            $updateStmt->bind_param("i", $row['id']);
            $updateStmt->execute();
            return true;
        }
    }
    
    return false;
}

// Clean up old OTPs (optional maintenance)
function cleanupOldOTPs($conn) {
    $stmt = $conn->prepare("DELETE FROM login_otp WHERE expires_at < NOW() OR (used = 1 AND created_at < DATE_SUB(NOW(), INTERVAL 1 DAY))");
    return $stmt->execute();
}
?>
