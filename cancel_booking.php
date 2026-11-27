
<?php
require_once "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $booking_id = (int)($_POST["booking_id"] ?? 0);
    $reason = trim($_POST["reason"] ?? "");

    if ($booking_id < 1 || $reason === "") {
        $message = "Please enter a valid Booking ID and cancellation reason.";
    } else {
        try {
            $conn->begin_transaction();

            $stmt = $conn->prepare(
                "SELECT booking_status FROM BOOKING
                 WHERE booking_id = ? FOR UPDATE"
            );
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $booking = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$booking) {
                throw new Exception("Booking not found.");
            }

            if ($booking["booking_status"] !== "Confirmed") {
                throw new Exception("Only confirmed bookings can be cancelled.");
            }

            $stmt = $conn->prepare(
                "UPDATE BOOKING
                 SET booking_status = 'Cancelled'
                 WHERE booking_id = ?"
            );
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare(
                "INSERT INTO CANCELLATION (booking_id, reason)
                 VALUES (?, ?)"
            );
            $stmt->bind_param("is", $booking_id, $reason);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            $message = "Booking cancelled successfully!";
        } catch (Throwable $e) {
            $conn->rollback();
            $message = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cancel Booking - SmartSpace</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    padding: 30px;
}
.container {
    max-width: 550px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
}
input, textarea, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0 18px;
    box-sizing: border-box;
}
button {
    background: #b91c1c;
    color: white;
    border: none;
    cursor: pointer;
}
</style>
</head>
<body>

<div class="container">
    <h1>Cancel Booking</h1>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Booking ID</label>
        <input type="number" name="booking_id" min="1" required>

        <label>Cancellation Reason</label>
        <textarea name="reason" required></textarea>

        <button type="submit">Cancel Booking</button>
    </form>

    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
