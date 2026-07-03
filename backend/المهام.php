<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Read inputs from JSON body
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request to retrieve all tasks
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role
    if ($userRole !== 'admin' && $userRole !== 'user') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Prepare SQL query to retrieve all tasks
    $stmt = $pdo->prepare('SELECT * FROM المهام');
    $stmt->execute();

    // Fetch and return tasks as JSON
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($tasks);
    exit;
}

// Handle POST request to create a new task
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role
    if ($userRole !== 'admin' && $userRole !== 'user') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['task_name']) || !isset($inputData['task_description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $taskName = filter_var($inputData['task_name'], FILTER_SANITIZE_STRING);
    $taskDescription = filter_var($inputData['task_description'], FILTER_SANITIZE_STRING);

    // Prepare SQL query to insert a new task
    $stmt = $pdo->prepare('INSERT INTO المهام (task_name, task_description, created_by) VALUES (:task_name, :task_description, :created_by)');
    $stmt->bindParam(':task_name', $taskName);
    $stmt->bindParam(':task_description', $taskDescription);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();

    // Return created task as JSON
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Task created successfully']);
    exit;
}

// Handle PUT request to update an existing task
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role
    if ($userRole !== 'admin' && $userRole !== 'user') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['task_id']) || !isset($inputData['task_name']) || !isset($inputData['task_description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $taskId = filter_var($inputData['task_id'], FILTER_SANITIZE_NUMBER_INT);
    $taskName = filter_var($inputData['task_name'], FILTER_SANITIZE_STRING);
    $taskDescription = filter_var($inputData['task_description'], FILTER_SANITIZE_STRING);

    // Prepare SQL query to update an existing task
    $stmt = $pdo->prepare('UPDATE المهام SET task_name = :task_name, task_description = :task_description, updated_by = :updated_by WHERE id = :id');
    $stmt->bindParam(':task_name', $taskName);
    $stmt->bindParam(':task_description', $taskDescription);
    $stmt->bindParam(':updated_by', $userID);
    $stmt->bindParam(':id', $taskId);
    $stmt->execute();

    // Return updated task as JSON
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Task updated successfully']);
    exit;
}

// Handle DELETE request to delete an existing task
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role
    if ($userRole !== 'admin' && $userRole !== 'user') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['task_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $taskId = filter_var($inputData['task_id'], FILTER_SANITIZE_NUMBER_INT);

    // Prepare SQL query to delete an existing task
    $stmt = $pdo->prepare('DELETE FROM المهام WHERE id = :id');
    $stmt->bindParam(':id', $taskId);
    $stmt->execute();

    // Return deleted task as JSON
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Task deleted successfully']);
    exit;
}