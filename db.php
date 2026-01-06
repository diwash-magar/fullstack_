<?php
// db.php - Database connection

$host = 'localhost';
$dbname = 'school_db';
$username = 'root';  // Change if needed
$password = '';      // Change if needed

// $host = 'localhost';
// $dbname = 'NP03CS4S250075';
// $username = 'NP03CS4S250075';  // Change if needed
// $password = 'uldfKZyMQq';      // Change if needed


try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connected successfully";
} 
catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
