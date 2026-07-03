**create_موظفين.php**

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';
require_once '../functions/functions.php';

$mod_slug = 'موظفين';
$list_page = 'list_' . $mod_slug . '.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $job_title = trim($_POST['job_title']);
    $department = trim($_POST['department']);

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email';
    }

    if (empty($phone)) {
        $errors[] = 'Phone is required';
    }

    if (empty($job_title)) {
        $errors[] = 'Job title is required';
    }

    if (empty($department)) {
        $errors[] = 'Department is required';
    }

    if (empty($errors)) {
        $query = "INSERT INTO $mod_slug (name, email, phone, job_title, department) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$name, $email, $phone, $job_title, $department]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = 'Record added successfully';
            header('Location: ' . $list_page);
            exit;
        } else {
            $_SESSION['error'] = 'Failed to add record';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Record</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .slate-900 { color: #1a1d23; }
        .indigo-500 { color: #6b6bcf; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Create New Record</h1>
        <form id="create-form" class="bg-white p-4 rounded shadow-md" method="POST">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
                <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="John Doe">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="john.doe@example.com">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Phone:</label>
                <input type="tel" id="phone" name="phone" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="+1234567890">
            </div>
            <div class="mb-4">
                <label for="job_title" class="block text-gray-700 text-sm font-bold mb-2">Job Title:</label>
                <input type="text" id="job_title" name="job_title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Software Engineer">
            </div>
            <div class="mb-4">
                <label for="department" class="block text-gray-700 text-sm font-bold mb-2">Department:</label>
                <input type="text" id="department" name="department" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="IT Department">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Record</button>
        </form>
    </div>

    <script>
        document.getElementById('create-form').addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);
            fetch('../backend/موظفين.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '<?php echo $list_page; ?>';
                } else {
                    alert(data.error);
                }
            })
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>

This code creates a premium Tailwind UI form with all necessary fields based on common attributes for the 'موظفين' module. It includes session validation and uses AJAX to POST the form data to '../backend/موظفين.php'. On success, it redirects back to the list page.