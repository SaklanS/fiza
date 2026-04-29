<!DOCTYPE html>
<html>
<head>
    <title>Add Registration</title>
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
            <a href="registrations.php">← Back to Registrations</a>
        </div>
        
        <h1>Add New Registration</h1>
        
        <form method="POST">
            <div class="form-group">
                <label>Participant ID:</label>
                <input type="number" name="ParticipantID" required>
            </div>
            
            <div class="form-group">
                <label>Event ID:</label>
                <input type="number" name="EventID" required>
            </div>
            
            <div class="form-group">
                <label>Registration Date:</label>
                <input type="date" name="RegistrationDate" required>
            </div>
            
            <button type="submit">Add Registration</button>
            <a href="registrations.php" class="btn btn-cancel">Cancel</a>
        </form>
        
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                include 'config.php';
                
                $ParticipantID = $_POST['ParticipantID'];
                $EventID = $_POST['EventID'];
                $RegistrationDate = $_POST['RegistrationDate'];
                
                $sql = "INSERT INTO Registration (ParticipantID, EventID, RegistrationDate) 
                        VALUES ('$ParticipantID', '$EventID', '$RegistrationDate')";
                
                if ($conn->query($sql) === TRUE) {
                    echo "<p style='color: green; margin-top: 20px;'>Registration added successfully!</p>";
                    echo "<script>setTimeout(function() { window.location.href = 'registrations.php'; }, 1500);</script>";
                } else {
                    echo "<p style='color: red; margin-top: 20px;'>Error: " . $conn->error . "</p>";
                }
                
                $conn->close();
            }
        ?>
    </div>
</body>
</html>
