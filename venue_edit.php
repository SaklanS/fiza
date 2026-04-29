<!DOCTYPE html>
<html>
<head>
    <title>Edit Venue</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h1 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 14px;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.5);
        }
        
        button {
            background: #ffc107;
            color: black;
            padding: 12px 30px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        
        button:hover {
            background: #e0a800;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
        }
        
        .back-link {
            margin-bottom: 20px;
        }
        
        a {
            color: #007bff;
            text-decoration: none;
        }
        
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-link">
            <a href="venues.php">← Back to Venues</a>
        </div>
        
        <h1>Edit Venue</h1>
        
        <?php
            include 'config.php';
            
            $id = $_GET['id'];
            $sql = "SELECT * FROM Venue WHERE VenueID='$id'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
        ?>
        
        <form method="POST">
            <input type="hidden" name="VenueID" value="<?php echo $row['VenueID']; ?>">
            
            <div class="form-group">
                <label>Venue Name:</label>
                <input type="text" name="VenueName" value="<?php echo $row['VenueName']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Location:</label>
                <input type="text" name="Location" value="<?php echo $row['Location']; ?>">
            </div>
            
            <div class="form-group">
                <label>Capacity:</label>
                <input type="number" name="Capacity" value="<?php echo $row['Capacity']; ?>">
            </div>
            
            <button type="submit">Update Venue</button>
            <a href="venues.php" class="btn btn-cancel">Cancel</a>
        </form>
        
        <?php
            } else {
                echo "<p>Venue not found</p>";
            }
            
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $VenueID = $_POST['VenueID'];
                $VenueName = $_POST['VenueName'];
                $Location = $_POST['Location'];
                $Capacity = $_POST['Capacity'];
                
                $sql = "UPDATE Venue SET VenueName='$VenueName', Location='$Location', Capacity='$Capacity' WHERE VenueID='$VenueID'";
                
                if ($conn->query($sql) === TRUE) {
                    echo "<p style='color: green; margin-top: 20px;'>Venue updated successfully!</p>";
                    echo "<script>setTimeout(function() { window.location.href = 'venues.php'; }, 1500);</script>";
                } else {
                    echo "<p style='color: red; margin-top: 20px;'>Error: " . $conn->error . "</p>";
                }
            }
            
            $conn->close();
        ?>
    </div>
</body>
</html>
