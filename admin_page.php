<?php
// Database connection parameters
$host = 'localhost';
$user = 'root';
$pass = '';
$db_name = 'railway';

// Create a connection
$conn = new mysqli($host, $user, $pass, $db_name);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to select booked tickets
$sql_booked = "SELECT * FROM bookings WHERE status = 'booked'";
$result_booked = $conn->query($sql_booked);

// Query to select canceled tickets
$sql_canceled = "SELECT * FROM bookings WHERE status = 'canceled'";
$result_canceled = $conn->query($sql_canceled);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartRailNet - Admin</title>
    <link rel="stylesheet" href="front.css">
    <link rel="icon" href="./images/railicon.jpg">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #28a745;
            color: white;
        }
        .manage-button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            margin-right: 10px;
        }
        .manage-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="nav">
    <nav>
        <h1 style="padding: 10px; padding-left: 30px; display:inline-block">SmartRailNet</h1>
        <!-- Button to manage trains -->
        <a href="manage_trains.php" class="manage-button">Manage Trains</a>
        <!-- Button to manage users -->
        <a href="manage_users.php" class="manage-button">Manage Users</a>
        <div id="date-time" style="display: inline-block; padding-left: 50%;"></div>
    </nav>
</div>

<script>
    // Function to update the date and time
    function updateDateTime() {
        const now = new Date();
        const day = String(now.getDate()).padStart(2, '0');
        const month = String(now.getMonth() + 1).padStart(2, '0'); 
        const year = now.getFullYear();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const formattedDate = `${day}-${month}-${year}`;
        const formattedTime = `${hours}:${minutes}:${seconds}`;
        document.getElementById('date-time').textContent = `${formattedDate} ${formattedTime}`;
    }

    setInterval(updateDateTime, 1000);
    updateDateTime(); 
</script>

<center>
    <div>
        <h2>Booking Details</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Passenger Name</th>
                    <th>Train Number</th>
                    <th>Departure Date</th>
                    <th>From Station</th>
                    <th>To Station</th>
                    <th>Status</th>
                    <th>Cancellation Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_booked->num_rows > 0) {
                    while ($row = $result_booked->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['passenger_name'] . "</td>";
                        echo "<td>" . $row['train_number'] . "</td>";
                        echo "<td>" . $row['departure_date'] . "</td>";
                        echo "<td>" . $row['from_station'] . "</td>";
                        echo "<td>" . $row['to_station'] . "</td>";
                        echo "<td>" . $row['status'] . "</td>";
                        echo "<td>" . $row['cancellation_date'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No booked tickets found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div>
        <h2>Cancellation Details</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Passenger Name</th>
                    <th>Train Number</th>
                    <th>Departure Date</th>
                    <th>From Station</th>
                    <th>To Station</th>
                    <th>Status</th>
                    <th>Cancellation Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_canceled->num_rows > 0) {
                    while ($row = $result_canceled->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['passenger_name'] . "</td>";
                        echo "<td>" . $row['train_number'] . "</td>";
                        echo "<td>" . $row['departure_date'] . "</td>";
                        echo "<td>" . $row['from_station'] . "</td>";
                        echo "<td>" . $row['to_station'] . "</td>";
                        echo "<td>" . $row['status'] . "</td>";
                        echo "<td>" . $row['cancellation_date'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No canceled tickets found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</center>

<?php
$conn->close();
?>

</body>
</html>
