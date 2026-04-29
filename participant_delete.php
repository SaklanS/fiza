<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM Participant WHERE ParticipantID='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: participants.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
