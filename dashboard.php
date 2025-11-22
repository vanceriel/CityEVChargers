<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'classes/Database.php';

// Get user details
$db = Database::getInstance()->getConnection();
$userID = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT Name, Type FROM users WHERE ID = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$stmt->bind_result($name, $type);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard - CityEVChargers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --success-color: #059669;
            --danger-color: #dc2626;
            --warning-color: #d97706;
            --info-color: #0284c7;
            --hue-color: #7c3aed;

        }

        body {
            background-color: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }

        .btn-success {
            background-color: var(--success-color);
            border: none;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border: none;
        }

        .btn-warning {
            background-color: var(--warning-color);
            border: none;
            color: white;
        }

        .btn-info {
            background-color: var(--info-color);
            border: none;
            color: white;
        }

        .btn-hue {
            background-color: var(--hue-color);
            border: none;
            color: white;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 3px;
        }

        .action-buttons .btn {
            margin-bottom: 1rem;
            width: 100%;
            max-width: 300px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
            margin-bottom: 2rem;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .navbar-dark .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9);
        }

        .admin-section {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">CityEVChargers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <!-- Welcome Card -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <div class="card welcome-card">
                    <div class="card-body text-center py-4">
                        <h3 class="card-title mb-3">Welcome, <?= htmlspecialchars($name) ?>!</h3>
                        <p class="text-muted mb-0">You are logged in as a <strong><?= htmlspecialchars($type) ?></strong></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Actions -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h4 class="section-title">User Actions</h4>
                <div class="text-center action-buttons">
                    <a href="checkIn.php" class="btn btn-success">
                        Check-in for Charging
                    </a>
                    <a href="checkOut.php" class="btn btn-danger">
                        Check-out from Charging
                    </a>
                    <a href="availableStations.php" class="btn btn-primary">
                        View Available Stations
                    </a>
                </div>
            </div>
        </div>

        <!-- Admin Actions -->
        <?php if ($type === 'Admin'): ?>
        <div class="row justify-content-center">
            <div class="col-md-8 admin-section">
                <h4 class="section-title">Admin Actions</h4>
                <div class="text-center action-buttons">
                    <a href="manageLocations.php" class="btn btn-warning">
                        Manage Charging Locations
                    </a>
                    <a href="listUsers.php" class="btn btn-info">
                        List All Users
                    </a>
                    <a href="searchUser.php" class="btn btn-primary">
                        Search User
                    </a>
                    <a href="checkedInUsers.php" class="btn btn-hue">
                        View Checked-in Users
                    </a>
                    <a href="adminCheckIn.php" class="btn btn-success">
                        Admin Check-in User
                    </a>
                    <a href="adminCheckOut.php" class="btn btn-danger">
                        Admin Check-out User
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
    
</div>

</body>
</html>
