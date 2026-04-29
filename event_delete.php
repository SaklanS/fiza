<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM Event WHERE EventID='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: events.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
