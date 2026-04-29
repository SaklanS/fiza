<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM Registration WHERE RegistrationID='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: registrations.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
