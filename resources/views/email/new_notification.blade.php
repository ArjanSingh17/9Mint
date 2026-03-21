<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f5; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header { background-color: #111827; color: #ffffff; padding: 20px; text-align: center; font-size: 24px; font-weight: bold; }
        .content { padding: 30px; color: #374151; line-height: 1.6; }
        .button-container { text-align: center; margin-top: 30px; }
        .button { background-color: #3b82f6; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block; }
        .footer { background-color: #f9fafb; color: #6b7280; padding: 20px; text-align: center; font-size: 12px; border-top: 1px solid #e5e7eb; }
        .footer a { color: #3b82f6; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            9Mint Notifications
        </div>
        <div class="content">
            <p>Hey there,</p>
            <p>You have a new notification waiting for you on 9Mint:</p>
            
            <blockquote style="border-left: 4px solid #3b82f6; padding-left: 15px; margin-left: 0; font-style: italic; color: #111827;">
                "{{ $notificationData['message'] ?? 'Check your dashboard for updates.' }}"
            </blockquote>

            <div class="button-container">
                <a href="{{ url('/notifications') }}" class="button">View Notification</a>
            </div>
        </div>
        <div class="footer">
            <p>You are receiving this email because you opted into notifications.</p>
            <p>To stop receiving these emails, <a href="{{ url('/profile/settings') }}">update your preferences here</a> or reply to this email with "UNSUBSCRIBE".</p>
        </div>
    </div>
</body>
</html>