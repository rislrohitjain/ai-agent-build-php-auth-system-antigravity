<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Stateless JWTs do not require server-side destruction unless implementing a denylist.
// The client should simply delete the token.
http_response_code(200);
echo json_encode([
    "status" => "success",
    "message" => "Logged out successfully. Please remove the token from client-side storage."
]);
