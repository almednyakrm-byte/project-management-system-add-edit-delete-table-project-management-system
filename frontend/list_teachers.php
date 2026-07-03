**list_teachers.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2d3748;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
        }
        .table th {
            background-color: #2d3748;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar button[type="submit"] {
            background-color: #2d3748;
            color: #fff;
            border: none;
            padding: 1rem 2rem;
            border-radius: 0.5rem;
            cursor: pointer;
        }
        .search-bar button[type="submit"]:hover {
            background-color: #3b4453;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">Back to Index</a>
        <span class="text-lg font-bold text-slate-900">Welcome, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php" class="text-lg font-bold text-indigo-500">Logout</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-slate-900 mb-4">Teachers</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_teachers.php'">Add New Item</button>
        <div class="flex justify-center mb-4">
            <input type="search" class="search-bar" placeholder="Search..." id="search-input">
            <button type="submit" class="search-bar" onclick="searchTeachers()">Search</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="teachers-list">
                <!-- List of teachers will be fetched here -->
            </tbody>
        </table>
    </div>

    <script>
        // Fetch list of teachers
        async function fetchTeachers() {
            try {
                const response = await fetch('../backend/teachers.php');
                const data = await response.json();
                const teachersList = document.getElementById('teachers-list');
                teachersList.innerHTML = '';
                data.forEach((teacher) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${teacher.id}</td>
                        <td>${teacher.name}</td>
                        <td>${teacher.email}</td>
                        <td>
                            <a href="edit_teachers.php?id=${teacher.id}" class="text-indigo-500 hover:text-indigo-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteTeacher(${teacher.id})">Delete</button>
                        </td>
                    `;
                    teachersList.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        // Search teachers
        function searchTeachers() {
            const searchInput = document.getElementById('search-input').value;
            fetchTeachers(searchInput);
        }

        // Delete teacher
        async function deleteTeacher(id) {
            try {
                const response = await fetch('../backend/teachers.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id })
                });
                if (response.ok) {
                    fetchTeachers();
                } else {
                    console.error('Error deleting teacher');
                }
            } catch (error) {
                console.error(error);
            }
        }

        // Fetch list of teachers on page load
        fetchTeachers();
    </script>
</body>
</html>

**teachers.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get list of teachers
$query = "SELECT * FROM teachers";
$result = $conn->query($query);

// Fetch data
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Output data
echo json_encode($data);

// Close connection
$conn->close();
?>

**teachers.php (backend) for delete request**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get id from request
$id = $_POST['id'];

// Delete teacher
$query = "DELETE FROM teachers WHERE id = '$id'";
$conn->query($query);

// Close connection
$conn->close();
?>