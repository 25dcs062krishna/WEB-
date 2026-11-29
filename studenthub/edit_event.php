
<?php
require_once "admin_authentication.php";
require_once "mysqli_connection.php";

if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid event ID.");
}

$event_id = (int) $_GET["id"];
$message = "";

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
$stmt->close();

if (!$event) {
    die("Event not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $event_name = trim($_POST["event_name"] ?? "");
    $event_date = $_POST["event_date"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $poster_path = $event["poster_path"];

    if ($event_name === "" || $event_date === "" || $description === "") {
        $message = "Please fill in all event details.";
    } else {

        $new_poster_uploaded = false;

        if (isset($_FILES["poster"]) && $_FILES["poster"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["poster"]["error"] !== UPLOAD_ERR_OK) {
                $message = "Poster upload failed.";
            } elseif ($_FILES["poster"]["size"] > 2 * 1024 * 1024) {
                $message = "Poster size must not exceed 2 MB.";
            } else {

                $allowed_types = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                $file_info = new finfo(FILEINFO_MIME_TYPE);
                $mime_type = $file_info->file($_FILES["poster"]["tmp_name"]);
                $image_info = getimagesize($_FILES["poster"]["tmp_name"]);

                if (!isset($allowed_types[$mime_type]) || $image_info === false) {
                    $message = "Only valid JPG, PNG, and WEBP images are allowed.";
                } else {

                    $upload_directory = __DIR__ . "/uploads/event_posters/";

                    if (!is_dir($upload_directory)) {
                        $message = "Poster upload folder not found.";
                    } else {

                        $filename = bin2hex(random_bytes(16)) . "." . $allowed_types[$mime_type];

                        if (move_uploaded_file(
                            $_FILES["poster"]["tmp_name"],
                            $upload_directory . $filename
                        )) {
                            $poster_path = "uploads/event_posters/" . $filename;
                            $new_poster_uploaded = true;
                        } else {
                            $message = "Unable to save the new poster.";
                        }
                    }
                }
            }
        }

        if ($message === "") {

            $sql = "UPDATE events
                    SET event_name = ?, event_date = ?, description = ?, poster_path = ?
                    WHERE event_id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "ssssi",
                $event_name,
                $event_date,
                $description,
                $poster_path,
                $event_id
            );

            if ($stmt->execute()) {
                $stmt->close();

                if ($new_poster_uploaded && !empty($event["poster_path"])) {
                    $old_poster = realpath(__DIR__ . "/" . $event["poster_path"]);
                    $poster_directory = realpath(__DIR__ . "/uploads/event_posters");

                    if (
                        $old_poster &&
                        $poster_directory &&
                        strpos($old_poster, $poster_directory . DIRECTORY_SEPARATOR) === 0 &&
                        is_file($old_poster)
                    ) {
                        unlink($old_poster);
                    }
                }

                header("Location: events.php");
                exit;
            } else {

                if ($new_poster_uploaded && file_exists(__DIR__ . "/" . $poster_path)) {
                    unlink(__DIR__ . "/" . $poster_path);
                }

                $message = "Error updating event: " . $stmt->error;
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }
        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 {
            color: #1d3557;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }
        button {
            background: #1d3557;
            color: white;
            border: none;
            padding: 12px 18px;
            margin-top: 20px;
            cursor: pointer;
            border-radius: 5px;
        }
        img {
            width: 120px;
            margin-top: 10px;
        }
        .message {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Event</h2>

    <?php if ($message !== ""): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Event Name</label>
        <input type="text" name="event_name"
               value="<?php echo htmlspecialchars($event["event_name"]); ?>" required>

        <label>Event Date</label>
        <input type="date" name="event_date"
               value="<?php echo htmlspecialchars($event["event_date"]); ?>" required>

        <label>Description</label>
        <textarea name="description" rows="4" required><?php
            echo htmlspecialchars($event["description"]);
        ?></textarea>

        <label>Current Poster</label>

        <?php if (!empty($event["poster_path"])): ?>
            <img src="<?php echo htmlspecialchars($event["poster_path"]); ?>" alt="Current Poster">
        <?php else: ?>
            <p>No poster uploaded.</p>
        <?php endif; ?>

        <label>Upload New Poster (Optional - JPG, PNG, WEBP, Maximum 2 MB)</label>
        <input type="file" name="poster"
               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        <button type="submit">Update Event</button>

    </form>

    <p><a href="events.php">Back to Events</a></p>
</div>

</body>
</html>
