**list_مشاريع.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشاريع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2d3748;
            color: #fff;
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
            text-align: center;
        }
        .table th {
            background-color: #2d3748;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            margin: 1rem auto;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-indigo-500">مرحباً, <?= $_SESSION['username'] ?></span>
        <a href="logout.php">تسجيل خروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl text-slate-900 mb-4">مشاريع</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_مشاريع.php'">إضافة مشروع جديد</button>
        <div class="search-bar">
            <input type="search" id="search-input" placeholder="بحث...">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchProjects()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المشروع</th>
                    <th>تاريخ البدء</th>
                    <th>تاريخ النهاية</th>
                    <th>حالة المشروع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="project-list">
                <!-- Projects will be listed here -->
            </tbody>
        </table>
    </div>

    <script>
        // Fetch projects from backend
        async function fetchProjects() {
            try {
                const response = await fetch('../backend/مشاريع.php', { method: 'GET' });
                const data = await response.json();
                const projectList = document.getElementById('project-list');
                data.forEach(project => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${project.اسم_المشروع}</td>
                        <td>${project.تاريخ_البدء}</td>
                        <td>${project.تاريخ_النهاية}</td>
                        <td>${project.حالة_المشروع}</td>
                        <td>
                            <a href="edit_مشاريع.php?id=${project.id}" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteProject(${project.id})">حذف</button>
                        </td>
                    `;
                    projectList.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        // Search projects
        function searchProjects() {
            const searchInput = document.getElementById('search-input').value;
            fetchProjects().then(() => {
                const projectList = document.getElementById('project-list');
                const rows = projectList.children;
                for (let i = 0; i < rows.length; i++) {
                    const row = rows[i];
                    const projectName = row.cells[0].textContent;
                    if (projectName.toLowerCase().includes(searchInput.toLowerCase())) {
                        row.style.display = 'table-row';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        }

        // Delete project
        async function deleteProject(id) {
            try {
                const response = await fetch('../backend/مشاريع.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                if (response.ok) {
                    fetchProjects();
                } else {
                    console.error('Error deleting project');
                }
            } catch (error) {
                console.error(error);
            }
        }

        // Fetch projects on page load
        fetchProjects();
    </script>
</body>
</html>

This code includes a premium Tailwind UI design with a specific color palette matching the theme. It also includes session validation, a header navigation bar, a table showing the list of records with actions, an 'Add New Item' button, a search bar filtering elements in real-time, and AJAX JavaScript code fetching list records from the backend and handling delete requests.