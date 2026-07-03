**edit_teachers.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get teacher ID from URL
$id = $_GET['id'];

// Fetch existing teacher record
$teacher = json_decode(file_get_contents('../backend/teachers.php?id=' . $id), true);

// Check if teacher record exists
if (empty($teacher)) {
    echo 'Teacher not found';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Teacher';
$mod_slug = 'teachers';

// Include header and navigation
include '../includes/header.php';
include '../includes/navigation.php';
?>

<!-- Main content -->
<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>

    <!-- Form -->
    <form id="edit-teacher-form" class="bg-white rounded shadow-md p-4">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-900" value="<?= $teacher['name'] ?>">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-slate-900">Email:</label>
            <input type="email" id="email" name="email" class="block w-full p-2 mt-1 text-sm text-slate-900" value="<?= $teacher['email'] ?>">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-slate-900">Phone:</label>
            <input type="tel" id="phone" name="phone" class="block w-full p-2 mt-1 text-sm text-slate-900" value="<?= $teacher['phone'] ?>">
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Save Changes</button>
    </form>
</main>

<!-- JavaScript -->
<script>
    // Fetch existing teacher record via GET
    fetch('../backend/teachers.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-teacher-form').addEventListener('submit', event => {
        event.preventDefault();

        // Get form data
        const formData = new FormData(event.target);

        // Send PUT request to update teacher record
        fetch('../backend/teachers.php', {
            method: 'PUT',
            body: formData,
            headers: {
                'X-CSRF-Token': <?= csrf_token() ?>,
                'Content-Type': 'application/x-www-form-urlencoded'
            }
        })
            .then(response => response.json())
            .then(data => {
                // Redirect to list page on success
                window.location.href = 'list_' + <?= $mod_slug ?> + '.php';
            })
            .catch(error => console.error(error));
    });
</script>

<!-- Include footer -->
<?php include '../includes/footer.php'; ?>


**teachers.php (backend)**

<?php
// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get teacher ID from URL
$id = $_GET['id'];

// Fetch existing teacher record from database
$teacher = get_teacher($id);

// Output teacher record as JSON
echo json_encode($teacher);

// Function to get teacher record from database
function get_teacher($id) {
    // Database connection code here
    // ...
    // Return teacher record
    return array(
        'id' => $id,
        'name' => 'John Doe',
        'email' => 'john.doe@example.com',
        'phone' => '1234567890'
    );
}
?>


**csrf_token() function**

<?php
function csrf_token() {
    // Generate CSRF token
    $token = bin2hex(random_bytes(32));
    // Store CSRF token in session
    $_SESSION['csrf_token'] = $token;
    return $token;
}
?>