
<?php
require_once "db_connect.php";

$sql = "SELECT R.room_name, R.capacity, R.room_status, Z.zone_name
        FROM ROOM R
        JOIN ZONE Z ON R.zone_id = Z.zone_id
        ORDER BY R.room_name";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartSpace - Meeting Rooms</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #2463a6;
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Meeting Rooms</h1>
    <p>View room capacity, zone and current stored status.</p>

    <table>
        <tr>
            <th>Room Name</th>
            <th>Capacity</th>
            <th>Zone</th>
            <th>Status</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row["room_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["capacity"]); ?></td>
            <td><?php echo htmlspecialchars($row["zone_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["room_status"]); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="index.php">Back to Home</a></p>
</div>
</body>
</html>
