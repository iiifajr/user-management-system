<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $result = $conn->query("SELECT status FROM users WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $new_status = $row['status'] == 1 ? 0 : 1;
        
        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_status, $id);
        
        if ($stmt->execute()) {
            echo $new_status;
        } else {
            echo "error";
        }
        $stmt->close();
    } else {
        echo "not_found";
    }
} else {
    echo "invalid_request";
}
?>
