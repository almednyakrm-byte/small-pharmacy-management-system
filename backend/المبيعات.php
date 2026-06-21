<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Define validation rules
$validation_rules = array(
    'id' => 'integer',
    'name' => 'string',
    'price' => 'numeric',
    'quantity' => 'integer',
    'total' => 'numeric'
);

// Validate input data
foreach ($validation_rules as $field => $rule) {
    if (!isset($input_data[$field])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing required field: ' . $field));
        exit;
    }
    switch ($rule) {
        case 'integer':
            if (!is_int($input_data[$field])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid type for field: ' . $field));
                exit;
            }
            break;
        case 'string':
            if (!is_string($input_data[$field])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid type for field: ' . $field));
                exit;
            }
            break;
        case 'numeric':
            if (!is_numeric($input_data[$field])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid type for field: ' . $field));
                exit;
            }
            break;
    }
}

// Sanitize input data
$input_data = array_map('intval', $input_data);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is admin
    if ($user_role != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all sales
    $stmt = $pdo->prepare('SELECT * FROM المبيعات');
    $stmt->execute();
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($sales);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if user is admin
    if ($user_role != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Insert new sale
    $stmt = $pdo->prepare('INSERT INTO المبيعات (name, price, quantity, total) VALUES (:name, :price, :quantity, :total)');
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':price', $input_data['price']);
    $stmt->bindParam(':quantity', $input_data['quantity']);
    $stmt->bindParam(':total', $input_data['total']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Sale created successfully'));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin
    if ($user_role != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update sale
    $stmt = $pdo->prepare('UPDATE المبيعات SET name = :name, price = :price, quantity = :quantity, total = :total WHERE id = :id');
    $stmt->bindParam(':id', $input_data['id']);
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':price', $input_data['price']);
    $stmt->bindParam(':quantity', $input_data['quantity']);
    $stmt->bindParam(':total', $input_data['total']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Sale updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin
    if ($user_role != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete sale
    $stmt = $pdo->prepare('DELETE FROM المبيعات WHERE id = :id');
    $stmt->bindParam(':id', $input_data['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Sale deleted successfully'));
    exit;
}

http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;