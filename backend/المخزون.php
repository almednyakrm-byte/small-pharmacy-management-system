<?php
require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'] ?? null;
$authenticated = $_SESSION['authenticated'] ?? false;

// Check if user is authenticated
if (!$authenticated) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM المخزون');
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['name', 'quantity'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
        $input[$field] = trim($input[$field]);
    }

    // Insert data into database
    $stmt = $pdo->prepare('INSERT INTO المخزون (name, quantity) VALUES (:name, :quantity)');
    $stmt->execute($input);
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Data inserted successfully']);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['id', 'name', 'quantity'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
        $input[$field] = trim($input[$field]);
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Update data in database
    $stmt = $pdo->prepare('UPDATE المخزون SET name = :name, quantity = :quantity WHERE id = :id');
    $stmt->execute($input);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Data updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['id'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
        $input[$field] = trim($input[$field]);
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Delete data from database
    $stmt = $pdo->prepare('DELETE FROM المخزون WHERE id = :id');
    $stmt->execute($input);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Data deleted successfully']);
    exit;
}