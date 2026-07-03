<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get user role
$userRole = $_SESSION['user_role'];

// Check if user is admin
$isAdmin = ($userRole == 'admin');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method == 'GET') {
    // Validate project ID (if provided)
    $projectId = isset($_GET['id']) ? $_GET['id'] : null;
    if ($projectId && !is_numeric($projectId)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid project ID'));
        exit;
    }

    // Select all projects (if no ID provided) or a single project (if ID provided)
    $sql = 'SELECT * FROM projects';
    if ($projectId) {
        $sql .= ' WHERE id = :id';
    }
    $stmt = $pdo->prepare($sql);
    if ($projectId) {
        $stmt->bindParam(':id', $projectId);
    }
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return projects as JSON
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($projects);
    exit;
}

// Handle POST request
if ($method == 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid JSON input'));
        exit;
    }

    // Validate input data
    $requiredFields = array('name', 'description', 'start_date', 'end_date');
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
    }

    // Sanitize input data
    $input['name'] = trim($input['name']);
    $input['description'] = trim($input['description']);

    // Insert new project
    $sql = 'INSERT INTO projects (name, description, start_date, end_date) VALUES (:name, :description, :start_date, :end_date)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($input);

    // Return new project as JSON
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode($input);
    exit;
}

// Handle PUT request
if ($method == 'PUT') {
    // Validate project ID
    $projectId = isset($_GET['id']) ? $_GET['id'] : null;
    if (!$projectId || !is_numeric($projectId)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid project ID'));
        exit;
    }

    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid JSON input'));
        exit;
    }

    // Validate input data
    $requiredFields = array('name', 'description', 'start_date', 'end_date');
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $field));
            exit;
        }
    }

    // Sanitize input data
    $input['name'] = trim($input['name']);
    $input['description'] = trim($input['description']);

    // Check if user is admin
    if (!$isAdmin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Update existing project
    $sql = 'UPDATE projects SET name = :name, description = :description, start_date = :start_date, end_date = :end_date WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge($input, array('id' => $projectId)));

    // Return updated project as JSON
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($input);
    exit;
}

// Handle DELETE request
if ($method == 'DELETE') {
    // Validate project ID
    $projectId = isset($_GET['id']) ? $_GET['id'] : null;
    if (!$projectId || !is_numeric($projectId)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid project ID'));
        exit;
    }

    // Check if user is admin
    if (!$isAdmin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Delete project
    $sql = 'DELETE FROM projects WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $projectId);
    $stmt->execute();

    // Return success message
    http_response_code(204);
    echo json_encode(array('message' => 'Project deleted successfully'));
    exit;
}