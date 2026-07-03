**list_projects.php**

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
    <title>Projects</title>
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
    <div class="container mx-auto p-4">
        <header class="bg-indigo-500 p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-white hover:text-indigo-400">Back to Index</a>
                <div class="flex items-center">
                    <span class="text-white mr-2"><?= $_SESSION['username'] ?></span>
                    <button class="bg-indigo-500 hover:bg-indigo-400 text-white py-1 px-2 rounded" onclick="location.href='logout.php'">Logout</button>
                </div>
            </nav>
        </header>
        <main class="bg-white p-4 rounded shadow-md">
            <h2 class="text-2xl text-indigo-500 mb-4">Projects</h2>
            <div class="flex justify-between mb-4">
                <button class="bg-indigo-500 hover:bg-indigo-400 text-white py-1 px-2 rounded" onclick="location.href='create_projects.php'">Add New Item</button>
                <input type="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Search projects" id="search-input">
            </div>
            <table class="w-full table-auto">
                <thead class="bg-indigo-500 text-white">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="project-list">
                    <!-- Project list will be rendered here -->
                </tbody>
            </table>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const projectList = document.getElementById('project-list');

        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const projects = Array.from(projectList.children).filter((project) => {
                const projectName = project.cells[1].textContent.toLowerCase();
                return projectName.includes(searchQuery);
            });
            projectList.innerHTML = '';
            projects.forEach((project) => projectList.appendChild(project));
        });

        async function fetchProjects() {
            try {
                const response = await fetch('../backend/projects.php');
                const projects = await response.json();
                projects.forEach((project) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${project.id}</td>
                        <td class="px-4 py-2">${project.name}</td>
                        <td class="px-4 py-2">
                            <a href="edit_projects.php?id=${project.id}" class="text-indigo-500 hover:text-indigo-400">Edit</a>
                            <button class="text-red-500 hover:text-red-400" onclick="deleteProject(${project.id})">Delete</button>
                        </td>
                    `;
                    projectList.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        fetchProjects();

        async function deleteProject(id) {
            try {
                const response = await fetch('../backend/projects.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id }),
                });
                if (response.ok) {
                    fetchProjects();
                } else {
                    console.error('Error deleting project');
                }
            } catch (error) {
                console.error(error);
            }
        }
    </script>
</body>
</html>

**projects.php (backend)**

<?php
// Database connection code here
// Assuming a simple database with a 'projects' table
// with 'id', 'name' columns

// Fetch all projects
$projects = array();
$query = "SELECT * FROM projects";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $projects[] = $row;
}

// Output JSON data
header('Content-Type: application/json');
echo json_encode($projects);
?>

Note: This is a basic implementation and you should adjust it according to your specific requirements and database schema. Additionally, you should ensure proper error handling and security measures in your backend code.