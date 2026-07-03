**edit_مشاريع.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch existing project details via AJAX
$js = "
<script>
    $(document).ready(function() {
        $.get('../backend/مشاريع.php?id=" . $id . "')
            .done(function(data) {
                $('#project_name').val(data.project_name);
                $('#project_description').val(data.project_description);
            })
            .fail(function() {
                console.error('Failed to fetch project details');
            });
    });
</script>
";

// Include JavaScript code
echo $js;

// Form HTML
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Edit Project</h2>
    <form id="edit-project-form" class="space-y-4">
        <div>
            <label for="project_name" class="block text-sm font-medium text-slate-900">Project Name</label>
            <input type="text" id="project_name" name="project_name" class="block w-full p-2 mt-1 text-sm text-gray-900 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label for="project_description" class="block text-sm font-medium text-slate-900">Project Description</label>
            <textarea id="project_description" name="project_description" class="block w-full p-2 mt-1 text-sm text-gray-900 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Save Changes</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#edit-project-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/مشاريع.php',
                data: $(this).serialize() + '&id=' + <?php echo $id; ?>,
                success: function(data) {
                    if (data.success) {
                        window.location.href = 'list_مشاريات.php';
                    } else {
                        console.error('Failed to update project');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error updating project:', error);
                }
            });
        });
    });
</script>


**backend/مشاريع.php**

<?php
// Check if project ID is set
if (!isset($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    exit;
}

// Get project ID
$id = $_GET['id'];

// Check if project exists
$project = get_project($id);
if (!$project) {
    header('HTTP/1.1 404 Not Found');
    exit;
}

// Update project details
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $project_name = $_POST['project_name'];
    $project_description = $_POST['project_description'];

    // Update project in database
    update_project($id, $project_name, $project_description);

    // Return success response
    echo json_encode(['success' => true]);
    exit;
}

// Helper functions
function get_project($id) {
    // Implement database query to get project details
    // For demonstration purposes, assume project exists
    return ['project_name' => 'Project Name', 'project_description' => 'Project Description'];
}

function update_project($id, $project_name, $project_description) {
    // Implement database query to update project details
    // For demonstration purposes, assume update is successful
    return true;
}