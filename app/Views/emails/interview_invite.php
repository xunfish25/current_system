<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Invitation</title>
    <style>
        body {
            background-color: #0d1117;
            color: #c9d1d9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #30363d;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #58a6ff;
            font-size: 24px;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .content {
            font-size: 16px;
            line-height: 1.6;
        }
        .details {
            background-color: #0d1117;
            padding: 20px;
            border-radius: 6px;
            border: 1px solid #30363d;
            margin: 20px 0;
        }
        .details p {
            margin: 8px 0;
            color: #8b949e;
        }
        .details strong {
            color: #c9d1d9;
        }
        .cta-button {
            display: inline-block;
            background-color: #238636;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 20px;
            transition: background-color 0.2s;
        }
        .cta-button:hover {
            background-color: #2ea043;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #8b949e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Heartifact Studio</h1>
        </div>
        <div class="content">
            <p>Hi <strong><?= htmlspecialchars($user['name'] ?? 'Candidate') ?></strong>,</p>
            <p>We are thrilled to invite you to an interview for the <strong><?= htmlspecialchars($job['title'] ?? 'Position') ?></strong> role. We were very impressed by your application and look forward to discussing your background and how you might fit into our team.</p>
            
            <div class="details">
                <p><strong>Date:</strong> <?= htmlspecialchars($date ?? '') ?></p>
                <p><strong>Time:</strong> <?= htmlspecialchars($time ?? '') ?></p>
                <p><strong>Platform:</strong> <?= htmlspecialchars($platform ?? '') ?></p>
                <p><strong>Passcode:</strong> <?= htmlspecialchars($passcode ?? 'N/A') ?></p>
            </div>
            
            <div style="text-align: center;">
                <a href="<?= htmlspecialchars($link ?? '#') ?>" class="cta-button">Join Meeting</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; <?= date('Y') ?> Heartifact Studio Management. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
