<?php
require_once 'db.php';

// Get user role and logged-in status from session
$userRole = $_SESSION['userRole'];
$loggedIn = $_SESSION['loggedIn'];

// Check if user is logged-in and has admin role for edit/deletion
if (!$loggedIn || ($userRole != 'admin' && $_SERVER['REQUEST_METHOD'] == 'PUT' || $_SERVER['REQUEST_METHOD'] == 'DELETE')) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Read inputs from JSON body or POST data
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate and sanitize input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['description'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(array('error' => 'Invalid request data'));
    exit;
}

// Prepare database connection
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Select all assets
    $stmt = $db->prepare('SELECT * FROM assets');
    $stmt->execute();
    $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('HTTP/1.1 200 OK');
    header('Content-Type: application/json');
    echo json_encode($assets);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate and sanitize input data
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }
    
    // Insert new asset
    $stmt = $db->prepare('INSERT INTO assets (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    $stmt->execute();
    $assetId = $db->lastInsertId();
    
    // Return created asset
    $stmt = $db->prepare('SELECT * FROM assets WHERE id = :id');
    $stmt->bindParam(':id', $assetId);
    $stmt->execute();
    $asset = $stmt->fetch(PDO::FETCH_ASSOC);
    header('HTTP/1.1 201 Created');
    header('Content-Type: application/json');
    echo json_encode($asset);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Validate and sanitize input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['description'])) {
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }
    
    // Update existing asset
    $stmt = $db->prepare('UPDATE assets SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    $stmt->execute();
    
    // Return updated asset
    $stmt = $db->prepare('SELECT * FROM assets WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();
    $asset = $stmt->fetch(PDO::FETCH_ASSOC);
    header('HTTP/1.1 200 OK');
    header('Content-Type: application/json');
    echo json_encode($asset);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Validate and sanitize input data
    if (!isset($inputData['id'])) {
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }
    
    // Delete asset
    $stmt = $db->prepare('DELETE FROM assets WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();
    
    // Return success message
    header('HTTP/1.1 204 No Content');
    exit;
}