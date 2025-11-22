<?php
require_once 'Database.php';

class ChargingLocation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function addLocation($location, $numStations, $costPerHour) {
        $stmt = $this->db->prepare("INSERT INTO locations (Location, NumStations, CostPerHour) VALUES (?, ?, ?)");
        $stmt->bind_param("sid", $location, $numStations, $costPerHour);
        return $stmt->execute();
    }
}
?>
