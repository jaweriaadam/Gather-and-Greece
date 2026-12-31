
<?php
session_start();
require_once 'db.php';

// If customer is already logged in, open booking page
if (isset($_SESSION["user_id"])) {
    header("Location: booking.php");
    exit();
}

$errors = [];
$message = "";
$activeTab = "login";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    // CUSTOMER REGISTRATION
    if ($action === "register") {

        $activeTab = "register";

        $fullName = trim($_POST["full_name"] ?? "");
        $email = strtolower(trim($_POST["email"] ?? ""));
        $phone = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirmPassword = $_POST["confirm_password"] ?? "";

        if (
            $fullName === "" ||
            $email === "" ||
            $phone === "" ||
            $password === "" ||
            $confirmPassword === ""
        ) {

            $errors[] = "Please fill in all fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $errors[] = "Please enter a valid email address.";

        } elseif (strlen($password) < 8) {

            $errors[] = "Password must be at least 8 characters.";

        } elseif ($password !== $confirmPassword) {

            $errors[] = "Passwords do not match.";

        } else {

            // Check whether email already exists
            $check = mysqli_prepare(
                $conn,
                "SELECT id FROM users WHERE email = ?"
            );

            mysqli_stmt_bind_param($check, "s", $email);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {

                $errors[] = "This email is already registered.";

            } else {

                // Securely hash customer password
                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Save customer information
                $insert = mysqli_prepare(
                    $conn,
                    "INSERT INTO users
                    (full_name, email, phone, password_hash)
                    VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $insert,
                    "ssss",
                    $fullName,
                    $email,
                    $phone,
                    $passwordHash
                );

                if (mysqli_stmt_execute($insert)) {

                    $message = "Account created successfully! Please log in.";
                    $activeTab = "login";

                } else {

                    $errors[] = "Registration failed. Please try again.";

                }

                mysqli_stmt_close($insert);
            }

            mysqli_stmt_close($check);
        }
    }


    // CUSTOMER LOGIN
    elseif ($action === "login") {

        $email = strtolower(trim($_POST["email"] ?? ""));
        $password = $_POST["password"] ?? "";

        // Find customer using email
        $login = mysqli_prepare(
            $conn,
            "SELECT id, full_name, password_hash
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param($login, "s", $email);
        mysqli_stmt_execute($login);

        mysqli_stmt_bind_result(
            $login,
            $userId,
            $fullName,
            $passwordHash
        );

        if (mysqli_stmt_fetch($login)) {

            // Verify entered password
            if (password_verify($password, $passwordHash)) {

                mysqli_stmt_close($login);

                // Create secure customer session
                session_regenerate_id(true);

                $_SESSION["user_id"] = $userId;
                $_SESSION["user_name"] = $fullName;
                $_SESSION["user_email"] = $email;

                // Automatically open booking page
                header("Location: booking.php");
                exit();

            } else {

                $errors[] = "Incorrect email or password.";

            }

        } else {

            $errors[] = "No account found with this email.";

        }

        mysqli_stmt_close($login);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Account | Gather & Grace</title>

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

        .account-card {
            background: #FFFCF8;
            width: 100%;
            max-width: 440px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(84, 43, 50, 0.10);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            text-align: center;
            margin-bottom: 8px;
        }

        .tagline {
            text-align: center;
            color: #8C5D54;
            font-size: 11px;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .tabs {
            display: flex;
            background: #F5EFE5;
            border-radius: 6px;
            padding: 5px;
            margin-bottom: 25px;
        }

        .tab {
            width: 50%;
            border: none;
            padding: 12px;
            cursor: pointer;
            background: transparent;
            color: #542B32;
            font-family: inherit;
            font-weight: 600;
        }

        .tab.active {
            background: #542B32;
            color: white;
            border-radius: 5px;
        }

        .panel {
            display: none;
        }

        .panel.active {
            display: block;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 8px;
            font-size: 25px;
        }

        .description {
            color: #8C5D54;
            font-size: 13px;
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #D8C3A5;
            border-radius: 5px;
            margin-bottom: 17px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #542B32;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: #542B32;
            color: white;
            border: none;
            border-radius: 5px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
            margin-top: 5px;
        }

        .submit-btn:hover {
            background: #8C5D54;
        }

        .message,
        .errors {
            padding: 12px;
            border-radius: 5px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .message {
            background: #E8F2E8;
            color: #285A32;
        }

        .errors {
            background: #F8E6E6;
            color: #8A2929;
        }

        .errors ul {
            padding-left: 18px;
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            font-size: 11px;
            color: #8C5D54;
        }

        @media (max-width: 480px) {

            .account-card {
                padding: 25px;
            }

        }

    </style>

</head>


<body>

    <div class="account-card">

        <h1 class="brand">Gather & Grace</h1>

        <p class="tagline">
            CREATING MOMENTS, CRAFTING MEMORIES
        </p>


        <!-- LOGIN AND REGISTER TABS -->

        <div class="tabs">

            <button
                type="button"
                class="tab <?= $activeTab === 'login' ? 'active' : '' ?>"
                data-tab="login"
            >
                Login
            </button>

            <button
                type="button"
                class="tab <?= $activeTab === 'register' ? 'active' : '' ?>"
                data-tab="register"
            >
                Register
            </button>

        </div>


        <!-- SUCCESS MESSAGE -->

        <?php if ($message !== ""): ?>

            <div class="message">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <!-- ERROR MESSAGES -->

        <?php if (!empty($errors)): ?>

            <div class="errors">

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li><?= htmlspecialchars($error) ?></li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <!-- LOGIN FORM -->

        <form
            method="POST"
            class="panel <?= $activeTab === 'login' ? 'active' : '' ?>"
            id="loginPanel"
        >

            <h2>Welcome Back</h2>

            <p class="description">
                Log in to continue planning your special event.
            </p>

            <input
                type="hidden"
                name="action"
                value="login"
            >

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" class="submit-btn">
                Login to Your Account
            </button>

        </form>


        <!-- REGISTRATION FORM -->

        <form
            method="POST"
            class="panel <?= $activeTab === 'register' ? 'active' : '' ?>"
            id="registerPanel"
        >

            <h2>Create Account</h2>

            <p class="description">
                Join us and start planning your next celebration.
            </p>

            <input
                type="hidden"
                name="action"
                value="register"
            >

            <label>Full Name</label>

            <input
                type="text"
                name="full_name"
                placeholder="Enter your full name"
                required
            >

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label>Phone Number</label>

            <input
                type="tel"
                name="phone"
                placeholder="Enter your phone number"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="At least 8 characters"
                required
            >

            <label>Confirm Password</label>

            <input
                type="password"
                name="confirm_password"
                placeholder="Re-enter your password"
                required
            >

            <button type="submit" class="submit-btn">
                Create My Account
            </button>

        </form>


        <p class="footer-text">
            Gather & Grace | Karachi, Pakistan
        </p>

    </div>


    <!-- TAB SWITCHING JAVASCRIPT -->

    <script>

        const tabs = document.querySelectorAll(".tab");

        const loginPanel = document.getElementById("loginPanel");

        const registerPanel = document.getElementById("registerPanel");


        tabs.forEach(function(tab) {

            tab.addEventListener("click", function() {

                tabs.forEach(function(item) {
                    item.classList.remove("active");
                });

                tab.classList.add("active");


                if (tab.dataset.tab === "login") {

                    loginPanel.classList.add("active");

                    registerPanel.classList.remove("active");

                } else {

                    registerPanel.classList.add("active");

                    loginPanel.classList.remove("active");

                }

            });

        });

    </script>

</body>

</html>
