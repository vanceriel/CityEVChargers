<?php
session_start();
require_once 'classes/Database.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Access Denied. Please <a href='login.php'>login</a>.");
}

$db = Database::getInstance()->getConnection();

// Fetch available charging locations
$result = $db->query("SELECT * FROM locations WHERE AvailableStations > 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Available Charging Stations - CityEVChargers</title>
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

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e5e7eb;
            color: #4b5563;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            color: #1f2937;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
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

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .no-stations-message {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .cost {
            font-family: monospace;
            font-weight: 500;
            color: var(--success-color);
        }

        .stations-count {
            font-weight: 500;
            color: var(--primary-color);
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="page-title">Available Charging Stations</h2>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="content-card">
                    <?php if ($result->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Location</th>
                                        <th>Total Stations</th>
                                        <th>Available</th>
                                        <th>Cost Per Hour</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['LocationID'] ?></td>
                                        <td><?= htmlspecialchars($row['Location']) ?></td>
                                        <td class="stations-count"><?= $row['NumStations'] ?></td>
                                        <td class="stations-count"><?= $row['AvailableStations'] ?></td>
                                        <td class="cost">$<?= number_format($row['CostPerHour'], 2) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="no-stations-message">
                            No available charging stations at the moment.
                        </div>
                    <?php endif; ?>

                    <div class="button-container">
                        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
