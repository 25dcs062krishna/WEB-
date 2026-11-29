
<?php
require_once "admin_authentication.php";
require_once "mysqli_connection.php";

if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid event ID.");
}

$event_id = (int) $_GET["id"];

// Get the event and its poster path
$stmt = $conn->prepare("SELECT poster_path FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();

$result = $stmt->get_result();
$event = $result->fetch_assoc();
$stmt->close();

if (!$event) {
    die("Event not found.");
}

// Delete the event from the database
$stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {

    $stmt->close();

    // Delete the poster file safely
    if (!empty($event["poster_path"])) {

        $poster_file = realpath(__DIR__ . "/" . $event["poster_path"]);
        $poster_directory = realpath(__DIR__ . "/uploads/event_posters");

        if (
            $poster_file &&
            $poster_directory &&
            strpos($poster_file, $poster_directory . DIRECTORY_SEPARATOR) === 0 &&
            is_file($poster_file)
        ) {
            unlink($poster_file);
        }
    }

    header("Location: events.php");
    exit;

} else {
    $stmt->close();
    die("Unable to delete event.");
}
?>
