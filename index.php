<!DOCTYPE html>
<html>
<head>
    <title>Event Management System</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        
        h1 {
            margin-bottom: 10px;
        }
        
        .nav {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .nav-card {
            background: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .nav-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .nav-card h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .nav-card a {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 3px;
            margin: 5px;
            transition: background 0.3s;
        }
        
        .nav-card a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Event Management System</h1>
            <p>Manage your events, participants, venues, and staff</p>
        </header>
        
        <div class="nav">
            <div class="nav-card">
                <h3>📅 Events</h3>
                <a href="events.php">View Events</a>
                <a href="event_add.php">Add Event</a>
            </div>
            
            <div class="nav-card">
                <h3>👥 Participants</h3>
                <a href="participants.php">View Participants</a>
                <a href="participant_add.php">Add Participant</a>
            </div>
            
            <div class="nav-card">
                <h3>📍 Venues</h3>
                <a href="venues.php">View Venues</a>
                <a href="venue_add.php">Add Venue</a>
            </div>
            
            <div class="nav-card">
                <h3>👔 Staff</h3>
                <a href="staff.php">View Staff</a>
                <a href="staff_add.php">Add Staff</a>
            </div>
            
            <div class="nav-card">
                <h3>📝 Registrations</h3>
                <a href="registrations.php">View Registrations</a>
                <a href="registration_add.php">Add Registration</a>
            </div>
        </div>
    </div>
</body>
</html>
