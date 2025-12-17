<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Confirmed</title>
</head>
<body>
    <h2>Appointment Confirmed</h2>

    <p>Hello {{ $appointment->patients->name }},</p>

    <p>Your appointment has been <strong>confirmed</strong>.</p>

    <p><strong>Doctor:</strong> {{ $appointment->doctors->name }}</p>
    <p><strong>Date & Time:</strong> {{ $appointment->appointment_date }}</p>

    <p>Thank you,<br>
    Healthcare Team</p>
</body>
</html>
