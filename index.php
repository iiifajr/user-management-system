<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $name = $_POST['fullName'];
    $age = intval($_POST['age']);
    $status = 1;

    $stmt = $conn->prepare("INSERT INTO users (name, age, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $name, $age, $status);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);

    $result = $conn->query("SELECT status FROM users WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $new_status = $row['status'] == 1 ? 0 : 1;
        $conn->query("UPDATE users SET status = $new_status WHERE id = $id");
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$users_result = $conn->query("SELECT * FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        table { width: 50%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        .form-container { margin-bottom: 20px; }
        input[type="text"], input[type="number"] { padding: 5px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        input[type="submit"] { padding: 6px 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button { padding: 4px 8px; cursor: pointer; border-radius: 4px; border: 1px solid #ccc; }
    </style>
</head>
<body>

<div class="form-container">
    <form method="POST" action="">
        <label>Name: </label>
        <input type="text" name="fullName" required>
        <label>Age: </label>
        <input type="number" name="age" required>
        <input type="submit" name="add_user" value="Submit">
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $users_result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo $row['age']; ?></td>
            <td id="status-<?php echo $row['id']; ?>"><?php echo $row['status']; ?></td>
            <td>
                <button onclick="toggleStatus(<?php echo $row['id']; ?>)">Toggle</button>
            </td>
        </tr>
        <?php endwith; ?>
    </tbody>
</table>

<script>
function toggleStatus(userId) {
    fetch('toggle.php?id=' + userId)
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "0" || data.trim() === "1") {
            document.getElementById('status-' + userId).innerText = data.trim();
        } else {
            window.location.reload();
        }
    })
    .catch(err => {
        window.location.reload();
    });
}
</script>

</body>
</html>
