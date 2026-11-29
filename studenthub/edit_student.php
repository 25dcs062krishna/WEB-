
<?php

require_once "admin_authentication.php";
require_once "mysqli_connection.php";
require_once "audit_log.php";

$message = "";
$student = null;

if (isset($_GET["id"])) {

    $id = (int) $_GET["id"];

    $stmt = $conn->prepare(
        "SELECT id, fullname, student_id, email, phone, course, semester
         FROM student_users WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) ($_POST["id"] ?? 0);
    $fullname = trim($_POST["fullname"] ?? "");
    $student_id = trim($_POST["student_id"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $semester = trim($_POST["semester"] ?? "");

    if (
        $id <= 0 || $fullname == "" || $student_id == "" ||
        $email == "" || $phone == "" || $course == "" || $semester == ""
    ) {
        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone number must contain exactly 10 digits.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE student_users
             SET fullname = ?, student_id = ?, email = ?,
                 phone = ?, course = ?, semester = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssssi",
            $fullname,
            $student_id,
            $email,
            $phone,
            $course,
            $semester,
            $id
        );

        if ($stmt->execute()) {

            $message = "Student updated successfully!";

            logActivity(
                $conn,
                "UPDATE_STUDENT",
                "Updated student: " . $fullname . " (Student ID: " . $student_id . ")"
            );

        } else {
            $message = "Failed to update student. Email or Student ID may already exist.";
        }

        $stmt->close();

        $stmt = $conn->prepare(
            "SELECT id, fullname, student_id, email, phone, course, semester
             FROM student_users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $student = $result->fetch_assoc();

        $stmt->close();
    }
}

if (!$student && isset($_GET["id"]) && $message == "") {
    $message = "Student record not found.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - StudentHub</title>
</head>
<body>

    <h1>Edit Student Details</h1>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <?php if ($student) { ?>

    <form method="POST" action="">

        <input type="hidden" name="id"
               value="<?php echo htmlspecialchars($student["id"]); ?>">

        <label>Full Name:</label><br>
        <input type="text" name="fullname"
               value="<?php echo htmlspecialchars($student["fullname"]); ?>" required><br><br>

        <label>Student ID:</label><br>
        <input type="text" name="student_id"
               value="<?php echo htmlspecialchars($student["student_id"]); ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($student["email"]); ?>" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($student["phone"]); ?>" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course"
               value="<?php echo htmlspecialchars($student["course"]); ?>" required><br><br>

        <label>Semester:</label><br>
        <input type="number" name="semester" min="1"
               value="<?php echo htmlspecialchars($student["semester"]); ?>" required><br><br>

        <button type="submit">Update Student</button>

    </form>

    <?php } ?>

    <br>
    <a href="student.php">Back to Student Records</a>

</body>
</html>
