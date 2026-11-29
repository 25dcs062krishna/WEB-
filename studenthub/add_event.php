
<?php
require_once "admin_authentication.php";
require_once "mysqli_connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $event_name = trim($_POST["event_name"] ?? "");
    $event_date = $_POST["event_date"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $poster_path = null;

    if ($event_name === "" || $event_date === "" || $description === "") {
        $message = "Please fill in all event details.";
    } else {

        if (isset($_FILES["poster"]) && $_FILES["poster"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["poster"]["error"] !== UPLOAD_ERR_OK) {
                $message = "Poster upload failed. Please try again.";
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

                if (
                    !isset($allowed_types[$mime_type]) ||
                    $image_info === false
                ) {
                    $message = "Only valid JPG, PNG, and WEBP images are allowed.";
                } else {

                    $extension = $allowed_types[$mime_type];
                    $filename = bin2hex(random_bytes(16)) . "." . $extension;

                    $upload_directory = __DIR__ . "/uploads/event_posters/";

                    if (!is_dir($upload_directory)) {
                        $message = "Poster upload folder not found.";
                    } elseif (!move_uploaded_file(
                        $_FILES["poster"]["tmp_name"],
                        $upload_directory . $filename
                    )) {
                        $message = "Unable to save the poster.";
                    } else {
                        $poster_path = "uploads/event_posters/" . $filename;
                    }
                }
            }
        }

        if ($message === "") {

            $sql = "INSERT INTO events (event_name, event_date, description, poster_path)
                    VALUES (?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $event_name, $event_date, $description, $poster_path);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: events.php");
                exit;
            } else {
                if ($poster_path !== null && file_exists(__DIR__ . "/" . $poster_path)) {
                    unlink(__DIR__ . "/" . $poster_path);
                }

                $message = "Error adding event: " . $stmt->error;
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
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
        .message {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Event</h2>

    <?php if ($message !== ""): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Event Name</label>
        <input type="text" name="event_name" required>

        <label>Event Date</label>
        <input type="date" name="event_date" required>

        <label>Description</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Event Poster (JPG, PNG, WEBP - Maximum 2 MB)</label>
        <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        <button type="submit">Add Event</button>

    </form>

    <p><a href="events.php">Back to Events</a></p>
</div>

</body>
</html>
