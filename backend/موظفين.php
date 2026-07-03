<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        exit;
    }

    // Get all employees
    $stmt = $pdo->prepare('SELECT * FROM موظفين');
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return employees in JSON format
    header('Content-Type: application/json');
    echo json_encode($employees);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input data
    $input_data = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($input_data['name']) || !isset($input_data['email']) || !isset($input_data['phone'])) {
        http_response_code(400);
        exit;
    }

    // Sanitize input data
    $name = filter_var($input_data['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input_data['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input_data['phone'], FILTER_SANITIZE_NUMBER_INT);

    // Insert new employee
    $stmt = $pdo->prepare('INSERT INTO موظفين (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();

    // Return new employee in JSON format
    $new_employee = $pdo->lastInsertId();
    header('Content-Type: application/json');
    echo json_encode(['id' => $new_employee]);
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        exit;
    }

    // Get input data
    $input_data = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($input_data['id']) || !isset($input_data['name']) || !isset($input_data['email']) || !isset($input_data['phone'])) {
        http_response_code(400);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input_data['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input_data['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input_data['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input_data['phone'], FILTER_SANITIZE_NUMBER_INT);

    // Update employee
    $stmt = $pdo->prepare('UPDATE موظفين SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();

    // Return updated employee in JSON format
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Employee updated successfully']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        exit;
    }

    // Get input data
    $input_data = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($input_data['id'])) {
        http_response_code(400);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input_data['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete employee
    $stmt = $pdo->prepare('DELETE FROM موظفين WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return deleted employee in JSON format
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Employee deleted successfully']);
    exit;
}