<?php
// Taarifa za Database
$host = "localhost";
$user = "root";
$pass = ""; // Kwenye XAMPP password huwa tupu
$dbname = "eforum_db";

// Kutengeneza connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Kuangalia kama connection imekataa
if ($conn->connect_error) {
    die("Connection imefeli: " . $conn->connect_error);
}

// Hii inasaidia kuruhusu herufi kama za Kiswahili au emoji zisiharibike
$conn->set_charset("utf8mb4");
?>