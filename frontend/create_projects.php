**create_projects.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header
include_once 'header.php';

// Include navigation
include_once 'navigation.php';

?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8 2xl:p-8">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Create New Project</h2>
        <form id="create-project-form">
            <div class="mb-4">
                <label for="project_name" class="block text-slate-900 text-sm font-bold mb-2">Project Name:</label>
                <input type="text" id="project_name" name="project_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" placeholder="Project Name">
            </div>
            <div class="mb-4">
                <label for="project_description" class="block text-slate-900 text-sm font-bold mb-2">Project Description:</label>
                <textarea id="project_description" name="project_description" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" placeholder="Project Description"></textarea>
            </div>
            <div class="mb-4">
                <label for="project_start_date" class="block text-slate-900 text-sm font-bold mb-2">Project Start Date:</label>
                <input type="date" id="project_start_date" name="project_start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5">
            </div>
            <div class="mb-4">
                <label for="project_end_date" class="block text-slate-900 text-sm font-bold mb-2">Project End Date:</label>
                <input type="date" id="project_end_date" name="project_end_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Project</button>
        </form>
    </div>
</div>

<?php
// Include footer
include_once 'footer.php';

// Include script
include_once 'script.php';
?>

<script>
    $(document).ready(function() {
        $('#create-project-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/projects.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_projects.php';
                    } else {
                        alert('Error creating project');
                    }
                }
            });
        });
    });
</script>


**script.php**

<?php
// Include jQuery library
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js"></script>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Project</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>
<body>
    <?php
    // Include navigation
    include_once 'navigation.php';
    ?>


**navigation.php**

<nav class="bg-white border-b border-gray-200">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <ul class="flex justify-between items-center">
            <li class="mr-4"><a href="dashboard.php" class="text-slate-900 font-bold text-lg">Dashboard</a></li>
            <li class="mr-4"><a href="list_projects.php" class="text-slate-900 font-bold text-lg">Projects</a></li>
            <li class="mr-4"><a href="create_project.php" class="text-slate-900 font-bold text-lg">Create Project</a></li>
            <li class="mr-4"><a href="logout.php" class="text-slate-900 font-bold text-lg">Logout</a></li>
        </ul>
    </div>
</nav>


**footer.php**

<footer class="bg-white border-t border-gray-200">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <p class="text-slate-900 text-sm text-center">&copy; 2023 Project Management System</p>
    </div>
</footer>


Note: This code assumes that you have the necessary backend PHP script (`projects.php`) to handle the form submission and database operations.