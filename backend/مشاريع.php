<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['role'];
$userID = $_SESSION['id'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Get project ID from URL parameter
    $projectID = $_GET['id'] ?? null;

    // Check if project ID is provided
    if (!$projectID) {
        http_response_code(400);
        echo json_encode(['error' => 'Project ID is required']);
        exit;
    }

    // Prepare SQL query to select project by ID
    $stmt = $pdo->prepare('SELECT * FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $projectID);
    $stmt->execute();

    // Fetch project data
    $project = $stmt->fetch();

    // Check if project exists
    if (!$project) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found']);
        exit;
    }

    // Return project data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($project);
}

// Handle POST request
elseif ($method === 'POST') {
    // Read input data from JSON body
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);

    // Prepare SQL query to insert new project
    $stmt = $pdo->prepare('INSERT INTO مشاريع (name, description, created_by) VALUES (:name, :description, :created_by)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();

    // Get newly inserted project ID
    $projectID = $pdo->lastInsertId();

    // Return project ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $projectID]);
}

// Handle PUT request
elseif ($method === 'PUT') {
    // Get project ID from URL parameter
    $projectID = $_GET['id'] ?? null;

    // Check if project ID is provided
    if (!$projectID) {
        http_response_code(400);
        echo json_encode(['error' => 'Project ID is required']);
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read input data from JSON body
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);

    // Prepare SQL query to update project
    $stmt = $pdo->prepare('UPDATE مشاريع SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $projectID);
    $stmt->execute();

    // Check if project was updated
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found']);
        exit;
    }

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project updated successfully']);
}

// Handle DELETE request
elseif ($method === 'DELETE') {
    // Get project ID from URL parameter
    $projectID = $_GET['id'] ?? null;

    // Check if project ID is provided
    if (!$projectID) {
        http_response_code(400);
        echo json_encode(['error' => 'Project ID is required']);
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query to delete project
    $stmt = $pdo->prepare('DELETE FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $projectID);
    $stmt->execute();

    // Check if project was deleted
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found']);
        exit;
    }

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project deleted successfully']);
}