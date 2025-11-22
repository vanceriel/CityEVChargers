<?php
session_start();
require_once 'classes/Database.php';
require_once 'classes/ChargingSession.php';

// Ensure Admin Access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'Admin') {
    die("Access Denied. Admins only.");
}

$db = Database::getInstance()->getConnection();
$session = new ChargingSession();
$message = "";

// Handle Admin Check-in
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_POST['user_id'];
    $locationID = $_POST['location_id'];
    $message = $session->checkIn($userID, $locationID);
}

// Fetch users & locations
$users = $db->query("SELECT ID, Name FROM users WHERE Type = 'User'");
$locations = $db->query("SELECT LocationID, Location FROM locations WHERE AvailableStations > 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Check-in User - CityEVChargers</title>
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

        .content-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-label {
            color: #4b5563;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .alert {
            background-color: #e0f2fe;
            color: #075985;
            padding: 1rem;
            border-radius: 8px;
            border: none;
            margin-bottom: 1.5rem;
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

        .btn-success {
            background-color: var(--success-color);
            border: none;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .button-container {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="page-title">Admin Check-in User</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="content-card">
                    <?php if (!empty($message)): ?>
                        <div class="alert"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-4">
                            <label class="form-label">Select User</label>
                            <select name="user_id" class="form-control">
                                <?php while ($user = $users->fetch_assoc()): ?>
                                    <option value="<?= $user['ID'] ?>"><?= htmlspecialchars($user['Name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Select Charging Location</label>
                            <select name="location_id" class="form-control">
                                <?php while ($location = $locations->fetch_assoc()): ?>
                                    <option value="<?= $location['LocationID'] ?>"><?= htmlspecialchars($location['Location']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="button-container">
                            <button type="submit" class="btn btn-success">Check-in User</button>
                            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
