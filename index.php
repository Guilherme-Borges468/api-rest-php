<?php
// Simple REST API example in pure PHP
// Endpoints:
//  GET  /?resource=users           -> list users
//  GET  /?resource=users&id=1      -> get user by id
//  POST /?resource=users           -> create user (JSON body)

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? null;
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// fake database using JSON file
require_once __DIR__ . '/db.php';

if ($resource !== 'users') {
    http_response_code(404);
    echo json_encode(['error' => 'Resource not found']);
    exit;
}

switch ($method) {
    case 'GET':
        if ($id) {
            $user = db_find_user($id);
            if ($user) {
                echo json_encode($user, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
            }
        } else {
            $users = db_get_users();
            echo json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['name']) || !isset($input['email'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid payload. Expected JSON with name and email.']);
            break;
        }

        $user = db_add_user($input['name'], $input['email']);
        http_response_code(201);
        echo json_encode($user, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
