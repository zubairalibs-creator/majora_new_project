<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #fefefe; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background-color: #fff; border-radius: 8px; padding: 20px; border: 1px solid #eee;">
        <h2 style="color: #333;">📬 New Contact Form Message</h2>
        <p><strong>From:</strong> {{ $from_name }} ({{ $from_email }})</p>
        <p><strong>Phone:</strong> {{ $phone }}</p>
        <hr>
        <p><strong>Message:</strong></p>
        <p style="white-space: pre-line;">{{ $message_body }}</p>
    </div>
</body>
</html>