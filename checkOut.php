<?php
session_start();
require_once 'classes/Database.php';
require_once 'classes/ChargingSession.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Access Denied. Please <a href='login.php'>login</a>.");
}

$session = new ChargingSession();
$message = "";

// Handle check-out request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $session->checkOut($_SESSION['user_id']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Check-out from Charging - CityEVChargers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --success-color: #059669;
            --danger-color: #dc2626;
            --warning-color: #d97706;
            --info-color: #0284c7;
        }

        body {
            background-color: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
        }

        .page-title {
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 3px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .btn {
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.2s;
            min-width: 150px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border: none;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .alert-info {
            background-color: #e0f2fe;
            color: #075985;
        }

        .button-container {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="page-title">Check-out from Charging</h2>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-card">
                    <?php if ($message): ?>
                        <div class="alert alert-info">
                            <?= $message ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="text-center">
                        <div class="button-container">
                            <button type="submit" class="btn btn-danger">Check-out</button>
                            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
