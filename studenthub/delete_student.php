
<?php

require_once "admin_authentication.php";
require_once "mysqli_connection.php";
require_once "audit_log.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) ($_POST["id"] ?? 0);

    if ($id > 0) {

        $stmt = $conn->prepare(
            "SELECT fullname, student_id FROM student_users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $student = $result->fetch_assoc();

        $stmt->close();

        if ($student) {

            $stmt = $conn->prepare(
                "DELETE FROM student_users WHERE id = ?"
            );

            $stmt->bind_param("i", $id);

            if ($stmt->execute() && $stmt->affected_rows > 0) {

                $message = "Student deleted successfully!";

                logActivity(
                    $conn,
                    "DELETE_STUDENT",
                    "Deleted student: " . $student["fullname"] . " (Student ID: " . $student["student_id"] . ")"
                );

            } else {
                $message = "Failed to delete student.";
            }

            $stmt->close();

        } else {
            $message = "Student record not found.";
        }

    } else {
        $message = "Invalid student ID.";
    }

} else {
    $message = "Invalid request.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student - StudentHub</title>
</head>
<body>

    <h1>Delete Student</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="student.php">Back to Student Records</a>

</body>
</html>
