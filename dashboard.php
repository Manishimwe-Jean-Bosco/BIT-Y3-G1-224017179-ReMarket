```php
<?php

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/csrf.php";

require_login();

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Initialize statistics
$totalUsers = 0;
$totalBuyers = 0;
$totalSellers = 0;
$totalListings = 0;
$availableListings = 0;
$totalMessages = 0;
$totalReports = 0;
$pendingReports = 0;

// Load statistics only for administrators
if ($role === 'admin') {

    $totalUsers = (int)$pdo->query(
        "SELECT COUNT(*) FROM users"
    )->fetchColumn();

    $totalBuyers = (int)$pdo->query(
        "SELECT COUNT(*) FROM users WHERE role = 'buyer'"
    )->fetchColumn();

    $totalSellers = (int)$pdo->query(
        "SELECT COUNT(*) FROM users WHERE role = 'seller'"
    )->fetchColumn();

    $totalListings = (int)$pdo->query(
        "SELECT COUNT(*) FROM listings"
    )->fetchColumn();

    $availableListings = (int)$pdo->query(
        "SELECT COUNT(*) FROM listings WHERE status = 'available'"
    )->fetchColumn();

    $totalMessages = (int)$pdo->query(
        "SELECT COUNT(*) FROM messages"
    )->fetchColumn();

    $totalReports = (int)$pdo->query(
        "SELECT COUNT(*) FROM reports"
    )->fetchColumn();

    $pendingReports = (int)$pdo->query(
        "SELECT COUNT(*) FROM reports WHERE status = 'pending'"
    )->fetchColumn();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - ReMarket</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        .dashboard-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 25px;
        }

        .welcome-section {
            background: #17365d;
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .welcome-section h2 {
            margin-top: 0;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .dashboard-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }

        .dashboard-actions .btn {
            display: inline-block;
            padding: 13px 20px;
            background: #17365d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .dashboard-actions .btn:hover {
            background: #2874a6;
        }

        .profile-btn {
            background: #198754 !important;
        }

        .admin-btn {
            background: #6f42c1 !important;
        }

        .role-label {
            display: inline-block;
            background: #e9ecef;
            color: #17365d;
            padding: 7px 12px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: capitalize;
        }

        /* Statistics */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            border-left: 5px solid #17365d;
        }

        .stat-card h3 {
            color: #666;
            font-size: 15px;
            margin-top: 0;
        }

        .stat-card .number {
            font-size: 30px;
            font-weight: bold;
            color: #17365d;
            margin: 10px 0;
        }

        .stat-card p {
            color: #777;
            font-size: 13px;
            margin-bottom: 0;
        }

        .stat-card.green {
            border-left-color: #198754;
        }

        .stat-card.purple {
            border-left-color: #6f42c1;
        }

        .stat-card.orange {
            border-left-color: #fd7e14;
        }

        .stat-card.red {
            border-left-color: #dc3545;
        }

        .stats-heading {
            margin-bottom: 20px;
            color: #17365d;
        }

        .refresh-info {
            color: #777;
            font-size: 13px;
            margin: -10px 0 20px;
        }

        @media(max-width: 600px) {

            .dashboard-container {
                padding: 12px;
            }

            .welcome-section {
                padding: 20px;
            }

        }

    </style>

</head>

<body>

<header>

    <div class="container navbar">

        <h1>ReMarket</h1>

        <nav>

            <a href="index.php">Home</a>

            <a href="listings/read.php">Browse Listings</a>

            <?php if ($role === 'seller' || $role === 'admin'): ?>

                <a href="listings/create.php">Sell Item</a>

            <?php endif; ?>

            <a href="messages/read.php">My Messages</a>

            <a href="profile.php">My Profile</a>

            <?php if ($role === 'admin'): ?>

                <a href="reports/read.php">Manage Reports</a>

                <a href="admin/users/read.php">Manage Users</a>

            <?php endif; ?>

            <form method="POST" action="logout.php" style="display:inline;">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(generate_csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit">Logout</button>

            </form>

        </nav>

    </div>

</header>


<main class="dashboard-container">

    <section class="welcome-section">

        <h2>
            Welcome,
            <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>!
        </h2>

        <p>You are successfully logged in to ReMarket.</p>

        <p>
            Account Type:
            <span class="role-label">
                <?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </p>

    </section>


    <?php if ($role === 'admin'): ?>

        <!-- ADMIN STATISTICS -->

        <h2 class="stats-heading">Marketplace Statistics</h2>

        <p class="refresh-info">
            Statistics automatically refresh every 30 seconds.
        </p>

        <section class="stats-grid">

            <div class="stat-card">

                <h3>Total Users</h3>

                <div class="number" id="totalUsers">
                    <?= $totalUsers ?>
                </div>

                <p>All registered accounts</p>

            </div>


            <div class="stat-card green">

                <h3>Total Buyers</h3>

                <div class="number" id="totalBuyers">
                    <?= $totalBuyers ?>
                </div>

                <p>Registered buyers</p>

            </div>


            <div class="stat-card purple">

                <h3>Total Sellers</h3>

                <div class="number" id="totalSellers">
                    <?= $totalSellers ?>
                </div>

                <p>Registered sellers</p>

            </div>


            <div class="stat-card orange">

                <h3>Total Listings</h3>

                <div class="number" id="totalListings">
                    <?= $totalListings ?>
                </div>

                <p>All marketplace products</p>

            </div>


            <div class="stat-card green">

                <h3>Available Products</h3>

                <div class="number" id="availableListings">
                    <?= $availableListings ?>
                </div>

                <p>Products available for purchase</p>

            </div>


            <div class="stat-card">

                <h3>Total Messages</h3>

                <div class="number" id="totalMessages">
                    <?= $totalMessages ?>
                </div>

                <p>Marketplace conversations</p>

            </div>


            <div class="stat-card orange">

                <h3>Total Reports</h3>

                <div class="number" id="totalReports">
                    <?= $totalReports ?>
                </div>

                <p>Reports submitted by users</p>

            </div>


            <div class="stat-card red">

                <h3>Pending Reports</h3>

                <div class="number" id="pendingReports">
                    <?= $pendingReports ?>
                </div>

                <p>Reports waiting for review</p>

            </div>

        </section>

    <?php endif; ?>


    <!-- DASHBOARD ACTIONS -->

    <section class="dashboard-card">

        <h2>Marketplace Dashboard</h2>

        <p>
            Here you can manage your marketplace activities,
            listings, messages and personal account.
        </p>

        <div class="dashboard-actions">

            <?php if ($role === 'seller' || $role === 'admin'): ?>

                <a href="listings/create.php" class="btn">
                    Post an Item
                </a>

            <?php endif; ?>

            <a href="listings/read.php" class="btn">
                View Listings
            </a>

            <a href="messages/read.php" class="btn">
                My Messages
            </a>

            <a href="profile.php" class="btn profile-btn">
                My Profile
            </a>

            <?php if ($role === 'admin'): ?>

                <a href="reports/read.php" class="btn admin-btn">
                    Manage Reports
                </a>

                <a href="admin/users/read.php" class="btn admin-btn">
                    Manage Users
                </a>

            <?php endif; ?>

        </div>

    </section>

</main>


<!-- AUTOMATIC STATISTICS REFRESH: ADMIN ONLY -->

<?php if ($role === 'admin'): ?>

    <script src="js/dashboard-stats.js"></script>

<?php endif; ?>


</body>

</html>
