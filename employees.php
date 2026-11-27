
<?php
require_once "db_connect.php";


$search = trim($_GET["search"] ?? "");

$sql = "SELECT employee_id, full_name, email, department,
               role_name, active_status
        FROM EMPLOYEE
        WHERE full_name LIKE ? OR department LIKE ?
        ORDER BY full_name";

$stmt = $conn->prepare($sql);
$searchTerm = "%" . $search . "%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SmartSpace - Employees</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    padding: 30px;
}
.container {
    max-width: 1000px;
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

<h1>Employee Directory</h1>
<p>View registered SmartSpace employees.</p>


<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Search by employee name or department..."
        value="<?php echo htmlspecialchars($search); ?>"
        style="padding: 12px; width: 65%;"
    >

    <button type="submit" style="padding: 12px;">
        Search
    </button>

    <a href="employees.php">Clear</a>
</form>

<br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Role</th>
    <th>Status</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo (int)$row["employee_id"]; ?></td>
    <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
    <td><?php echo htmlspecialchars($row["email"]); ?></td>
    <td><?php echo htmlspecialchars($row["department"] ?? ""); ?></td>
    <td><?php echo htmlspecialchars($row["role_name"] ?? ""); ?></td>
    <td>
        <?php echo $row["active_status"] ? "Active" : "Inactive"; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>

<p><a href="index.php">Back to Home</a></p>

</div>
</body>
</html>
