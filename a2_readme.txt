Login Credentials

Normal user: name “test”, email “test@mail.com”, password “test”. 
Admin user: name “admin”, email “admin@mail.com”, password “admin”. 
Normal user: name “user”, email “user@mail.com”, password “user”. 

-----------------------------------------------------------------

If different mysql $user and $pass edit values if necessary.

If encounter $port issues change the port to 3307 or other open ports.


In Database.php


private function __construct() {
        // XAMPP default MySQL credentials
        $host = "localhost";    // Default XAMPP host
        $user = "root";         // Default XAMPP username
        $pass = "";            // Default XAMPP has no password
        $db   = "cityevchargers";
        $port = 3306;          // Default XAMPP MySQL port

        $this->conn = new mysqli($host, $user, $pass, $db, $port);

        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }
    }