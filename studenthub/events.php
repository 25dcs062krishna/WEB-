
<?php
require_once "mysqli_connection.php";

$sql = "SELECT * FROM events ORDER BY event_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 {
            color: #1d3557;
        }
        a {
            color: #1d3557;
            text-decoration: none;
        }
        .add-btn {
            display: inline-block;
            background: #1d3557;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #1d3557;
            color: white;
        }
        img {
            width: 90px;
            height: 65px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Event Management</h2>

    <a href="add_event.php" class="add-btn">Add New Event</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Event Name</th>
            <th>Date</th>
            <th>Description</th>
            <th>Poster</th>
            <th>Actions</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($event = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $event["event_id"]; ?></td>
                    <td><?php echo htmlspecialchars($event["event_name"]); ?></td>
                    <td><?php echo htmlspecialchars($event["event_date"]); ?></td>
                    <td><?php echo htmlspecialchars($event["description"]); ?></td>
                    <td>
                        <?php if (!empty($event["poster_path"])): ?>
                            <img src="<?php echo htmlspecialchars($event["poster_path"]); ?>" alt="Event Poster">
                        <?php else: ?>
                            No Poster
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit_event.php?id=<?php echo $event["event_id"]; ?>">Edit</a>
                        |
                        <a href="delete_event.php?id=<?php echo $event["event_id"]; ?>"
                           onclick="return confirm('Are you sure you want to delete this event?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No events found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
