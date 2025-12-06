<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Update</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 20px; border-radius: 8px;">
        <h2 style="color: #2563eb;">Hello {{ $applicant->first_name }} {{ $applicant->last_name }},</h2>
        <p style="font-size: 16px; color: #333;">{{ $messageText }}</p>
        <p style="font-size: 14px; color: #555;">Position Applied: <strong>{{ $applicant->position_applied }}</strong></p>
        <br>
        <p style="color: #666;">Thank you,</p>
        <p style="font-weight: bold;">Applicant Evaluation and Selection System</p>
    </div>
</body>
</html>
