<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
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
            background: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        
        button:hover {
            background: #218838;
        }
        
        .btn-cancel {
            background: #6c757d;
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
            <a href="events.php">← Back to Events</a>
        </div>
        
        <h1>Add New Event</h1>
        
        <form method="POST">
            <div class="form-group">
                <label>Event Name:</label>
                <input type="text" name="EventName" required>
            </div>
            
            <div class="form-group">
                <label>Date:</label>
                <input type="date" name="Date" required>
            </div>
            
            <div class="form-group">
                <label>Time:</label>
                <input type="time" name="Time" required>
            </div>
            
            <div class="form-group">
                <label>Venue ID:</label>
                <input type="number" name="VenueID" required>
            </div>
            
            <div class="form-group">
                <label>Staff ID:</label>
                <input type="number" name="StaffID" required>
            </div>
            
            <button type="submit">Add Event</button>
            <a href="events.php" class="btn btn-cancel">Cancel</a>
        </form>
        
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                include 'config.php';
                
                $EventName = $_POST['EventName'];
                $Date = $_POST['Date'];
                $Time = $_POST['Time'];
                $VenueID = $_POST['VenueID'];
                $StaffID = $_POST['StaffID'];
                
                $sql = "INSERT INTO Event (EventName, Date, Time, VenueID, StaffID) 
                        VALUES ('$EventName', '$Date', '$Time', '$VenueID', '$StaffID')";
                
                if ($conn->query($sql) === TRUE) {
                    echo "<p style='color: green; margin-top: 20px;'>Event added successfully!</p>";
                    echo "<script>setTimeout(function() { window.location.href = 'events.php'; }, 1500);</script>";
                } else {
                    echo "<p style='color: red; margin-top: 20px;'>Error: " . $conn->error . "</p>";
                }
                
                $conn->close();
            }
        ?>
    </div>
</body>
</html>
