
<?php
require_once "db_connect.php";

$employeeCount = $conn->query("SELECT COUNT(*) AS total FROM EMPLOYEE")->fetch_assoc()['total'];

$deskCount = $conn->query("SELECT COUNT(*) AS total FROM DESK")->fetch_assoc()['total'];

$roomCount = $conn->query("SELECT COUNT(*) AS total FROM ROOM")->fetch_assoc()['total'];

$bookingCount = $conn->query("SELECT COUNT(*) AS total FROM BOOKING")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSpace Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            color: #243047;
        }

        header {
            background: #142b4a;
            color: white;
            padding: 25px 8%;
        }

        main {
            padding: 40px 8%;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        .card h3 {
            color: #64748b;
            font-size: 16px;
        }

        .number {
            font-size: 35px;
            font-weight: bold;
            color: #2463a6;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            color: #2463a6;
        }
    </style>
</head>

<body>

<header>
    <h1>SmartSpace Dashboard</h1>
    <p>Office Seat & Co-working Space Management</p>
</header>

<main>
    <h2>Database Overview</h2>

    <div class="cards">

        <div class="card">
            <h3>Total Employees</h3>
            <div class="number"><?php echo $employeeCount; ?></div>
        </div>

        <div class="card">
            <h3>Total Desks</h3>
            <div class="number"><?php echo $deskCount; ?></div>
        </div>

        <div class="card">
            <h3>Total Rooms</h3>
            <div class="number"><?php echo $roomCount; ?></div>
        </div>

        <div class="card">
            <h3>Total Bookings</h3>
            <div class="number"><?php echo $bookingCount; ?></div>
        </div>

    </div>

    <a href="index.php">Back to Home</a>
</main>

</body>
</html>
