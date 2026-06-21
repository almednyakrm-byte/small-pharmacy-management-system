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
    <title>نظام إدارة الصيدليات الصغيرة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #1a1d23;
            color: #fff;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 md:p-6 lg:p-12">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">نظام إدارة الصيدليات الصغيرة</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism-card mb-4 p-4">
            <h2 class="text-2xl font-bold mb-2">معلومات عامة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-indigo-500 hover:bg-indigo-700 text-white p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">مستحضرات</h3>
                    <p id="medicines-count" class="text-lg"></p>
                </div>
                <div class="bg-indigo-500 hover:bg-indigo-700 text-white p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">الموردين</h3>
                    <p id="suppliers-count" class="text-lg"></p>
                </div>
                <div class="bg-indigo-500 hover:bg-indigo-700 text-white p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">المبيعات</h3>
                    <p id="sales-count" class="text-lg"></p>
                </div>
                <div class="bg-indigo-500 hover:bg-indigo-700 text-white p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">المخزون</h3>
                    <p id="inventory-count" class="text-lg"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card mb-4 p-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <ul class="list-none mb-0">
                <li class="mb-2">
                    <a href="medicines.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">مستحضرات</a>
                </li>
                <li class="mb-2">
                    <a href="suppliers.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">الموردين</a>
                </li>
                <li class="mb-2">
                    <a href="sales.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">المبيعات</a>
                </li>
                <li class="mb-2">
                    <a href="inventory.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">المخزون</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('medicines-count').innerText = data.medicinesCount;
                document.getElementById('suppliers-count').innerText = data.suppliersCount;
                document.getElementById('sales-count').innerText = data.salesCount;
                document.getElementById('inventory-count').innerText = data.inventoryCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API that provides the stats data, and you need to replace `/api/stats` with the actual URL of your API endpoint. The API should return a JSON object with the following structure:
json
{
    "medicinesCount": 10,
    "suppliersCount": 5,
    "salesCount": 20,
    "inventoryCount": 50
}

You can modify the API call and the data structure to match your actual API and data.