<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .header { background-color: #f8f9fa; padding: 15px; text-align: center; border-radius: 5px; }
        ul { list-style-type: none; padding: 0; }
        li { margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Booking Confirmed!</h2>
        </div>
        <p>Dear {{ $booking->user_name }},</p>
        <p>Your booking has been successfully processed. Here are your reservation details:</p>
        
        <ul>
            <li><strong>Hotel Name:</strong> {{ $booking->room->hotel->name }}</li>
            <li><strong>Room Number:</strong> {{ $booking->room->room_number }}</li>
            <li><strong>Check-in Date:</strong> {{ $booking->check_in_date->format('Y-m-d') }}</li>
            <li><strong>Check-out Date:</strong> {{ $booking->check_out_date->format('Y-m-d') }}</li>
            <li><strong>Total Price:</strong> ${{ number_format($booking->total_price, 2) }}</li>
        </ul>
        
        <p>Thank you for choosing our service!</p>
    </div>
</body>
</html>