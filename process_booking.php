<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "railway";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$passengerName = $_POST['passengerName'];
$trainNumber = $_POST['trainNumber'];
$departureDate = $_POST['departureDate'];
$fromStation = $_POST['fromStation'];
$toStation = $_POST['toStation'];

$sql = "INSERT INTO bookings (passenger_name, train_number, departure_date, from_station, to_station)
        VALUES ('$passengerName', '$trainNumber', '$departureDate', '$fromStation', '$toStation')";

if ($conn->query($sql) === TRUE) {
    // Get the last inserted ID
    $last_id = $conn->insert_id;
    echo "Booking successful! Your Booking ID is: " . $last_id;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
