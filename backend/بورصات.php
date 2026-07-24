<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = [
    '/list' => 'list',
    '/create' => 'create',
    '/read/:id' => 'read',
    '/update/:id' => 'update',
    '/delete/:id' => 'delete',
];

// Get route
$route = explode('/', $_SERVER['REQUEST_URI']);
$route = end($route);

// Check route
if (!isset($routes[$route])) {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
    exit;
}

// Handle route
switch ($routes[$route]) {
    case 'list':
        list();
        break;
    case 'create':
        create();
        break;
    case 'read':
        read($route);
        break;
    case 'update':
        update($route);
        break;
    case 'delete':
        delete($route);
        break;
}

// Functions
function list() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM بورصات');
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
}

function create() {
    global $pdo;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    
    // Prepare statement
    $stmt = $pdo->prepare('INSERT INTO بورصات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    
    // Execute statement
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['message' => 'Created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}

function read($id) {
    global $pdo;
    // Validate input
    if (!is_numeric($id)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // Prepare statement
    $stmt = $pdo->prepare('SELECT * FROM بورصات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    
    // Execute statement
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if result exists
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
}

function update($id) {
    global $pdo;
    // Validate input
    if (!is_numeric($id) || !isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    
    // Check user role
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    // Prepare statement
    $stmt = $pdo->prepare('UPDATE بورصات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);
    
    // Execute statement
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}

function delete($id) {
    global $pdo;
    // Validate input
    if (!is_numeric($id)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // Check user role
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    // Prepare statement
    $stmt = $pdo->prepare('DELETE FROM بورصات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    
    // Execute statement
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}