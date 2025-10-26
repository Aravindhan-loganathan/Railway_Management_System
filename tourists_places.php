<?php
// Database connection settings
$servername = "localhost"; // Change if necessary
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "railway"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to select tourist places including nearest_railway_station
$sql = "SELECT place_name, state, description, attractions, nearest_railway_station FROM tourist_places";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Places</title>
    <link rel="stylesheet" href="front.css">
    <link rel="icon" href="./images/railicon.jpg">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }
        .nav {
            background-color: #333;
            color: white;
            padding: 10px;
        }
        .nav h1 {
            margin: 0;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .contact {
            text-align: center;
            margin-top: 20px;
        }
        h2 {
            text-align: center;
            margin: 20px 0; /* Add margin to the heading */
        }
    </style>
</head>
<body>
    <div class="nav">
        <nav>
            <h1 style="padding-left: 30px; display:inline-block">Tourist Places</h1>
        </nav>
    </div>
    <div class="container">
        <!-- Table to display tourist places -->
        <table>
            <thead>
                <tr>
                    <th>Place Name</th>
                    <th>State</th>
                    <th>Description</th>
                    <th>Attractions</th>
                    <th>Nearest Railway Station</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>" . htmlspecialchars($row["place_name"]) . "</td>
                            <td>" . htmlspecialchars($row["state"]) . "</td>
                            <td>" . htmlspecialchars($row["description"]) . "</td>
                            <td>" . htmlspecialchars($row["attractions"]) . "</td>
                            <td>" . htmlspecialchars($row["nearest_railway_station"]) . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No tourist places found.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
    <div class="contact">
        <p>For more details contact us:</p>
        <p>+91 73737 74747</p>
        <p>irctsrn@gmail.com</p>
    </div>
</body>
</html>
