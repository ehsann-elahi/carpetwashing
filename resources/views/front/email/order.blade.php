<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <p><strong>Dear {{ $booking->name }},</strong></p>

    <p>Thank you for your order. Your request has been successfully placed and is currently pending approval.</p>

    <h3>Order Details:</h3>
    <ul>
        <li><strong>Name:</strong> {{ $booking->name }}</li>
        <li><strong>Email:</strong> {{ $booking->email }}</li>
        <li><strong>Phone:</strong> {{ $booking->phone }}</li>
        <li><strong>Message:</strong> {{ $booking->message ?? 'N/A' }}</li>
        <li><strong>Service Date:</strong> {{ $booking->date }}</li>
        <li><strong>Time Slot:</strong> {{ $booking->time_slot }}</li>
    </ul>

    <p>Please wait while we process your order. You will receive a notification once the approval process is complete.</p>

    <p>If you have any questions or need further assistance, feel free to contact our customer support team.</p>

    <p>Thank you for choosing us!</p>

    <p>Best regards,</p>
    <p><strong>Carpet Cleaning Team</strong></p>
</body>
</html>
