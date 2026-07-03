<?php
session_start();

// Check if user is authenticated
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
    <title>نظام إدارة المشاريعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="flex justify-between items-center p-4">
        <h1 class="text-3xl font-bold">نظام إدارة المشاريعات</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً بكم</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">إحصائيات المشاريع</h3>
                    <p id="project-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">إحصائيات الموظفين</h3>
                    <p id="employee-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">إحصائيات المهام</h3>
                    <p id="task-count"></p>
                </div>
            </div>
            <div class="flex justify-between mb-4">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='projects.php'">مشاريع</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='employees.php'">موظفين</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='tasks.php'">مهام</button>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('project-count').innerText = `عدد المشاريع: ${data.project_count}`;
                document.getElementById('employee-count').innerText = `عدد الموظفين: ${data.employee_count}`;
                document.getElementById('task-count').innerText = `عدد المهام: ${data.task_count}`;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a Javascript API call from the backend files.

Note: You need to create a backend file `api/stats.php` to handle the API call and return the stats data in JSON format.