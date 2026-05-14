# Local Email Setup Guide for Heartifact

## Problem
In local development (XAMPP), PHP's mail() function tries to connect to a local SMTP server on port 25, which is usually not configured. This causes interview invitation emails to fail.

## Solutions

### Option 1: MailHog (Recommended for Local Development)

**What is MailHog?**
MailHog is a local email testing tool that catches all outgoing emails and displays them in a web interface.

**Installation:**
1. Download MailHog from: https://github.com/mailhog/MailHog/releases
2. Extract and run `MailHog.exe` (Windows) or `./MailHog` (Mac/Linux)
3. MailHog will start on http://localhost:1025 (SMTP) and http://localhost:8025 (Web UI)

**Configure PHP:**
1. Edit your `php.ini` file (usually in `C:\xampp\php\php.ini`)
2. Find and update these lines:
   ```ini
   [mail function]
   SMTP = localhost
   smtp_port = 1025
   sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t -i"
   ```

**Alternative for MailHog (simpler):**
```ini
[mail function]
SMTP = localhost
smtp_port = 1025
; Comment out sendmail_path
; sendmail_path = 
```

### Option 2: Configure Gmail SMTP with Sendmail

**Step 1: Create a Gmail App Password**
1. Go to Google Account settings → Security → 2-Step Verification → App passwords
2. Generate a new app password for "Mail"

**Step 2: Configure sendmail.ini**
1. Edit `C:\xampp\sendmail\sendmail.ini`
2. Update these settings:
   ```ini
   smtp_server=smtp.gmail.com
   smtp_port=587
   auth_username=your-email@gmail.com
   auth_password=your-app-password
   ```

**Step 3: Configure php.ini**
```ini
[mail function]
sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t -i"
```

### Option 3: Mailtrap.io (Cloud Service)

1. Sign up at https://mailtrap.io/
2. Get your SMTP credentials from the dashboard
3. Configure php.ini with Mailtrap SMTP settings

## Testing

After configuration:
1. Restart Apache in XAMPP
2. Go to HR Dashboard → "Test Email System"
3. Enter your email and test
4. If using MailHog, check http://localhost:8025 for caught emails

## Production

For production servers:
- Configure proper SMTP settings
- Set up SPF/DKIM records
- Use a reliable email service (SendGrid, AWS SES, etc.)

## Troubleshooting

**Common Issues:**
- "Failed to connect to mailserver": SMTP server not running or wrong port
- "Permission denied": sendmail binary not executable
- Emails not arriving: Check spam/junk folders

**Debug Steps:**
1. Check XAMPP Apache error log
2. Test with `test_email.php`
3. Verify SMTP server is running
4. Check firewall settings
