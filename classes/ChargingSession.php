<?php
require_once 'Database.php';

class ChargingSession {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function checkIn($userID, $locationID) {
        // Check if user is already checked in
        $stmt = $this->db->prepare("SELECT CheckInID FROM check_ins WHERE UserID = ? AND CheckOutTime IS NULL");
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            return "Error: You are already checked in at a charging station.";
        }
        $stmt->close();

        // Check if there are available stations
        $stmt = $this->db->prepare("SELECT AvailableStations FROM locations WHERE LocationID = ?");
        $stmt->bind_param("i", $locationID);
        $stmt->execute();
        $stmt->bind_result($availableStations);
        $stmt->fetch();
        $stmt->close(); 

        if ($availableStations <= 0) {
            return "Error: No available charging stations at this location.";
        }

        // Insert new check-in record
        $stmt = $this->db->prepare("INSERT INTO check_ins (UserID, LocationID, CheckInTime) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $userID, $locationID);
        if ($stmt->execute()) {
            $stmt->close();

            // Update available stations
            $stmt = $this->db->prepare("UPDATE locations SET AvailableStations = AvailableStations - 1 WHERE LocationID = ?");
            $stmt->bind_param("i", $locationID);
            $stmt->execute();
            $stmt->close(); 

            return "Successfully checked in. Charging started at " . date('Y-m-d H:i:s');
        } else {
            return "Error: Could not check in.";
        }
    }

    public function checkOut($userID) {
    // Get check-in details
    $stmt = $this->db->prepare("
        SELECT CheckInID, CheckInTime, LocationID 
        FROM check_ins 
        WHERE UserID = ? AND CheckOutTime IS NULL
    ");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $stmt->bind_result($checkInID, $checkInTime, $locationID);
    if (!$stmt->fetch()) {
        return "Error: No active charging session found.";
    }
    $stmt->close();

    // Calculate time difference
    $stmt = $this->db->prepare("
        SELECT TIMESTAMPDIFF(SECOND, ?, NOW()) AS time_diff
    ");
    $stmt->bind_param("s", $checkInTime);
    $stmt->execute();
    $stmt->bind_result($timeDiffSeconds);
    $stmt->fetch();
    $stmt->close();

    // Calculate time spent in hours
    $timeSpentHours = $timeDiffSeconds / 3600;

    // Get cost per hour
    $stmt = $this->db->prepare("SELECT CostPerHour FROM locations WHERE LocationID = ?");
    $stmt->bind_param("i", $locationID);
    $stmt->execute();
    $stmt->bind_result($costPerHour);
    $stmt->fetch();
    $stmt->close();

    // Calculate cost (with a minimum cost of $0.01)
    $totalCost = round($timeSpentHours * $costPerHour, 2);
    if ($totalCost < 0.01) {
        $totalCost = 0.01; // Minimum cost to avoid rounding to zero
    }

    // Update check-out time and cost
    $stmt = $this->db->prepare("
        UPDATE check_ins 
        SET CheckOutTime = NOW(), TotalCost = ? 
        WHERE CheckInID = ?
    ");
    $stmt->bind_param("di", $totalCost, $checkInID);
    if ($stmt->execute()) {
        $stmt->close();

        // Free up the charging station
        $stmt = $this->db->prepare("
            UPDATE locations 
            SET AvailableStations = AvailableStations + 1 
            WHERE LocationID = ?
        ");
        $stmt->bind_param("i", $locationID);
        $stmt->execute();
        $stmt->close();

        // Shows checkout info
        return "Check-out successful. Time spent: " . round($timeSpentHours, 4) . " hours. Total cost: $" . $totalCost;
    } else {
        return "Error: Failed to complete check-out.";
    }
}
    
}
?>
