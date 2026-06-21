<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, send a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array('status' => 'logged_in', 'user_id' => $user_id, 'username' => $username);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is trying to register
    if ($action == 'register') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            // Sanitize and validate user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username and email are already taken
            $query = "SELECT * FROM users WHERE username = :username OR email = :email";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $result = $stmt->fetch();

            // If the username or email is already taken, send an error response
            if ($result) {
                $response = array('status' => 'error', 'message' => 'Username or email already taken');
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            }

            // Hash the password using password_hash()
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->execute();

            // Send a success response
            $response = array('status' => 'success', 'message' => 'User registered successfully');
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        } else {
            // If any required field is missing, send an error response
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is trying to login
    elseif ($action == 'login') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['password'])) {
            // Sanitize and validate user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username exists in the database
            $query = "SELECT * FROM users WHERE username = :username";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $result = $stmt->fetch();

            // If the username does not exist, send an error response
            if (!$result) {
                $response = array('status' => 'error', 'message' => 'Invalid username or password');
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            }

            // Verify the password using password_verify()
            if (password_verify($password, $result['password'])) {
                // If the password is correct, log the user in and send a success response
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['username'] = $username;
                $response = array('status' => 'success', 'message' => 'User logged in successfully');
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            } else {
                // If the password is incorrect, send an error response
                $response = array('status' => 'error', 'message' => 'Invalid username or password');
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            }
        } else {
            // If any required field is missing, send an error response
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is trying to logout
    elseif ($action == 'logout') {
        // Destroy the session and send a success response
        session_destroy();
        $response = array('status' => 'success', 'message' => 'User logged out successfully');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// If the user is not logged in, send a JSON response indicating that they are not logged in
$response = array('status' => 'not_logged_in');
header('Content-Type: application/json');
echo json_encode($response);
exit;


This code includes the following security features:

*   **Input validation and sanitization**: The code uses `filter_var()` to sanitize and validate user input, preventing SQL injection and cross-site scripting (XSS) attacks.
*   **Prepared statements**: The code uses prepared statements to prevent SQL injection attacks.
*   **Password hashing**: The code uses `password_hash()` to hash passwords securely.
*   **Password verification**: The code uses `password_verify()` to verify passwords securely.
*   **Session handling**: The code uses `session_start()` and `session_destroy()` to manage user sessions securely.
*   **JSON responses**: The code sends JSON responses to indicate the status of user authentication, making it easier to handle authentication-related errors and successes.