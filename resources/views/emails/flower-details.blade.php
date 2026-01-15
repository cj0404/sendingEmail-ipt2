<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Details - {{ $flower['name'] }}</title>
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
        .flower-icon {
            font-size: 60px;
            margin: 20px 0;
        }
        .flower-name {
            color: #764ba2;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .scientific-name {
            color: #666;
            font-style: italic;
            margin-bottom: 20px;
        }
        .price {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .section {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .section-title {
            color: #667eea;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #666;
            font-size: 14px;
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
            <div class="flower-icon">🌸</div>
            <h2 class="flower-name">{{ $flower['name'] }}</h2>
            <p class="scientific-name">{{ $flower['scientific_name'] }}</p>
            <span class="badge">{{ $flower['availability'] }}</span>
        </div>

        <div class="price">
            ${{ number_format($flower['price'], 2) }}
        </div>

        <div class="section">
            <div class="section-title">📝 Description</div>
            <p>{{ $flower['description'] }}</p>
        </div>

        <div class="section">
            <div class="section-title">💚 Care Instructions</div>
            <p>{{ $flower['care'] }}</p>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <p>Ready to order this beautiful flower?</p>
            <p style="margin: 10px 0;">
                <strong>Contact us:</strong><br>
                📧 Email: info@bloomandpetals.com<br>
                📞 Phone: (555) 123-4567<br>
                🌐 Website: www.bloomandpetals.com
            </p>
        </div>

        <div class="footer">
            <p>Thank you for choosing Bloom & Petals!</p>
            <p style="font-size: 12px; color: #999;">
                This email was sent because you requested information about our flowers.<br>
                © {{ date('Y') }} Bloom & Petals. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>