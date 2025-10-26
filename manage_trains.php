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

// Function to add a train
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_train'])) {
    $train_number = $_POST['train_number'];
    $train_name = $_POST['train_name'];
    $source_station = $_POST['source_station'];
    $destination_station = $_POST['destination_station'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $available_seats = $_POST['available_seats'];

    $sql_add = "INSERT INTO trains (train_number, train_name, source_station, destination_station, departure_time, arrival_time, available_seats) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql_add);
    $stmt->bind_param("isssssi", $train_number, $train_name, $source_station, $destination_station, $departure_time, $arrival_time, $available_seats);
    $stmt->execute();
    $stmt->close();
}

// Function to delete a train
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_train'])) {
    $train_number = $_POST['train_number_delete'];
    $sql_delete = "DELETE FROM trains WHERE train_number = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("i", $train_number);
    $stmt->execute();
    $stmt->close();
}

// Fetch all trains for display
$sql_fetch = "SELECT * FROM trains";
$result_trains = $conn->query($sql_fetch);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Trains - SmartRailNet</title>
    <link rel="stylesheet" href="front.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .form-section {
            margin: 20px 0;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="number"], input[type="time"] {
            width: 200px;
            padding: 8px;
            margin-top: 5px;
        }
        .manage-button, .delete-button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .delete-button {
            background-color: #dc3545;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<h2>Manage Trains</h2>

<div class="form-section">
    <h3>Add Train</h3>
    <form method="POST">
        <label>Train Number:</label>
        <input type="number" name="train_number" required>
        
        <label>Train Name:</label>
        <input type="text" name="train_name" required>
        
        <label>Source Station:</label>
        <input type="text" name="source_station" required>
        
        <label>Destination Station:</label>
        <input type="text" name="destination_station" required>
        
        <label>Departure Time:</label>
        <input type="time" name="departure_time" required>
        
        <label>Arrival Time:</label>
        <input type="time" name="arrival_time" required>
        
        <label>Available Seats:</label>
        <input type="number" name="available_seats" required>
        
        <button type="submit" name="add_train" class="manage-button">Add Train</button>
    </form>
</div>

<div class="form-section">
    <h3>Delete Train</h3>
    <form method="POST">
        <label>Train Number:</label>
        <input type="number" name="train_number_delete" required>
        
        <button type="submit" name="delete_train" class="delete-button">Delete Train</button>
    </form>
</div>

<h3>Current Trains</h3>
<table>
    <thead>
        <tr>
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
        if ($result_trains->num_rows > 0) {
            while ($row = $result_trains->fetch_assoc()) {
                echo "<tr>";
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
            echo "<tr><td colspan='7'>No trains found</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>

<?php
$conn->close();
?>
