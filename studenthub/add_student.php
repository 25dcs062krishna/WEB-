
<?php
require_once "admin_authentication.php";
require_once "mysqli_connection.php";
require_once "audit_log.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $student_id = trim($_POST["student_id"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $semester = trim($_POST["semester"] ?? "");

    if (
        $fullname == "" ||
        $student_id == "" ||
        $email == "" ||
        $phone == "" ||
        $course == "" ||
        $semester == ""
    ) {
        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone number must contain exactly 10 digits.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO student_users
            (fullname, student_id, email, phone, course, semester)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $fullname,
            $student_id,
            $email,
            $phone,
            $course,
            $semester
        );

        if ($stmt->execute()) {
            $message = "Student added successfully!";

            logActivity(
                $conn,
                "ADD_STUDENT",
                "Added student: " . $fullname . " (Student ID: " . $student_id . ")"
            );

        } else {
            $message = "Failed to add student. Email or Student ID may already exist.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - StudentHub</title>
</head>
<body>

    <h1>Add New Student</h1>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST" action="">

        <label>Full Name:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Student ID:</label><br>
        <input type="text" name="student_id" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" required><br><br>

        <label>Semester:</label><br>
        <input type="number" name="semester" min="1" required><br><br>

        <button type="submit">Add Student</button>

    </form>

    <br>
    <a href="student.php">View Student Records</a>

</body>
</html>
