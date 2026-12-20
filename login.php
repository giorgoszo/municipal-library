<?php

session_start();

require_once 'database/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $message = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT user_id, username, email, password_hash, role_id
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = $user["role_id"];

            header("Location: dashboard.php");
            exit;

        } else {

            $message = "Incorrect email or password.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<section class="auth-section">

    <div class="auth-card">

        <h2>Welcome Back</h2>

        <p class="auth-subtitle">
            Login to your Municipal Library account.
        </p>

        <?php if (!empty($message)): ?>

            <p class="auth-message" style="color: red;">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>

        <form method="POST" class="auth-form">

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

            <button type="submit" class="auth-button">
                Login
            </button>

        </form>

        <div class="auth-footer">

            Don't have an account?
            <a href="register.php">Register here</a>

            <br><br>

            <a href="index.php">← Back to Home</a>

        </div>

    </div>

</section>

</body>
</html>