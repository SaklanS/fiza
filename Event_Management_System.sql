-- Event Management System Database Schema (Simplified)

-- 1. Participant Table
CREATE TABLE Participant (
    ParticipantID INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100),
    Phone VARCHAR(15)
);

-- 2. Venue Table
CREATE TABLE Venue (
    VenueID INT PRIMARY KEY AUTO_INCREMENT,
    VenueName VARCHAR(100) NOT NULL,
    Location VARCHAR(200),
    Capacity INT
);

-- 3. Staff Table
CREATE TABLE Staff (
    StaffID INT PRIMARY KEY AUTO_INCREMENT,
    StaffName VARCHAR(100) NOT NULL,
    Role VARCHAR(50),
    Contact VARCHAR(15)
);

-- 4. Event Table
CREATE TABLE Event (
    EventID INT PRIMARY KEY AUTO_INCREMENT,
    EventName VARCHAR(100) NOT NULL,
    Date DATE,
    Time TIME,
    VenueID INT,
    StaffID INT,
    FOREIGN KEY (VenueID) REFERENCES Venue(VenueID),
    FOREIGN KEY (StaffID) REFERENCES Staff(StaffID)
);

-- 5. Registration Table
CREATE TABLE Registration (
    RegistrationID INT PRIMARY KEY AUTO_INCREMENT,
    ParticipantID INT,
    EventID INT,
    RegistrationDate DATE,
    FOREIGN KEY (ParticipantID) REFERENCES Participant(ParticipantID),
    FOREIGN KEY (EventID) REFERENCES Event(EventID)
);
