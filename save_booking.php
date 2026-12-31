
<?php
session_start();
require_once 'db.php';

// Check whether customer is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: accounts.php");
    exit();
}

// Accept form submissions only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: booking.php");
    exit();
}

// Get customer and booking details
$userId = $_SESSION["user_id"];
$eventType = trim($_POST["event_type"] ?? "");
$eventDate = trim($_POST["event_date"] ?? "");
$guests = filter_var(
    $_POST["guests"] ?? "",
    FILTER_VALIDATE_INT
);

$errorMessage = "";
$success = false;
$bookingId = 0;

// Available event categories
$allowedEvents = [
    "Wedding",
    "Birthday",
    "Engagement",
    "Corporate Event",
    "Graduation",
    "Private Event"
];

// Validate event type
if (!in_array($eventType, $allowedEvents, true)) {

    $errorMessage = "Please select a valid event type.";

}

// Validate event date
$date = DateTime::createFromFormat("!Y-m-d", $eventDate);

if ($errorMessage === "") {

    if (
        !$date ||
        $date->format("Y-m-d") !== $eventDate ||
        $eventDate < date("Y-m-d")
    ) {
        $errorMessage = "Please select a valid future event date.";
    }

}

// Validate number of guests
if ($errorMessage === "") {

    if (
        $guests === false ||
        $guests < 1 ||
        $guests > 10000
    ) {
        $errorMessage = "Please enter a valid number of guests.";
    }

}


// Save booking in database
if ($errorMessage === "") {

    $sql = "INSERT INTO bookings
            (user_id, event_type, event_date, guests)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "issi",
            $userId,
            $eventType,
            $eventDate,
            $guests
        );

        if (mysqli_stmt_execute($stmt)) {

            $bookingId = mysqli_insert_id($conn);
            $success = true;

        } else {

            $errorMessage = "Your booking could not be saved. Please try again.";

        }

        mysqli_stmt_close($stmt);

    } else {

        $errorMessage = "Something went wrong. Please try again.";

    }
}

$formattedDate = "";

if ($success) {
    $formattedDate = date("F j, Y", strtotime($eventDate));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $success ? "Booking Confirmed" : "Booking Error" ?> | Gather & Grace
    </title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #F5EFE5;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #542B32;
        }

        .confirmation-card {
            background: #FFFCF8;
            width: 100%;
            max-width: 520px;
            padding: 45px 35px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 10px 35px rgba(84, 43, 50, 0.10);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin-bottom: 30px;
        }

        .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-bottom: 12px;
        }

        .description {
            color: #8C5D54;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .booking-details {
            background: #F5EFE5;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            text-align: left;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #D8C3A5;
            font-size: 12px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #8C5D54;
        }

        .detail-value {
            font-weight: 700;
            text-align: right;
        }

        .pending {
            color: #A66D1B;
        }

        .error-message {
            background: #F8E6E6;
            color: #8A2929;
            padding: 15px;
            border-radius: 5px;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .confirmation-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .confirmation-buttons a {
            display: inline-block;
            background: #542B32;
            color: white;
            padding: 13px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .confirmation-buttons a:hover {
            background: #8C5D54;
        }

        .secondary-button {
            background: transparent !important;
            border: 1px solid #542B32;
            color: #542B32 !important;
        }

        .secondary-button:hover {
            background: #542B32 !important;
            color: white !important;
        }

        .footer-text {
            margin-top: 30px;
            font-size: 11px;
            color: #8C5D54;
        }

        @media (max-width: 480px) {

            .confirmation-card {
                padding: 30px 20px;
            }

            h1 {
                font-size: 28px;
            }

            .confirmation-buttons {
                flex-direction: column;
            }

            .confirmation-buttons a {
                width: 100%;
            }

        }

    </style>

</head>


<body>

    <div class="confirmation-card">

        <div class="brand">
            Gather & Grace
        </div>


        <?php if ($success): ?>

            <!-- SUCCESSFUL BOOKING -->

            <div class="icon">✓</div>

            <h1>Booking Submitted!</h1>

            <p class="description">

                Thank you,
                <strong><?= htmlspecialchars($_SESSION["user_name"]) ?></strong>!

                Your event request has been received successfully.
                Our team will review your booking.

            </p>


            <!-- BOOKING DETAILS -->

            <div class="booking-details">

                <div class="detail-row">

                    <span class="detail-label">
                        Booking ID
                    </span>

                    <span class="detail-value">
                        #<?= (int)$bookingId ?>
                    </span>

                </div>


                <div class="detail-row">

                    <span class="detail-label">
                        Event Type
                    </span>

                    <span class="detail-value">
                        <?= htmlspecialchars($eventType) ?>
                    </span>

                </div>


                <div class="detail-row">

                    <span class="detail-label">
                        Event Date
                    </span>

                    <span class="detail-value">
                        <?= htmlspecialchars($formattedDate) ?>
                    </span>

                </div>


                <div class="detail-row">

                    <span class="detail-label">
                        Number of Guests
                    </span>

                    <span class="detail-value">
                        <?= (int)$guests ?>
                    </span>

                </div>


                <div class="detail-row">

                    <span class="detail-label">
                        Booking Status
                    </span>

                    <span class="detail-value pending">
                        Pending
                    </span>

                </div>

            </div>


            <p class="description">
                Thank you for choosing Gather & Grace.
                We look forward to being part of your celebration!
            </p>


            <!-- NAVIGATION BUTTONS -->

            <div class="confirmation-buttons">

                <a href="index.php">
                    Back to Home
                </a>

                <a href="booking.php" class="secondary-button">
                    Book Another Event
                </a>

            </div>


        <?php else: ?>

            <!-- BOOKING ERROR -->

            <div class="icon">!</div>

            <h1>Booking Unsuccessful</h1>

            <div class="error-message">
                <?= htmlspecialchars($errorMessage) ?>
            </div>

            <p class="description">
                Please check your booking details and try again.
            </p>

            <div class="confirmation-buttons">

                <a href="booking.php">
                    Try Again
                </a>

                <a href="index.php" class="secondary-button">
                    Back to Home
                </a>

            </div>

        <?php endif; ?>


        <p class="footer-text">
            Gather & Grace | Karachi, Pakistan
        </p>

    </div>

</body>

</html>
