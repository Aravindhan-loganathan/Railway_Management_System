<?php
// Database connection parameters
$servername = "localhost"; // Change if your database server is different
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "railway"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get input values
$booking_id = $_POST['id'];
$passenger_name = $_POST['passenger_name'];

// Prepare and bind
// Change 'booking_id' to 'id' if your primary key column is named 'id'
$stmt = $conn->prepare("UPDATE bookings SET status = 'canceled', cancellation_date = NOW() WHERE id = ? AND passenger_name = ?");
$stmt->bind_param("is", $booking_id, $passenger_name);

// Execute the statement
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Ticket canceled successfully.";
    } else {
        echo "No matching booking found. Please check the Booking ID and Passenger Name.";
    }
} else {
    echo "Error canceling ticket: " . $conn->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
