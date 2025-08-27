<html>
<head>
    <title>Supermetro Ticket</title>
    <style>
        /* Add your CSS styles here */
    </style>
</head>
<body>
    <h1>Supermetro Ticket</h1>
    {{-- <p>Hello {{ $passenger->name }},</p> --}}
    <p>Thank you for booking with Supermetro. Here are your ticket details:</p>
    <p>Passenger: {{ $passenger }}</p>
    <p>Bus: {{ $bus }}</p>
    <p>Scheduled Time: {{ $scheduledTime }}</p>
    <p>Seat Number: {{ $seatNumber }}</p>
    <p>Fare: Ksh{{ $fare }}</p>
    {{-- passenger email --}}
    {{-- <p>Passenger Email: {{ $passenger->email }}</p> --}}
    {{-- <p>Booking ID: {{ $booking->id }}</p> --}}
    <!-- Add other relevant details -->
</body>

</html>