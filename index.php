<?php
// ALLOW ACCESS FROM ANY ORIGIN (FIXES THE "NOT WORKING" ISSUE)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


// header("Content-Type: application/json");

// Load database connection and controller
require 'config/database.php';
require 'controllers/ClassmateController.php';

// Create PDO connection
$pdo = getConnection();
$controller = new ClassmateController($pdo);

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = explode('/', $path);

// Remove base folder from path (classmates_api)
$parts = array_filter($parts, function($part) { return $part !== 'classmates_api'; });
$parts = array_values($parts); // re-index array

// Example: /classmates or /classmates/1
if (isset($parts[0]) && $parts[0] === 'classmates') {
    $id = $parts[1] ?? null; // second part of URL if exists
    $data = json_decode(file_get_contents("php://input"), true); // request body
    $controller->handleRequest($method, $id, $data);
} else {
    echo json_encode(["error" => "Invalid endpoint"]);
}

