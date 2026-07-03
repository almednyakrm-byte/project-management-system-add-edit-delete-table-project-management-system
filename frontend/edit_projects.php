<?php
// edit_projects.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_projects.php');
    exit;
}

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-slate-100 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-indigo-500 mb-4">Edit Project</h2>
        <form id="edit-project-form">
            <div class="mb-4">
                <label for="project-name" class="block text-sm font-medium text-slate-900">Project Name</label>
                <input type="text" id="project-name" name="project_name" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="project-description" class="block text-sm font-medium text-slate-900">Project Description</label>
                <textarea id="project-description" name="project_description" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
            <button type="submit" class="w-full py-2 px-4 bg-indigo-500 text-white rounded-lg hover:bg-indigo-700 focus:ring-indigo-500 focus:border-indigo-500">Update Project</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            const projectId = <?= $id ?>;
            $.ajax({
                type: 'GET',
                url: '../backend/projects.php',
                data: { id: projectId },
                success: function(response) {
                    const projectData = JSON.parse(response);
                    $('#project-name').val(projectData.project_name);
                    $('#project-description').val(projectData.project_description);
                }
            });

            $('#edit-project-form').submit(function(e) {
                e.preventDefault();
                const projectName = $('#project-name').val();
                const projectDescription = $('#project-description').val();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/projects.php',
                    data: { id: projectId, project_name: projectName, project_description: projectDescription },
                    success: function() {
                        window.location.href = 'list_projects.php';
                    }
                });
            });
        });
    </script>
</body>
</html>