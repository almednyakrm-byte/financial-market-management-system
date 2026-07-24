<?php

// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with the user's details
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    echo json_encode($user);
    exit;
}

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to check the user's credentials
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Check if the user exists and the password is correct
        if ($user && password_verify($password, $user['password'])) {
            // If the credentials are correct, log the user in and return a JSON response
            $_SESSION['user_id'] = $user['id'];
            echo json_encode(array('message' => 'Login successful'));
        } else {
            // If the credentials are incorrect, return an error message
            echo json_encode(array('message' => 'Invalid username or password'));
        }
    } else {
        // If the username or password is missing, return an error message
        echo json_encode(array('message' => 'Missing username or password'));
    }
}

// Handle the registration request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are unique
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // If the username or email is already taken, return an error message
        if ($user) {
            echo json_encode(array('message' => 'Username or email already taken'));
        } else {
            // Hash the password and prepare the SQL query to create a new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            $stmt->execute();

            // If the user is created successfully, return a JSON response
            echo json_encode(array('message' => 'Registration successful'));
        }
    } else {
        // If the username, email, or password is missing, return an error message
        echo json_encode(array('message' => 'Missing username, email, or password'));
    }
}

// Handle the logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(array('message' => 'Logout successful'));
}

// Handle the session status request
if (isset($_GET['action']) && $_GET['action'] == 'status') {
    // Return a JSON response with the current session status
    echo json_encode(array('logged_in' => isset($_SESSION['user_id'])));
}


This PHP script handles user authentication and registration using prepared statements to prevent SQL injection attacks. It also uses password hashing to store passwords securely. The script returns JSON responses for AJAX calls to handle login, registration, logout, and session status requests.