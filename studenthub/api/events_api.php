
<?php
header("Content-Type: application/json; charset=UTF-8");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin authentication
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Please log in."]);
    exit;
}

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Admin access required."]);
    exit;
}

require_once "../mysqli_connection.php";

$method = $_SERVER["REQUEST_METHOD"];

// Read JSON request data
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    $data = [];
}

try {

    // GET: Fetch all events
    if ($method === "GET") {

        $sql = "SELECT event_id, event_name, event_date, description
                FROM events
                ORDER BY event_id DESC";

        $result = $conn->query($sql);
        $events = [];

        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }

        echo json_encode([
            "success" => true,
            "events" => $events
        ]);

    }

    // POST: Add a new event
    elseif ($method === "POST") {

        $event_name = trim($data["event_name"] ?? "");
        $event_date = trim($data["event_date"] ?? "");
        $description = trim($data["description"] ?? "");

        if ($event_name === "" || $event_date === "" || $description === "") {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "All fields are required."]);
            exit;
        }

        $sql = "INSERT INTO events (event_name, event_date, description)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $event_name, $event_date, $description);
        $stmt->execute();

        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "Event added successfully.",
            "event_id" => $conn->insert_id
        ]);

        $stmt->close();

    }

    // PUT: Update an existing event
    elseif ($method === "PUT") {

        $event_id = filter_var($data["event_id"] ?? null, FILTER_VALIDATE_INT);
        $event_name = trim($data["event_name"] ?? "");
        $event_date = trim($data["event_date"] ?? "");
        $description = trim($data["description"] ?? "");

        if (!$event_id || $event_name === "" || $event_date === "" || $description === "") {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Valid event ID and all fields are required."]);
            exit;
        }

        $sql = "UPDATE events
                SET event_name = ?, event_date = ?, description = ?
                WHERE event_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $event_name, $event_date, $description, $event_id);
        $stmt->execute();

        if ($stmt->affected_rows >= 0) {
            echo json_encode([
                "success" => true,
                "message" => "Event updated successfully."
            ]);
        }

        $stmt->close();

    }

    // DELETE: Delete an event
    elseif ($method === "DELETE") {

        $event_id = filter_var($data["event_id"] ?? null, FILTER_VALIDATE_INT);

        if (!$event_id) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Valid event ID is required."]);
            exit;
        }

        $stmt = $conn->prepare("SELECT poster_path FROM events WHERE event_id = ?");
        $stmt->bind_param("i", $event_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $event = $result->fetch_assoc();
        $stmt->close();

        if (!$event) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Event not found."]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $stmt->close();

        // Delete the poster file if it belongs to our poster folder
        if (!empty($event["poster_path"])) {

            $poster_file = realpath(__DIR__ . "/../" . $event["poster_path"]);
            $poster_directory = realpath(__DIR__ . "/../uploads/event_posters");

            if (
                $poster_file &&
                $poster_directory &&
                strpos($poster_file, $poster_directory . DIRECTORY_SEPARATOR) === 0 &&
                is_file($poster_file)
            ) {
                unlink($poster_file);
            }
        }

        echo json_encode([
            "success" => true,
            "message" => "Event deleted successfully."
        ]);

    }

    else {
        http_response_code(405);
        echo json_encode(["success" => false, "message" => "Method not allowed."]);
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Server error. Please try again."
    ]);
}

?>
