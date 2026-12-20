<?php
require_once 'database/db.php';

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role_key = $_POST["role"] ?? "";
    $registration_code = trim($_POST["registration_code"] ?? "");

    $valid_roles = [
        "member" => "MEMB2026",
        "librarian" => "LIBR2026"
    ];

    if (empty($username) || empty($email) || empty($password) ||
        empty($role_key) || empty($registration_code)) {

        $message = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";

    } elseif (!array_key_exists($role_key, $valid_roles)) {

        $message = "Invalid role selected.";

    } elseif ($registration_code !== $valid_roles[$role_key]) {

        $message = "Incorrect registration code.";

    } else {

        $check = $pdo->prepare(
            "SELECT user_id FROM users WHERE username = ? OR email = ?"
        );

        $check->execute([$username, $email]);

        if ($check->fetch()) {

            $message = "Username or email already exists.";

        } else {

            $role_query = $pdo->prepare(
                "SELECT role_id FROM roles WHERE role_key = ?"
            );

            $role_query->execute([$role_key]);

            $role = $role_query->fetch(PDO::FETCH_ASSOC);

            if (!$role) {

                $message = "Selected role was not found.";

            } else {

                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
                    "INSERT INTO users (username, email, password_hash, role_id)
                     VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $username,
                    $email,
                    $password_hash,
                    $role["role_id"]
                ]);

                $message = "Registration successful!";
                $message_type = "success";
            }
        }
    }

    if ($message_type !== "success") {
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<section class="auth-section">

    <div class="auth-card">

        <h2>Create Account</h2>

        <p class="auth-subtitle">
            Join our Municipal Library community.
        </p>

        <?php if (!empty($message)): ?>

            <p class="auth-message"
               style="color: <?php echo $message_type === 'success' ? 'green' : 'red'; ?>;">

                <?php echo htmlspecialchars($message); ?>

            </p>

        <?php endif; ?>

        <form method="POST" class="auth-form" id="registerForm">

            <label>Username</label>
            <input type="text" name="username"
                   placeholder="Enter your username"
                   required minlength="3">

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email"
                   required>

            <label>Password</label>
            <input type="password" name="password"
                   id="password"
                   placeholder="Minimum 8 characters"
                   required minlength="8">

            <label>Select Role</label>

            <select name="role" id="role" required>
                <option value="">Choose your role</option>
                <option value="member">Member</option>
                <option value="librarian">Librarian</option>
            </select>

            <label>Registration Code</label>
            <input type="text" name="registration_code"
                   id="registration_code"
                   placeholder="Enter registration code"
                   required>

            <button type="submit" class="auth-button">
                Create Account
            </button>

        </form>

        <div class="auth-footer">

            Already have an account?
            <a href="login.php">Login here</a>

            <br><br>

            <a href="index.php">← Back to Home</a>

        </div>

    </div>

</section>

<script>

document.getElementById("registerForm").addEventListener("submit", function(event) {

    const password = document.getElementById("password").value;
    const role = document.getElementById("role").value;
    const code = document.getElementById("registration_code").value.trim();

    const validCodes = {
        member: "MEMB2026",
        librarian: "LIBR2026"
    };

    if (password.length < 8) {
        alert("Password must contain at least 8 characters.");
        event.preventDefault();
        return;
    }

    if (role === "") {
        alert("Please select a role.");
        event.preventDefault();
        return;
    }

    if (code !== validCodes[role]) {
        alert("Incorrect registration code.");
        event.preventDefault();
        return;
    }

});

</script>

</body>
</html>