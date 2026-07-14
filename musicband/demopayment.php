<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }
        .container {
            max-width: 400px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 10px;
            color: #fff;
            background-color: #28a745;
            border: none;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Payment for Booking</h2>
        <p><strong>Booking ID:</strong> 123</p>
        <p><strong>Amount:</strong> $200.00</p>
        <form action="process_demo_payment.php" method="POST">
            <input type="hidden" name="booking_id" value="123">
            <input type="hidden" name="amount" value="200.00">
            <button type="submit" class="btn">Pay Now</button>
        </form>
    </div>
</body>
</html>
