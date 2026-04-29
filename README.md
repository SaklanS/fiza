# Event Management System - CRUD Application

Simple PHP & MySQL CRUD application for managing events, participants, venues, staff, and registrations.

## Setup Instructions

### 1. Create Database
First, create the database using the SQL schema:

- Open **phpMyAdmin** (http://localhost/phpmyadmin)
- Create a new database named `event_management`
- Import the SQL file `Event_Management_System.sql` to create all tables

### 2. Update Database Connection (if needed)
Edit `config.php` if your database credentials are different:
```php
$servername = "localhost";
$username = "root";
$password = "";  // Your MySQL password
$dbname = "event_management";
```

### 3. Start Your Server
- Make sure XAMPP is running (Apache & MySQL)
- Place all files in `C:\xampp\htdocs\fiza\`

### 4. Access the Application
Open your browser and go to:
```
http://localhost/fiza/
```

## File Structure

```
fiza/
├── config.php                 # Database connection
├── index.php                  # Home page
│
├── events.php                 # View events
├── event_add.php              # Add new event
├── event_edit.php             # Edit event
├── event_delete.php           # Delete event
│
├── participants.php           # View participants
├── participant_add.php        # Add participant
├── participant_edit.php       # Edit participant
├── participant_delete.php     # Delete participant
│
├── venues.php                 # View venues
├── venue_add.php              # Add venue
├── venue_edit.php             # Edit venue
├── venue_delete.php           # Delete venue
│
├── staff.php                  # View staff
├── staff_add.php              # Add staff member
├── staff_edit.php             # Edit staff member
├── staff_delete.php           # Delete staff member
│
├── registrations.php          # View registrations
├── registration_add.php       # Add registration
├── registration_edit.php      # Edit registration
├── registration_delete.php    # Delete registration
│
├── Event_Management_System.sql   # Database schema
└── Event_Management_System_Simplified.md
```

## Features

✅ **Create** - Add new events, participants, venues, staff, and registrations
✅ **Read** - View all records in table format
✅ **Update** - Edit existing records
✅ **Delete** - Remove records with confirmation

## Database Tables

### Participant
- ParticipantID (Primary Key)
- Name
- Email
- Phone

### Event
- EventID (Primary Key)
- EventName
- Date
- Time
- VenueID (Foreign Key)
- StaffID (Foreign Key)

### Venue
- VenueID (Primary Key)
- VenueName
- Location
- Capacity

### Staff
- StaffID (Primary Key)
- StaffName
- Role
- Contact

### Registration
- RegistrationID (Primary Key)
- ParticipantID (Foreign Key)
- EventID (Foreign Key)
- RegistrationDate

## How to Use

### Add New Record
1. Click on the category (Events, Participants, etc.)
2. Click "Add New [Item]" button
3. Fill in the form fields
4. Click "Add [Item]" to save

### Edit Record
1. Go to the category page
2. Click "Edit" button next to the record
3. Modify the fields
4. Click "Update [Item]" to save changes

### Delete Record
1. Go to the category page
2. Click "Delete" button next to the record
3. Confirm the deletion

## Navigation
- **Home Page** - Central hub with links to all modules
- **Back Links** - Every page has a back button to return to previous page

## Styling
- Clean, simple Bootstrap-inspired design
- Responsive layout
- Color-coded buttons (Green=Add, Yellow=Edit, Red=Delete)
- Hover effects on tables and buttons

## Notes
- No complex security measures (as requested)
- Simple form validation on frontend
- Direct SQL queries (no prepared statements)
- Automatic redirect after successful operations

---
**Created for: Event Management System Project**
**Course: Introduction to Database System Lab**
