
<?php
require_once "admin_authentication.php";
require_once "mysqli_connection.php";

$search = trim($_GET["search"] ?? "");
$course = trim($_GET["course"] ?? "");
$semester = trim($_GET["semester"] ?? "");

$searchTerm = "%" . $search . "%";

$sql = "SELECT * FROM student_users
        WHERE (fullname LIKE ? OR email LIKE ? OR student_id LIKE ?)
        AND (? = '' OR course = ?)
        AND (? = '' OR semester = ?)
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssss",
    $searchTerm,
    $searchTerm,
    $searchTerm,
    $course,
    $course,
    $semester,
    $semester
);

$stmt->execute();
$result = $stmt->get_result();

$courses = $conn->query(
    "SELECT DISTINCT course FROM student_users ORDER BY course"
);

$semesters = $conn->query(
    "SELECT DISTINCT semester FROM student_users ORDER BY semester"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentHub - Student Management</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            color: #334155;
        }

        header {
            background: #1d3557;
            color: white;
            padding: 20px 30px;
        }

        header h1 {
            margin: 0;
        }

        nav {
            background: white;
            padding: 16px 30px;
            box-shadow: 0 2px 5px #ddd;
        }

        nav a {
            color: #1d3557;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ddd;
        }

        h2 {
            color: #1d3557;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-bottom: 25px;
        }

        input, select {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 14px;
        }

        input {
            flex: 2;
            min-width: 180px;
        }

        select {
            flex: 1;
            min-width: 140px;
        }

        button, .add-btn {
            background: #1d3557;
            color: white;
            padding: 11px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button:hover, .add-btn:hover {
            background: #274b78;
        }

        .reset-btn {
            color: #1d3557;
            text-decoration: none;
            font-weight: bold;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 850px;
        }

        th, td {
            padding: 13px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #1d3557;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .action-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .edit-btn {
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete-btn {
            background: #dc2626;
            padding: 8px 12px;
        }

        .delete-form {
            margin: 0;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        @media (max-width: 600px) {
            .container {
                margin: 15px;
                padding: 15px;
            }

            nav a {
                display: inline-block;
                margin: 8px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>StudentHub</h1>
    <p>Student Management Portal</p>
</header>

<nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="student.php">Manage Students</a>
    <a href="events.php">Manage Events</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <h2>Student Management</h2>
    <p>Manage all registered students from here.</p>

    <h2>Search and Filter Students</h2>

    <form method="GET" action="" class="filter-form">

        <input
            type="text"
            name="search"
            placeholder="Name, Email or Student ID"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="course">
            <option value="">All Courses</option>

            <?php while ($row = $courses->fetch_assoc()) { ?>
                <option
                    value="<?php echo htmlspecialchars($row["course"]); ?>"
                    <?php echo ($course == $row["course"]) ? "selected" : ""; ?>
                >
                    <?php echo htmlspecialchars($row["course"]); ?>
                </option>
            <?php } ?>
        </select>

        <select name="semester">
            <option value="">All Semesters</option>

            <?php while ($row = $semesters->fetch_assoc()) { ?>
                <option
                    value="<?php echo htmlspecialchars($row["semester"]); ?>"
                    <?php echo ($semester == $row["semester"]) ? "selected" : ""; ?>
                >
                    <?php echo htmlspecialchars($row["semester"]); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Search / Filter</button>
        <a href="student.php" class="reset-btn">Reset</a>

    </form>

    <div class="top-actions">
        <h2>Student Records</h2>
        <a href="add_student.php" class="add-btn">+ Add New Student</a>
    </div>

    <div class="table-wrapper">

        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Student ID</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Semester</th>
                <th>Action</th>
            </tr>

            <?php if ($result->num_rows > 0) { ?>

                <?php while ($student = $result->fetch_assoc()) { ?>

                    <tr>
                        <td><?php echo htmlspecialchars($student["id"]); ?></td>
                        <td><?php echo htmlspecialchars($student["fullname"]); ?></td>
                        <td><?php echo htmlspecialchars($student["student_id"]); ?></td>
                        <td><?php echo htmlspecialchars($student["email"]); ?></td>
                        <td><?php echo htmlspecialchars($student["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($student["course"]); ?></td>
                        <td><?php echo htmlspecialchars($student["semester"]); ?></td>

                        <td>
                            <div class="action-links">

                                <a class="edit-btn"
                                   href="edit_student.php?id=<?php echo $student['id']; ?>">
                                    Edit
                                </a>

                                <form action="delete_student.php" method="POST"
                                      class="delete-form"
                                      onsubmit="return confirm('Are you sure you want to delete this student?');">

                                    <input type="hidden" name="id"
                                           value="<?php echo htmlspecialchars($student['id']); ?>">

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8">No student records found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
