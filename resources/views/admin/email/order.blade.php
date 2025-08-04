<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Order Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <p><strong>Dear Admin,</strong></p>
    <p>A new order has been placed and is currently pending your approval.</p>

    <h3>Order Details:</h3>
    <ul>
        <li><strong>Name:</strong> {{ $booking->name }}</li>
        <li><strong>Email:</strong> {{ $booking->email }}</li>
        <li><strong>Phone:</strong> {{ $booking->phone }}</li>
        <li><strong>Message:</strong> {{ $booking->message ?? 'N/A' }}</li>
    </ul>

    <p>Please review the order and take the appropriate action to approve or reject it.</p>

    <p>Best regards,</p>
    <p><strong>Carpet Cleaning Team</strong></p>
</body>
</html>
