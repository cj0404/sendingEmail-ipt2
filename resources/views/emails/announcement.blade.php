<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $announcementData['title'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #667eea;
            margin: 0;
            font-size: 28px;
        }
        .announcement-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            margin: 20px 0;
            font-size: 14px;
        }
        .announcement-title {
            color: #764ba2;
            font-size: 26px;
            margin: 20px 0;
            text-align: center;
            font-weight: bold;
        }
        .announcement-message {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            border-left: 5px solid #667eea;
            margin: 20px 0;
            font-size: 16px;
            line-height: 1.8;
        }
        .date-info {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin: 20px 0;
        }
        .icon {
            font-size: 50px;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 25px 0;
        }
        .cta-section h3 {
            margin: 0 0 10px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🌸 Bloom & Petals</h1>
            <p>Premium Flower Shop</p>
        </div>

        <div style="text-align: center;">
            <div class="icon">📢</div>
            <span class="announcement-badge">ANNOUNCEMENT</span>
        </div>

        <h2 class="announcement-title">{{ $announcementData['title'] }}</h2>

        <div class="date-info">
            📅 {{ $announcementData['sent_at'] }}
        </div>

        <div class="announcement-message">
            {!! nl2br(e($announcementData['message'])) !!}
        </div>

        <div class="cta-section">
            <h3>Visit Our Shop</h3>
            <p style="margin: 10px 0;">Explore our beautiful collection of fresh flowers!</p>
            <div style="margin-top: 15px;">
                <strong>Contact Us:</strong><br>
                📧 info@bloomandpetals.com | 📞 (555) 123-4567<br>
                🌐 www.bloomandpetals.com
            </div>
        </div>

        <div class="footer">
            <p>Thank you for being a valued customer!</p>
            <p style="font-size: 12px; color: #999;">
                You received this email because you are a registered customer at Bloom & Petals.<br>
                © {{ date('Y') }} Bloom & Petals. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>