<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with the user's details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is trying to register
    if ($action == 'register') {
        // Check if the input fields are set
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            // Sanitize the input fields
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the input fields are not empty
            if (!empty($username) && !empty($email) && !empty($password)) {
                // Check if the email address is valid
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    // Prepare the SQL query to insert the new user into the database
                    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $username, $email, password_hash($password, PASSWORD_DEFAULT));
                    $stmt->execute();

                    // Check if the user was inserted successfully
                    if ($stmt->affected_rows == 1) {
                        // Return a JSON response with a success message
                        $response = array(
                            'status' => 'registered',
                            'message' => 'User registered successfully'
                        );
                        header('Content-Type: application/json');
                        echo json_encode($response);
                    } else {
                        // Return a JSON response with an error message
                        $response = array(
                            'status' => 'error',
                            'message' => 'Error registering user'
                        );
                        header('Content-Type: application/json');
                        echo json_encode($response);
                    }
                } else {
                    // Return a JSON response with an error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid email address'
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                }
            } else {
                // Return a JSON response with an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Please fill in all fields'
                );
                header('Content-Type: application/json');
                echo json_encode($response);
            }
        } else {
            // Return a JSON response with an error message
            $response = array(
                'status' => 'error',
                'message' => 'Please fill in all fields'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }

    // Check if the user is trying to login
    elseif ($action == 'login') {
        // Check if the input fields are set
        if (isset($_POST['username']) && isset($_POST['password'])) {
            // Sanitize the input fields
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the input fields are not empty
            if (!empty($username) && !empty($password)) {
                // Prepare the SQL query to select the user from the database
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                // Check if the user exists in the database
                if ($result->num_rows == 1) {
                    // Fetch the user's details from the database
                    $user = $result->fetch_assoc();

                    // Check if the password is correct
                    if (password_verify($password, $user['password'])) {
                        // Start a new session for the user
                        session_start();
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];

                        // Return a JSON response with a success message
                        $response = array(
                            'status' => 'logged_in',
                            'message' => 'User logged in successfully'
                        );
                        header('Content-Type: application/json');
                        echo json_encode($response);
                    } else {
                        // Return a JSON response with an error message
                        $response = array(
                            'status' => 'error',
                            'message' => 'Invalid password'
                        );
                        header('Content-Type: application/json');
                        echo json_encode($response);
                    }
                } else {
                    // Return a JSON response with an error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid username or password'
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                }
            } else {
                // Return a JSON response with an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Please fill in all fields'
                );
                header('Content-Type: application/json');
                echo json_encode($response);
            }
        } else {
            // Return a JSON response with an error message
            $response = array(
                'status' => 'error',
                'message' => 'Please fill in all fields'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }

    // Check if the user is trying to logout
    elseif ($action == 'logout') {
        // End the session for the user
        session_destroy();

        // Return a JSON response with a success message
        $response = array(
            'status' => 'logged_out',
            'message' => 'User logged out successfully'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
    }
}
?>