<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../db.php';
require_once 'jwt_helper.php';

$data = json_decode(file_get_contents("php://input"));

$username = $data->username ?? '';
$password = $data->password ?? '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Incomplete data. Require username and password."]);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $payload = [
            "iss" => "ai-agent-auth-system",
            "iat" => time(),
            "exp" => time() + (60 * 60), // Valid for 1 hour
            "data" => [
                "id" => $user['id'],
                "username" => $username,
                "isAdmin" => ($user['id'] == 1)
            ]
        ];
        
        $jwt = generate_jwt($payload);
        
        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "message" => "Login successful",
            "token" => $jwt
        ]);
        exit;
    } else {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Invalid credentials."]);
        error_log("API Failed login attempt for username: $username");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Internal server error."]);
    error_log("API Login Exception: " . $e->getMessage());
}
