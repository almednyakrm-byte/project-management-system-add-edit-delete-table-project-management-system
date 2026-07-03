**list_students.php**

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
    <title>Students List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1d23;
        }
        .text-indigo-500 {
            color: #6b7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12">
        <header class="bg-indigo-500 p-4 rounded-t-lg">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-white hover:text-gray-200">Back to Index</a>
                <div class="flex items-center">
                    <span class="text-white mr-2"><?= $_SESSION['username'] ?></span>
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='logout.php'">Logout</button>
                </div>
            </nav>
        </header>
        <main class="bg-white p-4 rounded-b-lg">
            <h2 class="text-2xl text-indigo-500 mb-4">Students List</h2>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_students.php'">Add New Item</button>
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Search...">
            </div>
            <table class="w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-list">
                    <!-- Table rows will be populated dynamically -->
                </tbody>
            </table>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const studentList = document.getElementById('student-list');

        searchInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = studentList.getElementsByTagName('tr');

            for (let i = 0; i < tableRows.length; i++) {
                const row = tableRows[i];
                const nameCell = row.cells[0];
                const emailCell = row.cells[1];

                if (nameCell && emailCell) {
                    if (nameCell.textContent.toLowerCase().includes(searchValue) || emailCell.textContent.toLowerCase().includes(searchValue)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            }
        });

        fetch('../backend/students.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(student => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>
                            <a href="edit_students.php?id=${student.id}" class="text-indigo-500 hover:text-indigo-600">Edit</a>
                            <button class="text-red-500 hover:text-red-600" onclick="deleteStudent(${student.id})">Delete</button>
                        </td>
                    `;
                    studentList.appendChild(row);
                });
            })
            .catch(error => console.error('Error:', error));

        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student?')) {
                fetch('../backend/students.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Student deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting student!');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>

**students.php (backend)**

<?php
// Assuming a database connection is established

// Retrieve all students from the database
$students = array();
$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $students[] = array(
        'id' => $row['id'],
        'name' => $row['name'],
        'email' => $row['email']
    );
}

// Output the students data in JSON format
header('Content-Type: application/json');
echo json_encode($students);
?>

Note: This code assumes a basic understanding of PHP, MySQL, and Tailwind CSS. You'll need to modify the code to fit your specific database schema and requirements. Additionally, this is just a basic example and you should consider implementing proper error handling and security measures in your production code.