<!DOCTYPE html>
<html>
<head>
    <title>Edit Staff</title>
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
            <a href="staff.php">← Back to Staff</a>
        </div>
        
        <h1>Edit Staff</h1>
        
        <?php
            include 'config.php';
            
            $id = $_GET['id'];
            $sql = "SELECT * FROM Staff WHERE StaffID='$id'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
        ?>
        
        <form method="POST">
            <input type="hidden" name="StaffID" value="<?php echo $row['StaffID']; ?>">
            
            <div class="form-group">
                <label>Staff Name:</label>
                <input type="text" name="StaffName" value="<?php echo $row['StaffName']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Role:</label>
                <input type="text" name="Role" value="<?php echo $row['Role']; ?>">
            </div>
            
            <div class="form-group">
                <label>Contact:</label>
                <input type="text" name="Contact" value="<?php echo $row['Contact']; ?>">
            </div>
            
            <button type="submit">Update Staff</button>
            <a href="staff.php" class="btn btn-cancel">Cancel</a>
        </form>
        
        <?php
            } else {
                echo "<p>Staff not found</p>";
            }
            
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $StaffID = $_POST['StaffID'];
                $StaffName = $_POST['StaffName'];
                $Role = $_POST['Role'];
                $Contact = $_POST['Contact'];
                
                $sql = "UPDATE Staff SET StaffName='$StaffName', Role='$Role', Contact='$Contact' WHERE StaffID='$StaffID'";
                
                if ($conn->query($sql) === TRUE) {
                    echo "<p style='color: green; margin-top: 20px;'>Staff updated successfully!</p>";
                    echo "<script>setTimeout(function() { window.location.href = 'staff.php'; }, 1500);</script>";
                } else {
                    echo "<p style='color: red; margin-top: 20px;'>Error: " . $conn->error . "</p>";
                }
            }
            
            $conn->close();
        ?>
    </div>
</body>
</html>
