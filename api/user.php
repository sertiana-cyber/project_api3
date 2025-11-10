<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once("../config/database.php");

// Mendapatkan method request
$method = $_SERVER['REQUEST_METHOD'];

// Fungsi untuk mengambil input JSON
function getInputData() {
    return json_decode(file_get_contents("php://input"), true);
}

switch ($method) {
    case 'GET':
        // GET /api/user.php atau GET /api/user.php?id=1
        if (isset($_GET['id'])) {
            $stmt = $conn->prepare("SELECT * FROM user WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($user ?: ["message" => "User not found"]);
        } else {
            $stmt = $conn->query("SELECT * FROM user");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($users);
        }
        break;

    case 'POST':
        // POST /api/user.php
        $data = getInputData();
        if (!empty($data['username']) && !empty($data['email']) && !empty($data['password'])) {
            $stmt = $conn->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$data['username'], $data['email'], password_hash($data['password'], PASSWORD_DEFAULT)]);
            echo json_encode(["message" => "User created successfully"]);
        } else {
            echo json_encode(["message" => "Incomplete data"]);
        }
        break;

    case 'PUT':
        // PUT /api/user.php?id=1
        if (!isset($_GET['id'])) {
            echo json_encode(["message" => "User ID is required"]);
            break;
        }
        $data = getInputData();
        $stmt = $conn->prepare("UPDATE user SET username = ?, email = ?, password = ? WHERE id = ?");
        $stmt->execute([
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $_GET['id']
        ]);
        echo json_encode(["message" => "User updated successfully"]);
        break;

    case 'DELETE':
        // DELETE /api/user.php?id=1
        if (!isset($_GET['id'])) {
            echo json_encode(["message" => "User ID is required"]);
            break;
        }
        $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(["message" => "User deleted successfully"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
        break;
}
?>
