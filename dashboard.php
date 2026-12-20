<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$role_id = $_SESSION["role_id"];

if ($role_id != 1 && $role_id != 2) {
    die("Forbidden Action");
}

$isMember = ($role_id == 1);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library System - Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-body">

    <div class="dashboard-layout">

        <aside class="dashboard-sidebar">

            <div class="dashboard-logo">
                Municipal Library
            </div>

            <div class="sidebar-section">
                <p class="sidebar-label">MAIN MENU</p>

                <?php if ($isMember): ?>

                    <a href="#" class="sidebar-link active">Dashboard</a>
                    <a href="#" class="sidebar-link">Browse Books</a>
                    <a href="#" class="sidebar-link">My Reservations</a>
                    <a href="#" class="sidebar-link">My Loans</a>
                    <a href="#" class="sidebar-link">My Profile</a>

                <?php else: ?>

                    <a href="#" class="sidebar-link active">Dashboard</a>
                    <a href="#" class="sidebar-link">Manage Books</a>
                    <a href="#" class="sidebar-link">Manage Reservations</a>
                    <a href="#" class="sidebar-link">Manage Loans</a>
                    <a href="#" class="sidebar-link">Manage Members</a>

                <?php endif; ?>

            </div>

        </aside>

        <main class="dashboard-main">

            <header class="dashboard-topbar">

                <div class="topbar-heading">
                    <p class="topbar-label">LIBRARY MANAGEMENT SYSTEM</p>
                    <h2>Dashboard</h2>
                </div>

                <div class="user-menu">

                    <button type="button" class="user-menu-button" id="userMenuButton"
                            aria-expanded="false" aria-haspopup="true">

                        <div class="user-avatar">
                            <?php echo htmlspecialchars(strtoupper(substr($username, 0, 1))); ?>
                        </div>

                        <div class="user-information">
                            <strong><?php echo htmlspecialchars($username); ?></strong>
                            <span><?php echo $isMember ? "Member" : "Librarian"; ?></span>
                        </div>

                        <span class="dropdown-arrow">⌄</span>

                    </button>

                    <div class="user-dropdown" id="userDropdown">
                        <a href="logout.php">↪ Logout</a>
                    </div>

                </div>

            </header>

            <section class="dashboard-content">

                <div class="welcome-section">

                    <div>
                        <p class="welcome-label">WELCOME BACK</p>

                        <h1>
                            Hello, <?php echo htmlspecialchars($username); ?>!
                        </h1>

                        <p>
                            <?php if ($isMember): ?>
                                Welcome to your personal library dashboard. Explore books and manage your activity.
                            <?php else: ?>
                                Welcome to the library management dashboard. Manage books, members and library activity.
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="welcome-icon">
                        📚
                    </div>

                </div>

                <div class="dashboard-section-heading">

                    <div>
                        <h2>Quick Overview</h2>
                        <p>Access your library services below.</p>
                    </div>

                </div>

                <div class="dashboard-cards">

                    <?php if ($isMember): ?>

                        <div class="dashboard-card">
                            <div class="card-icon">📖</div>
                            <h3>Browse Books</h3>
                            <p>Explore the library collection and discover your next book.</p>
                            <a href="#">Explore Books →</a>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">📌</div>
                            <h3>My Reservations</h3>
                            <p>View and manage your book reservations.</p>
                            <a href="#">View Reservations →</a>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">📚</div>
                            <h3>My Loans</h3>
                            <p>Check your borrowed books and their return dates.</p>
                            <a href="#">View Loans →</a>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">👤</div>
                            <h3>My Profile</h3>
                            <p>View and manage your personal account information.</p>
                            <a href="#">View Profile →</a>
                        </div>

                    <?php else: ?>

                        <div class="dashboard-card">
                            <div class="card-icon">📖</div>
                            <h3>Manage Books</h3>
                            <p>Manage the library collection and book records.</p>
                            <a href="#">Manage Books →</a>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">📌</div>
                            <h3>Reservations</h3>
                            <p>Review and manage member reservations.</p>
                            <a href="#">Manage Reservations →</a>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">📚</div>
                            <h3>Loans</h3>
                            <p>Monitor borrowed books and their return dates.</p>
                            <a href="#">Manage Loans →</a>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">👥</div>
                            <h3>Manage Members</h3>
                            <p>View and manage registered library members.</p>
                            <a href="#">Manage Members →</a>
                        </div>

                    <?php endif; ?>

                </div>

            </section>

        </main>

    </div>

    <script>
        const userMenuButton = document.getElementById("userMenuButton");
        const userDropdown = document.getElementById("userDropdown");

        userMenuButton.addEventListener("click", function () {
            const isOpen = userDropdown.classList.toggle("active");
            userMenuButton.setAttribute("aria-expanded", isOpen);
        });

        document.addEventListener("click", function (event) {
            if (!userMenuButton.contains(event.target) &&
                !userDropdown.contains(event.target)) {
                userDropdown.classList.remove("active");
                userMenuButton.setAttribute("aria-expanded", "false");
            }
        });
    </script>

</body>
</html>
