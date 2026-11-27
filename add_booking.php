
<?php
require_once "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $employee_id = (int)($_POST["employee_id"] ?? 0);
    $resource_type = $_POST["resource_type"] ?? "";
    $resource_id = (int)($_POST["resource_id"] ?? 0);
    $start_time = $_POST["start_time"] ?? "";
    $end_time = $_POST["end_time"] ?? "";

    if ($employee_id < 1 || $resource_id < 1 ||
        !in_array($resource_type, ["desk", "room"], true) ||
        !$start_time || !$end_time ||
        strtotime($end_time) <= strtotime($start_time)) {
        $message = "Please enter valid booking details.";
    } else {
        $desk_id = $resource_type === "desk" ? $resource_id : null;
        $room_id = $resource_type === "room" ? $resource_id : null;

        $stmt = $conn->prepare(
            "INSERT INTO BOOKING
             (employee_id, desk_id, room_id, start_time, end_time)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "iiiss",
            $employee_id,
            $desk_id,
            $room_id,
            $start_time,
            $end_time
        );

        try {
            if ($stmt->execute()) {
                $message = "Booking created successfully!";
            }
        } catch (mysqli_sql_exception $e) {
            $message = "Booking could not be created. Check the employee, resource and time availability.";
        }

        $stmt->close();
    }
}

$desks = $conn->query(
    "SELECT desk_id, desk_code FROM DESK ORDER BY desk_code"
);

$rooms = $conn->query(
    "SELECT room_id, room_name FROM ROOM ORDER BY room_name"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SmartSpace - Add Booking</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    padding: 30px;
}
.container {
    max-width: 600px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
}
input, select, button {
    width: 100%;
    padding: 11px;
    margin: 9px 0 17px;
    box-sizing: border-box;
}
button {
    background: #2463a6;
    color: white;
    border: none;
    cursor: pointer;
}
.message {
    color: #166534;
}
</style>
</head>

<body>
<div class="container">
    <h1>Create a Booking</h1>

    <?php if ($message): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Employee ID</label>
        <input type="number" name="employee_id" min="1" required>

        <label>Resource Type</label>
        <select name="resource_type" required>
            <option value="desk">Desk</option>
            <option value="room">Meeting Room</option>
        </select>

        <label>Select Resource</label>
<select name="resource_id" required>
    <optgroup label="Desks">
        <?php while ($desk = $desks->fetch_assoc()): ?>
            <option value="<?php echo (int)$desk["desk_id"]; ?>">
                <?php echo htmlspecialchars($desk["desk_code"]); ?>
            </option>
        <?php endwhile; ?>
    </optgroup>

    <optgroup label="Meeting Rooms">
        <?php while ($room = $rooms->fetch_assoc()): ?>
            <option value="<?php echo (int)$room["room_id"]; ?>">
                <?php echo htmlspecialchars($room["room_name"]); ?>
            </option>
        <?php endwhile; ?>
    </optgroup>
</select>

        <label>Start Time</label>
        <input type="datetime-local" name="start_time" required>

        <label>End Time</label>
        <input type="datetime-local" name="end_time" required>

        <button type="submit">Create Booking</button>
    </form>

    <p><a href="index.php">Back to Home</a></p>
</div>

<script>
const typeSelect = document.getElementById("resource_type");
const deskSelect = document.getElementById("desk_select");
const roomSelect = document.getElementById("room_select");

function updateResourceOptions() {
    const isDesk = typeSelect.value === "desk";

    deskSelect.disabled = !isDesk;
    deskSelect.hidden = !isDesk;

    roomSelect.disabled = isDesk;
    roomSelect.hidden = isDesk;
}

typeSelect.addEventListener("change", updateResourceOptions);
updateResourceOptions();
</script>

</body>
</html>
