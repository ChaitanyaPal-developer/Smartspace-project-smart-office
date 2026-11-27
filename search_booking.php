
<?php
require_once "db_connect.php";

$employee_id = "";
$result = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $employee_id = trim($_POST["employee_id"] ?? "");

    if (!ctype_digit($employee_id) || (int)$employee_id < 1) {
        $error = "Please enter a valid Employee ID.";
    } else {
        $stmt = $conn->prepare(
            "SELECT booking_id, start_time, end_time, booking_status
             FROM BOOKING
             WHERE employee_id = ?
             ORDER BY start_time"
        );

        $id = (int)$employee_id;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSpace Bookings</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
            color: #243047;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        input, button {
            padding: 12px;
            margin-top: 12px;
        }

        input {
            width: 65%;
        }

        button {
            background: #2463a6;
            color: white;
            border: none;
            cursor: pointer;
        }

        .booking {
            background: #f1f5f9;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
        }

        .error {
            color: #b91c1c;
        }

        a {
            color: #2463a6;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>SmartSpace Bookings</h1>
    <p>Search employee bookings using Employee ID.</p>

    <form method="POST">
        <label>Employee ID:</label><br>
        <input type="number" name="employee_id"
               min="1" required
               value="<?php echo htmlspecialchars($employee_id); ?>">

        <button type="submit">Search</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($result !== null): ?>

        <h2>Search Results</h2>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="booking">
                    <strong>Booking ID:</strong>
                    <?php echo htmlspecialchars($row["booking_id"]); ?><br>

                    <strong>Start:</strong>
                    <?php echo htmlspecialchars($row["start_time"]); ?><br>

                    <strong>End:</strong>
                    <?php echo htmlspecialchars($row["end_time"]); ?><br>

                    <strong>Status:</strong>
                    <?php echo htmlspecialchars($row["booking_status"]); ?>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No bookings found for this employee.</p>

        <?php endif; ?>

    <?php endif; ?>

    <br>
    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
