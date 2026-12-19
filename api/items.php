<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // GET: Fetch all lost & found items
    case 'GET':
        $sql = "SELECT * FROM items ORDER BY created_at DESC";
        $result = $conn->query($sql);
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        echo json_encode($items);
        break;

    // POST: Add a new lost or found report
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (
            empty($data['reporter_name']) || empty($data['item_type']) ||
            empty($data['item_name']) || empty($data['location']) ||
            empty($data['description']) || empty($data['contact_info'])
        ) {
            http_response_code(400);
            echo json_encode(["error" => "All fields are required."]);
            exit();
        }

        $stmt = $conn->prepare(
            "INSERT INTO items (reporter_name, item_type, item_name, location, description, contact_info)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssss",
            $data['reporter_name'],
            $data['item_type'],
            $data['item_name'],
            $data['location'],
            $data['description'],
            $data['contact_info']
        );

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["message" => "Report submitted successfully", "id" => $stmt->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to submit report."]);
        }
        $stmt->close();
        break;

    // PUT: Update item status
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['id']) || empty($data['status'])) {
            http_response_code(400);
            echo json_encode(["error" => "ID and status are required."]);
            exit();
        }

        $allowed = ['Open', 'Claimed', 'Returned'];
        if (!in_array($data['status'], $allowed)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid status value."]);
            exit();
        }

        $stmt = $conn->prepare("UPDATE items SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $data['status'], $data['id']);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Status updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to update status."]);
        }
        $stmt->close();
        break;

    // DELETE: Remove a report
    case 'DELETE':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["error" => "Valid ID is required."]);
            exit();
        }

        $stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Report deleted successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Failed to delete report."]);
        }
        $stmt->close();
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        break;
}

$conn->close();
?>