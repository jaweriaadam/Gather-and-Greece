
<?php
session_start();

// Clear customer session
unset(
    $_SESSION["user_id"],
    $_SESSION["user_name"],
    $_SESSION["user_email"]
);

// Return customer to login page
header("Location: accounts.php");
exit();
?>
