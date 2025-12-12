<?php
// Start session
session_start();

// Predetermined credentials
$validUser = "admin";
$validPass = "12345";

$error = "";

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === $validUser && $password === $validPass) {
        $_SESSION["user"] = $username;

        // Store the old last visit before overwriting it
        if (isset($_COOKIE["lastVisit"])) {
            $_SESSION["lastVisitMessage"] = $_COOKIE["lastVisit"];
        }

        // Update cookie with new current visit time
        date_default_timezone_set("Asia/Kuala_Lumpur");
        setcookie("lastVisit", date("d-m-Y H:i:s"), time() + (86400 * 30), "/");

        header("Location: booking.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Cinema</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>CINEMA TICKET BOOKING</header>

<div class="login-box">
    <h2>Login</h2>

    <!-- Show error message if login failed -->
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <!-- Login Form -->
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>

<!-- https://www.canva.com/design/DAG0dgKSGVY/B2iNGj86I9hthw8hJM04qA/edit?utm_content=DAG0dgKSGVY&utm_campaign=designshare&utm_medium=link2&utm_source=sharebutton -->