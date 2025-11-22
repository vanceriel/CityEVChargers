<?php
session_start();
require_once 'classes/Database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'Admin') {
    die("Access Denied.");
}

$db = Database::getInstance()->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_location'])) {
    $locationID = $_POST['location_id'];

    // Fetch location details
    $stmt = $db->prepare("SELECT * FROM locations WHERE LocationID = ?");
    $stmt->bind_param("i", $locationID);
    $stmt->execute();
    $result = $stmt->get_result();
    $location = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_location'])) {
    $locationID = $_POST['location_id'];
    $desc = $_POST['Location'];
    $numStations = $_POST['numStations'];
    $costPerHour = $_POST['costPerHour'];

    $stmt = $db->prepare("UPDATE locations SET Location=?, NumStations=?, CostPerHour=?, AvailableStations=? WHERE LocationID=?");
    $stmt->bind_param("sidii", $desc, $numStations, $costPerHour, $numStations, $locationID);

    if ($stmt->execute()) {
        header("Location: manageLocations.php");
        exit();
    } else {
        $message = "Error updating location.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <title>Edit Charging Location - CityEVChargers</title>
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
       <h2 class="page-title">Edit Charging Location</h2>

       <div class="row justify-content-center">
           <div class="col-md-8">
               <div class="content-card">
                   <?php if (!empty($message)): ?>
                       <div class="alert"><?= htmlspecialchars($message) ?></div>
                   <?php endif; ?>

                   <form method="POST">
                       <input type="hidden" name="location_id" value="<?= $location['LocationID'] ?>">
                       
                       <div class="mb-4">
                           <label class="form-label">Location</label>
                           <input type="text" name="location" value="<?= htmlspecialchars($location['Location']) ?>" class="form-control" required>
                       </div>

                       <div class="mb-4">
                           <label class="form-label">Number of Stations</label>
                           <input type="number" name="numStations" value="<?= $location['NumStations'] ?>" class="form-control" required>
                       </div>

                       <div class="mb-4">
                           <label class="form-label">Cost Per Hour</label>
                           <input type="text" name="costPerHour" value="<?= $location['CostPerHour'] ?>" class="form-control" required>
                       </div>

                       <div class="button-container">
                           <button type="submit" name="update_location" class="btn btn-success">Update Location</button>
                           <a href="manageLocations.php" class="btn btn-primary">Back to Manage Locations</a>
                       </div>
                   </form>
               </div>
           </div>
       </div>
   </div>
</body>
</html>
