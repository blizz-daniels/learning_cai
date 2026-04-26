// Set your database connection details


<?php
session_start();

// Set your database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "exam";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to update the timer value in the database
function updateTimerValue($userId, $timerValue) {
    global $conn;

    $sql = "INSERT INTO timers (user_id, timer_value) VALUES ($userId, $timerValue)
            ON DUPLICATE KEY UPDATE timer_value = $timerValue";
    $conn->query($sql);
}

if (isset($_POST['timerValue'])) {
    $userId = 1; // Replace with your user ID
    $timerValue = $_POST['timerValue'];
    updateTimerValue($userId, $timerValue);
}

// Close the database connection
$conn->close();
?>
