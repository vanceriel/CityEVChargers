<?php
session_start();
require_once 'classes/Database.php';

// Ensure Admin Access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'Admin') {
    die("Access Denied. Only Admins can manage locations.");
}

$db = Database::getInstance()->getConnection();

// Handle Insert New Location
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_location'])) {
    $desc = $_POST['Location'];
    $numStations = $_POST['numStations'];
    $costPerHour = $_POST['costPerHour'];

    $stmt = $db->prepare("INSERT INTO locations (Location, NumStations, CostPerHour, AvailableStations) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sidi", $desc, $numStations, $costPerHour, $numStations);
    
    if ($stmt->execute()) {
        $message = "Location added successfully!";
    } else {
        $message = "Error adding location.";
    }
}

// Handle Delete Location
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_location'])) {
    $locationID = $_POST['location_id'];
    $stmt = $db->prepare("DELETE FROM locations WHERE LocationID = ?");
    $stmt->bind_param("i", $locationID);

    if ($stmt->execute()) {
        $message = "Location deleted successfully!";
    } else {
        $message = "Error deleting location.";
    }
}

// Fetch All Locations
$result = $db->query("SELECT * FROM locations");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Charging Locations - CityEVChargers</title>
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

        .section-title {
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
        }

        .content-card {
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

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }

        .btn-success {
            background-color: var(--success-color);
            border: none;
        }

        .btn-warning {
            background-color: var(--warning-color);
            border: none;
            color: white;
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

        .table {
            margin-bottom: 1.5rem;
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

        .cost {
            font-family: monospace;
            font-weight: 500;
            color: var(--success-color);
        }

        .stations-count {
            font-weight: 500;
            color: var(--primary-color);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="page-title">Manage Charging Locations</h2>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Add New Location Form -->
            <div class="col-md-4 mb-4">
                <div class="content-card">
                    <h4 class="section-title">Add New Location</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Number of Stations</label>
                            <input type="number" name="numStations" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cost Per Hour</label>
                            <input type="text" name="costPerHour" class="form-control" required>
                        </div>
                        <button type="submit" name="add_location" class="btn btn-success w-100">Add Location</button>
                    </form>
                </div>
            </div>

            <!-- Existing Locations Table -->
            <div class="col-md-8">
                <div class="content-card">
                    <h4 class="section-title">Existing Locations</h4>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Location</th>
                                    <th>Stations</th>
                                    <th>Available</th>
                                    <th>Cost Per Hour</th>
                                    <th>Actions</th>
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
                                    <td>
                                        <div class="action-buttons">
                                            <form method="POST" action="editLocation.php">
                                                <input type="hidden" name="location_id" value="<?= $row['LocationID'] ?>">
                                                <button type="submit" name="edit_location" class="btn btn-warning btn-sm">Edit</button>
                                            </form>
                                            <form method="POST">
                                                <input type="hidden" name="location_id" value="<?= $row['LocationID'] ?>">
                                                <button type="submit" name="delete_location" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this location?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="button-container">
                        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
