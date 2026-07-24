**list_بورصات.php**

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
    <title>بورصات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-emerald-600 {
            background-color: #00C569;
        }
        .text-teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 mt-4 bg-white rounded-md shadow-md">
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold text-emerald-600">Back to Dashboard</a>
            <div class="flex items-center">
                <span class="text-lg font-bold text-teal-500"><?= $_SESSION['username'] ?></span>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">Logout</button>
            </div>
        </div>
        <div class="mt-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_بورصات.php'">Add New Item</button>
            <input type="search" id="search" placeholder="Search..." class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500" />
        </div>
        <table class="w-full mt-4">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $url = '../backend/بورصات.php';
                $response = file_get_contents($url);
                $records = json_decode($response, true);
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?= $record['id'] ?></td>
                        <td class="px-4 py-2"><?= $record['name'] ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_بورصات.php?id=<?= $record['id'] ?>" class="text-teal-500 hover:text-teal-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(<?= $record['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const records = document.getElementById('records');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const recordsHtml = Array.from(records.children).filter((record) => {
                const recordText = record.textContent.toLowerCase();
                return recordText.includes(searchValue);
            }).map((record) => record.outerHTML);
            records.innerHTML = recordsHtml.join('');
        });

        // Delete record via AJAX
        function deleteRecord(id) {
            fetch('../backend/بورصات.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Error deleting record');
                }
            })
            .catch((error) => console.error(error));
        }
    </script>
</body>
</html>

This code includes the following features:

1. Session validation: Redirects to login.php if the user is not authenticated.
2. Header navigation: Links to index.php, displays current user info, and provides a logout button.
3. Table: Displays a list of records with actions (Edit and Delete).
4. Search bar: Filters elements in real-time using the input value.
5. AJAX: Fetches list records from '../backend/بورصات.php' (GET) and DELETE requests.

Note: This code assumes that the backend API is implemented correctly and returns the expected data in JSON format.