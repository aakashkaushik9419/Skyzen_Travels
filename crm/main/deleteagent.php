<?php
// Database connection details
$servername = "localhost";
$username = "skyzen";
$password = "Skyzen@2024";
$dbname = "skyzen";   

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ID is provided in the URL
if (isset($_GET['ID'])) {
    $id = $_GET['ID'];

    $sql = "DELETE FROM users WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Agent deleted successfully!</div>";
    } else {

        echo "<div class='alert alert-danger'>Error deleting agent: " . $conn->error . "</div>";
    }

    header("Location: agents.php"); 
    exit();
} else {
    echo "<div class='alert alert-danger'>No agent ID specified.</div>";
}

// Close the database connection
$conn->close();
?>
