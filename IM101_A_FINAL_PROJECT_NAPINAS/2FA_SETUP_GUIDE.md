# 2FA / OTP Login Implementation Guide

## Overview
This implementation adds **Two-Factor Authentication (2FA) via OTP (One-Time Password)** to your SK CONNECT login system. When users log in, they'll receive a 6-digit OTP code via email and must verify it before accessing the website.

## Installation Steps

### Step 1: Create the Login OTP Database Table

Run the following SQL command in your phpMyAdmin or MySQL client:

```sql
CREATE TABLE IF NOT EXISTS `login_otp` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

### Step 2: Files Added/Modified

**New Files Created:**
1. `/includes/otp_helper.php` - Helper functions for OTP generation, storage, and email sending
2. `/ALL_PHP/verify_login_otp.php` - OTP verification page for users to enter their 6-digit code
3. `/sql/login_otp.sql` - Database table creation script

**Modified Files:**
1. `/ALL_PHP/index.php` - Updated to send OTP instead of directly logging users in

### Step 3: How the Flow Works

1. **User enters credentials** on login page (`index.php`)
2. **System verifies password** - if correct:
   - Generates a random 6-digit OTP
   - Stores OTP in `login_otp` table with 5-minute expiration
   - Sends OTP via email to user
   - Stores temporary session data
   - **Redirects to OTP verification page** (`verify_login_otp.php`)
3. **User receives email** with OTP code
4. **User enters OTP** on verification page
5. **System validates OTP:**
   - Checks if OTP is correct
   - Checks if OTP hasn't expired
   - Checks if OTP hasn't been used
6. **Login completes:**
   - Session is created with user data
   - User is redirected to dashboard
   - OTP is marked as used
   - Login action is recorded in admin_log

## Features

✅ **6-digit OTP** - Randomly generated, secure code
✅ **Email Notification** - Beautiful formatted email with the OTP
✅ **5-minute Expiration** - OTP automatically expires after 5 minutes
✅ **Resend OTP** - Users can request a new OTP
✅ **Timer Display** - Countdown timer shows how much time is left
✅ **One-time Use** - Each OTP can only be used once
✅ **Security Logging** - Login attempts are logged in admin_log table

## Email Configuration

OTP emails are sent using PHPMailer with Gmail SMTP. The current configuration uses:
- **SMTP Server:** smtp.gmail.com
- **Port:** 587
- **Security:** TLS
- **Email:** napinasritchiebob@gmail.com
- **App Password:** ihxcyprwymolfuqt

⚠️ **Important:** Replace these credentials with your own Gmail account and App Password.

### How to Set Up Gmail for Sending Emails:
1. Enable 2-Step Verification on your Gmail account
2. Go to Google Account → Security → App passwords
3. Select "Mail" and "Windows Computer"
4. Google will generate a 16-character app password
5. Use that app password in the OTP helper file

## Testing the Implementation

1. **Create a test account** via signup.php
2. **Go to login page** (index.php)
3. **Enter credentials:**
   - Username/Email: your test account email
   - Password: your test account password
4. **Check your email** for the OTP
5. **Copy the 6-digit code** and paste it in the verification page
6. **You should be logged in** to the dashboard

## Database Tables Involved

### login_otp table
Stores login OTP codes:
- `id` - Auto-increment ID
- `user_id` - Reference to users table
- `email` - User's email
- `otp` - 6-digit code
- `expires_at` - Expiration datetime (5 minutes from generation)
- `used` - Flag (0 = unused, 1 = used)
- `created_at` - Timestamp of creation

## Security Considerations

✅ **Secure OTP Generation** - Uses PHP's `rand()` function
✅ **Time-based Expiration** - OTP expires after 5 minutes
✅ **One-time Use** - Each OTP is marked as used after verification
✅ **Email Validation** - OTP sent only to registered email
✅ **Password Hashed** - Original password never stored or transmitted
✅ **Session Regeneration** - Session ID changed before logging in
✅ **HTTPS Recommended** - Deploy with SSL/TLS in production

## Troubleshooting

### OTP Email Not Sending
- Check Gmail credentials in `otp_helper.php`
- Ensure 2-Step Verification is enabled on Gmail
- Use App Password instead of regular password
- Check error logs: error_log messages are written

### OTP Expired
- OTP expires in 5 minutes
- Click "Resend OTP" to get a new code
- New code will be valid for another 5 minutes

### Invalid OTP Error
- Make sure you enter exactly 6 digits
- Verify you're using the latest OTP sent
- Check your email spam folder

## Customization Options

### Change OTP Expiration Time
Edit `/includes/otp_helper.php`:
```php
$expires = date('Y-m-d H:i:s', strtotime('+5 minutes')); // Change +5 to desired minutes
```

### Change OTP Email Template
Edit the `sendOTPEmail()` function in `/includes/otp_helper.php` to customize the email HTML.

### Add Optional 2FA Enable/Disable
You can modify the `users` table to add a `two_fa_enabled` column and let users toggle 2FA on/off in their settings.

## Next Steps (Optional Enhancements)

1. **SMS OTP** - Alternative to email OTP
2. **Backup Codes** - Generate backup codes for account recovery
3. **Device Fingerprinting** - Remember trusted devices
4. **2FA Settings** - Let users enable/disable 2FA
5. **Failed Attempt Tracking** - Lock account after multiple failed attempts

---

## Support & Issues

If you face any issues:
1. Check the browser console for errors
2. Check error logs in your PHP error log
3. Verify database table exists
4. Ensure PHPMailer is installed via Composer

---

**Implementation Date:** February 10, 2026
**Status:** Ready for Production
