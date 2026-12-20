<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role_id"] != 2) {
    die("Forbidden Action");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>Manage Books</h1>

    <p>Welcome, Librarian!</p>

    <p>This page is reserved for Librarians.</p>

    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>