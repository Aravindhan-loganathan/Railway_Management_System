<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "railway";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare and bind
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    // Check if username exists
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            // Start session and set session variables
            $_SESSION['username'] = $username;
            // Send a success response
            echo json_encode(['success' => true, 'message' => "Login successful! Welcome, " . htmlspecialchars($username)]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => "Invalid password."]);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => "No user found with that username."]);
        exit;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>
