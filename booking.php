
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: accounts.php");
    exit();
}

$userName = $_SESSION["user_name"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Your Event | Gather & Grace</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #F5EFE5;
            font-family: 'Montserrat', sans-serif;
            color: #542B32;
        }

        header {
            background: #FFFCF8;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
        }

        .logout {
            color: #542B32;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            max-width: 650px;
            margin: 55px auto;
            background: #FFFCF8;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(84, 43, 50, 0.08);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-bottom: 10px;
        }

        .intro {
            color: #8C5D54;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 13px;
            margin-bottom: 22px;
            border: 1px solid #D8C3A5;
            border-radius: 5px;
            background: white;
            font-family: inherit;
            font-size: 13px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #542B32;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #542B32;
            color: white;
            border: none;
            border-radius: 5px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #8C5D54;
        }

        @media (max-width: 700px) {
            .container {
                margin: 25px 15px;
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Gather & Grace</div>
    <a class="logout" href="logout.php">Logout</a>
</header>

<div class="container">

    <h1>Let's Plan Your Event</h1>

    <p class="intro">
        Welcome, <?= htmlspecialchars($userName) ?>!
        Tell us about your special occasion and
        our team will review your booking request.
    </p>

    <form action="save_booking.php" method="POST">

        <label>Event Type</label>

        <select name="event_type" required>
            <option value="">Select Your Event</option>
            <option value="Wedding">Wedding</option>
            <option value="Birthday">Birthday</option>
            <option value="Engagement">Engagement</option>
            <option value="Corporate Event">Corporate Event</option>
            <option value="Graduation">Graduation</option>
            <option value="Private Event">Private Event</option>
        </select>

        <label>Event Date</label>

        <input
            type="date"
            name="event_date"
            min="<?= date('Y-m-d') ?>"
            required
        >

        <label>Number of Guests</label>

        <input
            type="number"
            name="guests"
            min="1"
            max="10000"
            placeholder="Enter expected guests"
            required
        >

        <button type="submit">Submit Booking Request</button>

    </form>

</div>

</body>
</html>
