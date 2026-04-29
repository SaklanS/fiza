# Event Management System - Simplified Proposal

## 4. Scope of the Project

The system will manage:
- Events (conferences, weddings, seminars, etc.)
- Participants (people registering for events)
- Venues (locations where events happen)
- Staff members (people working on events)
- Registrations (tracking who is registered for what events)

## 5. System Description

### Database Tables

#### **Participant Table**
- ParticipantID (Primary Key)
- Name
- Email
- Phone

#### **Event Table**
- EventID (Primary Key)
- EventName
- Date
- Time
- VenueID (Foreign Key)
- StaffID (Foreign Key)

#### **Venue Table**
- VenueID (Primary Key)
- VenueName
- Location
- Capacity

#### **Staff Table**
- StaffID (Primary Key)
- StaffName
- Role
- Contact

#### **Registration Table**
- RegistrationID (Primary Key)
- ParticipantID (Foreign Key)
- EventID (Foreign Key)
- RegistrationDate

### Entity Relationship Diagram

```
Participant ─────registers────→ Registration ─────for────→ Event
             (many-to-many)
```

## 7. Expected Benefits

1. **Centralized Data** - All event information stored in one database
2. **Easy Access** - Quickly find event, participant, and venue details
3. **Better Organization** - Track participants, staff, and venues efficiently
4. **Reduced Errors** - No duplicate data or lost information

## 8. Conclusion

This Event Management System database will help organizers manage events effectively by organizing all information (events, participants, venues, staff) in a structured and easy-to-access database.
