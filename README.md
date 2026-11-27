# SmartSpace – Smart Office Seat & Co-working Space Allocation System

## Project Overview

SmartSpace is a database-driven web application designed to manage office desks, meeting rooms and workspace bookings efficiently.

The system allows employees to view available workspaces, make bookings, search booking records and cancel reservations. It uses a relational MySQL database to maintain structured information and MongoDB to store flexible workspace configuration data.

## Objectives

- Simplify office desk and meeting room allocation.
- Prevent overlapping workspace reservations.
- Maintain employee and booking records.
- Track workspace availability.
- Demonstrate database management concepts through a real-time application.

## Key Features

- **Dashboard:** Displays workspace and booking information.
- **Employee Management:** View and search employee records.
- **Desk Management:** View desks and their availability.
- **Room Management:** View meeting rooms, capacities and statuses.
- **Booking Management:** Create workspace reservations.
- **Booking Cancellation:** Cancel existing reservations.
- **Booking Search:** Search for booking information.
- **Database Security:** Uses prepared statements to reduce SQL injection risks.

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Web page structure |
| CSS | User interface styling |
| PHP | Backend development |
| MySQL | Relational database |
| MongoDB Atlas | NoSQL configuration storage |
| MySQL Workbench | Database design and SQL execution |
| Draw.io | ER diagram design |
| Visual Studio Code | Code editing |
| XAMPP | Local PHP development server |

## Database Design

The project uses 11 relational tables:

1. EMPLOYEE
2. OFFICE
3. FLOOR
4. ZONE
5. DESK
6. ROOM
7. AMENITY
8. RESOURCE_AMENITY
9. BOOKING
10. CANCELLATION
11. ACCESS_LOG

### Advanced DBMS Concepts Implemented

- Primary and foreign keys
- Entity Relationship (ER) modelling
- Functional dependencies
- Normalization up to 3NF
- SQL joins and subqueries
- GROUP BY and HAVING
- UNION and UNION ALL
- Common Table Expressions (CTEs)
- Window functions
- Views and indexes
- SQL triggers
- Stored procedures
- User-defined functions
- Transactions, COMMIT, ROLLBACK and SAVEPOINT
- Database roles and privileges

## NoSQL Implementation

MongoDB Atlas is used to store flexible workspace configuration documents.

The NoSQL implementation demonstrates:

- Create
- Read
- Update
- Delete
- Aggregation

## Project Setup – Local Installation

### Requirements

- XAMPP
- MySQL Server
- Visual Studio Code
- Web browser

### Installation Steps

1. Install and open XAMPP.
2. Start Apache.
3. Make sure your MySQL Server is running.
4. Copy the project folder into:

   `C:\xampp\htdocs\SmartSpace`

5. Create a MySQL database named `SmartSpace`.
6. Import the supplied SQL script into MySQL Workbench or phpMyAdmin.
7. Configure `db_connect.php` with your local database credentials.
8. Open the following address in your browser:

   `http://localhost/SmartSpace/`


## Project Structure

```text
SmartSpace/
│
├── index.php
├── dashboard.php
├── employees.php
├── desks.php
├── rooms.php
├── add_booking.php
├── cancel_booking.php
├── search_booking.php
├── db_connect.php
│
├── SmartSpace_DBMS_SQL_Scripts.sql
│
└── README.md
```

## Project Applications

SmartSpace demonstrates how database management concepts can be applied to a practical office workspace allocation system.

It combines relational database management, web application development and NoSQL data storage in one academic project.

## Academic Project

**Team Members: Chaitanya Pal, Mirnal, Prashant Kumar

**Project Name:** SmartSpace – Smart Office Seat & Co-working Space Allocation System

**Course:** Database Management System (DBMS)

**Academic Year:** 2026–2027

**University:** K.R. Mangalam University

---

*Developed as part of the DBMS Capstone Project.*
