<!DOCTYPE html>
<html>
<head>
    <title>Participants</title>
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
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h1 {
            margin-bottom: 20px;
            color: #333;
        }
        
        a {
            color: #007bff;
            text-decoration: none;
        }
        
        a:hover {
            text-decoration: underline;
        }
        
        .btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 3px;
            text-decoration: none;
            margin-bottom: 20px;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background: #218838;
        }
        
        .btn-danger {
            background: #dc3545;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-warning {
            background: #ffc107;
            color: black;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background: #007bff;
            color: white;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .back-link {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-link">
            <a href="index.php">← Back to Home</a>
        </div>
        
        <h1>Participants</h1>
        <a href="participant_add.php" class="btn">+ Add New Participant</a>
        
        <table>
            <tr>
                <th>Participant ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
            
            <?php
                include 'config.php';
                
                $sql = "SELECT * FROM Participant";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["ParticipantID"] . "</td>";
                        echo "<td>" . $row["Name"] . "</td>";
                        echo "<td>" . $row["Email"] . "</td>";
                        echo "<td>" . $row["Phone"] . "</td>";
                        echo "<td>";
                        echo "<a href='participant_edit.php?id=" . $row["ParticipantID"] . "' class='btn btn-warning'>Edit</a> ";
                        echo "<a href='participant_delete.php?id=" . $row["ParticipantID"] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No participants found</td></tr>";
                }
                
                $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
