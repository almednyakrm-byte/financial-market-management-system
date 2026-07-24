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
    <title>نظام إدارة البورصات والمنظمات المالية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">نظام إدارة البورصات والمنظمات المالية</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600 mb-2">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <p>استمتع بتعاملاتك المالية</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600 mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600 mb-2">عدد البورصات</h3>
                    <p id="exchange-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600 mb-2">عدد المنظمات المالية</h3>
                    <p id="financial-organization-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600 mb-2">عدد الأصول المالية</h3>
                    <p id="financial-asset-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600 mb-2">الروابط السريعة</h2>
            <ul class="list-none mb-0">
                <li class="mb-2"><a href="#" class="text-emerald-600 hover:text-teal-500"> بورصات </a></li>
                <li class="mb-2"><a href="#" class="text-emerald-600 hover:text-teal-500"> منظمات مالية </a></li>
                <li class="mb-2"><a href="#" class="text-emerald-600 hover:text-teal-500"> أصول مالية </a></li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('/api/exchange-count')
            .then(response => response.json())
            .then(data => document.getElementById('exchange-count').innerHTML = data.count)
            .catch(error => console.error(error));

        fetch('/api/financial-organization-count')
            .then(response => response.json())
            .then(data => document.getElementById('financial-organization-count').innerHTML = data.count)
            .catch(error => console.error(error));

        fetch('/api/financial-asset-count')
            .then(response => response.json())
            .then(data => document.getElementById('financial-asset-count').innerHTML = data.count)
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via JavaScript API calls from the backend files.

Note: You need to replace `/api/exchange-count`, `/api/financial-organization-count`, and `/api/financial-asset-count` with the actual API endpoints for fetching the stats.

Also, make sure to create the necessary API endpoints in your backend files to handle these requests.