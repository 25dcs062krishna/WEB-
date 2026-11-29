
<?php
require_once "admin_authentication.php";
require_once "mysqli_connection.php";

$sql = "SELECT audit_logs.id, audit_logs.user_id, student_users.fullname,
        audit_logs.action, audit_logs.details, audit_logs.created_at
        FROM audit_logs
        LEFT JOIN student_users ON audit_logs.user_id = student_users.id
        ORDER BY audit_logs.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentHub - Audit Logs</title>

    <style>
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

        nav {
            background: white;
            padding: 15px 30px;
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
            padding: 25px;
            background: white;
            border-radius: 10px;
        }

        h2 {
            color: #1d3557;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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

        tr:nth-child(even) {
            background: #f8fafc;
        }
    </style>
</head>

<body>

<header>
    <h1>StudentHub</h1>
    <p>Admin Audit Log</p>
</header>

<nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="student.php">Manage Students</a>
    <a href="events.php">Manage Events</a>
    <a href="audit_logs.php">Audit Logs</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <h2>Administrative Activities</h2>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>Log ID</th>
                <th>User ID</th>
                <th>Admin Name</th>
                <th>Action</th>
                <th>Details</th>
                <th>Date and Time</th>
            </tr>

            <?php if ($result->num_rows > 0) { ?>

                <?php while ($log = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($log["id"]); ?></td>
                        <td><?php echo htmlspecialchars($log["user_id"] ?? "N/A"); ?></td>
                        <td><?php echo htmlspecialchars($log["fullname"] ?? "Unknown User"); ?></td>
                        <td><?php echo htmlspecialchars($log["action"]); ?></td>
                        <td><?php echo htmlspecialchars($log["details"] ?? ""); ?></td>
                        <td><?php echo htmlspecialchars($log["created_at"]); ?></td>
                    </tr>
                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">No audit activities recorded yet.</td>
                </tr>

            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
