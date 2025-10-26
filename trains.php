<?php
// Database connection parameters
$host = 'localhost'; // Your database host
$user = 'root'; // Your database username
$pass = ''; // Your database password
$db_name = 'railway'; // Your database name

// Create a connection
$conn = new mysqli($host, $user, $pass, $db_name);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to select all trains
$sql = "SELECT * FROM trains";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trains Available - SmartRailNet</title>
    <link rel="stylesheet" href="front.css">
    <link rel="icon" href="./images/railicon.jpg">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .nav {
            background-color: #007bff;
            color: white;
            padding: 10px;
        }

        .nav h1 {
            margin: 0;
            display: inline-block;
            padding-left: 30px;
        }

        #date-time {
            font-family: Arial, sans-serif;
            font-size: 15px;
            margin-top: 20px;
            color: white;
        }

        /* Table styles */
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="nav">
        <nav>
            <h1>SmartRailNet</h1>
            <div id="date-time" style="display: inline-block; padding-left: 70%;"></div>
        </nav>
    </div>

    <script>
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

    <h2>Trains Available</h2>

    <table>
        <thead>
            <tr>
                <th>S.No</th>
                <th>Train Number</th>
                <th>Train Name</th>
                <th>Source Station</th>
                <th>Destination Station</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Available Seats</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if there are results and output them
            if ($result->num_rows > 0) {
                $s_no = 1; // Initialize serial number
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $s_no++ . "</td>"; // Display serial number
                    echo "<td>" . htmlspecialchars($row['train_number']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['train_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['source_station']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['destination_station']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['departure_time']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['arrival_time']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['available_seats']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No trains available</td></tr>";
            }

            // Close the database connection
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
