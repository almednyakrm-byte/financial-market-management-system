**edit_أصول-مالية.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$record = json_decode(file_get_contents('../backend/أصول-مالية.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل أصول مالية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">تعديل أصول مالية</h2>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم الأصل المالي</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 border-gray-300 rounded-md" value="<?= $record['name'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">وصف الأصل المالي</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 border-gray-300 rounded-md"><?= $record['description'] ?></textarea>
            </div>
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700">مبلغ الأصل المالي</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-gray-700 border-gray-300 rounded-md" value="<?= $record['amount'] ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/أصول-مالية.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_أصول-مالية.php';
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/أصول-مالية.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    die('Error: ID not set');
}

// Get id from URL
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die('Error: ' . $conn->connect_error);
}

// Query to fetch existing record details
$stmt = $conn->prepare("SELECT * FROM أصول_مالية WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch record details
$record = $result->fetch_assoc();

// Close connection
$conn->close();

// Output record details as JSON
echo json_encode($record);
?>