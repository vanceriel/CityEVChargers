<?php
session_start();
require_once 'classes/Database.php';
require_once 'classes/ChargingSession.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Access Denied. Please <a href='login.php'>login</a>.");
}

$db = Database::getInstance()->getConnection();
$session = new ChargingSession();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $locationID = $_POST['location_id'];
    $message = $session->checkIn($_SESSION['user_id'], $locationID);
    echo "<p>$message</p>";
}

// Fetch available charging locations
$result = $db->query("SELECT * FROM locations WHERE AvailableStations > 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Check-in for Charging - CityEVChargers</title>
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

        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #e5e7eb;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-label {
            font-weight: 500;
            color: #4b5563;
            margin-bottom: 0.5rem;
        }

        .btn {
            border-radius: 8px;
            padding: 12px 20px;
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

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .no-stations-message {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .button-container {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .button-container .btn {
            min-width: 150px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="page-title">Check-in for Charging</h2>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-card">
                    <?php if ($result->num_rows > 0): ?>
                        <form method="post">
                            <div class="mb-4">
                                <label class="form-label">Select Charging Location:</label>
                                <select name="location_id" class="form-control" required>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <option value="<?= $row['LocationID'] ?>">
                                            <?= htmlspecialchars($row['Location']) ?> 
                                            (Available: <?= $row['AvailableStations'] ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="button-container">
                                <button type="submit" class="btn btn-success">Check-in</button>
                                <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="no-stations-message">
                            <p class="mb-0">No available charging stations at the moment.</p>
                        </div>
                        <div class="text-center">
                            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
