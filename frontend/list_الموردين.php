**list_الموردين.php**

<?php
// Session validation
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
    <title>الموردين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom styles */
        .table-container {
            max-width: 800px;
            margin: 40px auto;
        }
        .table-container table {
            border-collapse: collapse;
            width: 100%;
        }
        .table-container th, .table-container td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table-container th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
    <header class="bg-gray-800 text-white p-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username']; ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">الموردين</h1>
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_الموردين.php'">إضافة جديد</button>
        <div class="table-container">
            <table id="list-table">
                <thead>
                    <tr>
                        <th>اسم المورد</th>
                        <th>عنوان المورد</th>
                        <th>تليفون المورد</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="list-body">
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between mb-4">
            <input type="search" id="search-input" placeholder="بحث...">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
    </main>
    <script>
        // Fetch API to get list records
        async function getRecords() {
            try {
                const response = await fetch('../backend/الموردين.php', { method: 'GET' });
                const data = await response.json();
                return data;
            } catch (error) {
                console.error(error);
            }
        }

        // Fetch API to delete record
        async function deleteRecord(id) {
            try {
                const response = await fetch('../backend/الموردين.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                const data = await response.json();
                return data;
            } catch (error) {
                console.error(error);
            }
        }

        // Search records
        function searchRecords() {
            const searchInput = document.getElementById('search-input').value;
            getRecords().then(data => {
                const listBody = document.getElementById('list-body');
                listBody.innerHTML = '';
                data.forEach(record => {
                    if (record.اسم_المورد.toLowerCase().includes(searchInput.toLowerCase()) || record.عنوان_المورد.toLowerCase().includes(searchInput.toLowerCase()) || record.تليفون_المورد.toLowerCase().includes(searchInput.toLowerCase())) {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.اسم_المورد}</td>
                            <td>${record.عنوان_المورد}</td>
                            <td>${record.تليفون_المورد}</td>
                            <td>
                                <a href="edit_الموردين.php?id=${record.id}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        listBody.appendChild(row);
                    }
                });
            });
        }

        // Get list records on page load
        getRecords().then(data => {
            const listBody = document.getElementById('list-body');
            data.forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.اسم_المورد}</td>
                    <td>${record.عنوان_المورد}</td>
                    <td>${record.تليفون_المورد}</td>
                    <td>
                        <a href="edit_الموردين.php?id=${record.id}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                listBody.appendChild(row);
            });
        });
    </script>
</body>
</html>

Note: This code assumes that you have a backend PHP script (`../backend/الموردين.php`) that returns a JSON array of records. The `deleteRecord` function sends a DELETE request to the same backend script with the record ID as a JSON payload.