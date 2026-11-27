
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSpace | Office Booking</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f2f5fa;
            color: #243047;
        }

        header {
            background: #142b4a;
            color: white;
            padding: 25px 8%;
        }

        header h1 {
            font-size: 30px;
        }

        header p {
            margin-top: 8px;
            color: #cbd7e8;
        }

        nav {
            background: white;
            padding: 17px 8%;
            box-shadow: 0 2px 8px #00000012;
        }

        nav a {
            color: #142b4a;
            text-decoration: none;
            margin-right: 25px;
            font-weight: bold;
        }

        main {
            padding: 45px 8%;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #142b4a;
            margin-bottom: 12px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .card h3 {
            margin-bottom: 12px;
            color: #142b4a;
        }

        .card a {
            display: inline-block;
            margin-top: 15px;
            background: #2463a6;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #64748b;
        }
    </style>
</head>

<body>

<header>
    <h1>SmartSpace</h1>
    <p>Smart Office Seat & Co-working Space Allocation System</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="search_booking.php">Bookings</a>
    <a href="desks.php">Desks</a>
    <a href="rooms.php">Meeting Rooms</a>
    <a href="add_booking.php">Add Booking</a>
    <a href="cancel_booking.php">Cancel Booking</a>
    <a href="employees.php">Employees</a>
</nav>

<main>

    <section class="welcome">
        <h2>Welcome to SmartSpace!</h2>
        <p>
            Manage office desks, meeting rooms and employee bookings
            through one simple workspace platform.
        </p>
    </section>

    <section class="cards">

        <div class="card">
            <h3>Employee Bookings</h3>
            <p>View employee reservation details.</p>
            <a href="search_booking.php">View Bookings</a>
        </div>

        <div class="card">
            <h3>Desk Allocation</h3>
            <p>Manage office seating resources.</p>
            <a href="search_booking.php">Explore</a>
        </div>

        <div class="card">
            <h3>Meeting Rooms</h3>
            <p>Manage meeting room reservations.</p>
            <a href="search_booking.php">Explore</a>
        </div>

    </section>

</main>

<footer>
    SmartSpace DBMS Project | K.R. Mangalam University | 2026–2027
</footer>

</body>
</html>
