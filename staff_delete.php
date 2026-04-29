<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM Staff WHERE StaffID='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: staff.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
