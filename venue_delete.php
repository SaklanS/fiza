<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM Venue WHERE VenueID='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: venues.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
