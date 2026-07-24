<?php
// Import database connection
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to validate user role
function validateUserRole($role) {
    // For this example, assume we have a session variable 'user_role'
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role
    validateUserRole('user');

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM منظمات_مالية');
    $stmt->execute();

    // Fetch results
    $results = $stmt->fetchAll();

    // Set HTTP response headers
    header('Content-Type: application/json');
    http_response_code(200);

    // Output results
    echo json_encode($results);
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role
    validateUserRole('admin');

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($data['name']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO منظمات_مالية (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':description', $data['description']);

    // Execute query
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['message' => 'Created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create']);
    }
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role
    validateUserRole('admin');

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($data['id']) || !isset($data['name']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE منظمات_مالية SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':description', $data['description']);

    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update']);
    }
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role
    validateUserRole('admin');

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM منظمات_مالية WHERE id = :id');
    $stmt->bindParam(':id', $data['id']);

    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete']);
    }
}