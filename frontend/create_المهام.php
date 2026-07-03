**create_المهام.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include_once 'header.php';
include_once 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-slate-900 font-bold text-lg mb-4">إضافة مهمة جديدة</h2>

        <form id="create-task-form" class="space-y-4">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label for="title" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">عنوان المهمة</label>
                    <input type="text" id="title" name="title" class="appearance-none block w-full bg-white text-slate-900 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:border-indigo-500" placeholder="عنوان المهمة">
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label for="description" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">وصف المهمة</label>
                    <textarea id="description" name="description" class="appearance-none block w-full bg-white text-slate-900 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:border-indigo-500" placeholder="وصف المهمة"></textarea>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label for="due_date" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">تاريخ الاستحقاق</label>
                    <input type="date" id="due_date" name="due_date" class="appearance-none block w-full bg-white text-slate-900 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:border-indigo-500" placeholder="تاريخ الاستحقاق">
                </div>
            </div>

            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-task-form').submit(function(e) {
            e.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: '../backend/المهام.php',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = 'list_المهام.php';
                    } else {
                        alert('Error: ' + response.message);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include_once 'footer.php';
?>


**Note:** Make sure to replace `../backend/المهام.php` with the actual URL of your backend script that handles the form submission. Also, ensure that the JavaScript code is executed after the form is loaded, which is why we use the `$(document).ready()` function.