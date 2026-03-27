<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../db.php';
require_once 'jwt_helper.php';

$token = get_bearer_token();

if (!$token) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Access denied. Token is missing."]);
    exit;
}

$decoded = verify_jwt($token);

if ($decoded) {
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Access granted.",
        "user" => [
            "id" => $decoded['data']['id'],
            "username" => $decoded['data']['username'],
            "isAdmin" => $decoded['data']['isAdmin']
        ]
    ]);
} else {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Access denied. Token is invalid or expired."]);
}
