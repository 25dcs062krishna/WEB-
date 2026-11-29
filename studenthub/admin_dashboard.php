
<?php
require_once "admin_authentication.php";
require_once "mysqli_connection.php";

$totalUsers = 0;
$totalStudents = 0;
$totalEvents = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM student_users");
$totalUsers = $result->fetch_assoc()["total"];

$result = $conn->query("SELECT COUNT(*) AS total FROM student_users WHERE role = 'student'");
$totalStudents = $result->fetch_assoc()["total"];

$result = $conn->query("SELECT COUNT(*) AS total FROM events");
$totalEvents = $result->fetch_assoc()["total"];

$result = $conn->query("SELECT id, fullname, student_id, email, role FROM student_users ORDER BY id DESC LIMIT 5");
$latestRegistrations = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - StudentHub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
        }

        header {
            background: #1d3557;
            color: white;
            padding: 20px 30px;
        }

        nav {
            background: #ffffff;
            padding: 15px 30px;
            box-shadow: 0 2px 5px #ddd;
        }

        nav a {
            color: #1d3557;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ddd;
        }

        .card h3 {
            color: #64748b;
            margin-top: 0;
        }

        .card p {
            font-size: 32px;
            color: #1d3557;
            font-weight: bold;
            margin-bottom: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1d3557;
            color: white;
        }

        .section {
            margin-top: 35px;
        }

        @media (max-width: 600px) {
            nav a {
                display: inline-block;
                margin: 8px;
            }

            .container {
                padding: 12px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>StudentHub Admin Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION["fullname"] ?? "Administrator"); ?>!</p>
</header>
   
<nav>
    <?php if ($_SESSION["role"] === "admin"): ?>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="events.php">Manage Events</a>
        <a href="student.php">Manage Students</a>
        <a href="audit_logs.php">Audit Logs</a>
    <?php else: ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="attendance.php">Attendance</a>
        <a href="assignments.php">Assignments</a>
        <a href="materials.php">Materials</a>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <h2>Dashboard Overview</h2>

    <div class="stats">
        <div class="card">
            <h3>Total Users</h3>
            <p><?php echo $totalUsers; ?></p>
        </div>

        <div class="card">
            <h3>Total Students</h3>
            <p><?php echo $totalStudents; ?></p>
        </div>

        <div class="card">
            <h3>Total Events</h3>
            <p><?php echo $totalEvents; ?></p>
        </div>
    </div>

    <div class="section">
        <h2>Latest Registrations</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($latestRegistrations) > 0): ?>
                    <?php foreach ($latestRegistrations as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user["id"]); ?></td>
                            <td><?php echo htmlspecialchars($user["fullname"]); ?></td>
                            <td><?php echo htmlspecialchars($user["student_id"]); ?></td>
                            <td><?php echo htmlspecialchars($user["email"]); ?></td>
                            <td><?php echo htmlspecialchars($user["role"]); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No registrations found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
