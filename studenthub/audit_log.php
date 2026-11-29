
<?php
require_once "mysqli_connection.php";

function logActivity($conn, $action, $details) {

    $user_id = $_SESSION["user_id"] ?? null;

    $stmt = $conn->prepare(
        "INSERT INTO audit_logs (user_id, action, details) VALUES (?, ?, ?)"
    );

    $stmt->bind_param("iss", $user_id, $action, $details);

    $stmt->execute();

    $stmt->close();
}
?>
