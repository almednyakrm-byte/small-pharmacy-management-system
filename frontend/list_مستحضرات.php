**list_مستحضرات.php**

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
    <title>مستحضرات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fetch@2.0.3/dist/fetch.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.10/dist/sweetalert2.all.min.js"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">مستحضرات</h1>
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_مستحضرات.php'">إضافة مستحضرة جديدة</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="بحث...">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 px-4 py-2">اسم المستحضرة</th>
                    <th class="border border-gray-400 px-4 py-2">حذف</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch records from backend
        fetch('../backend/مستحضرات.php')
            .then(response => response.json())
            .then(data => {
                const records = document.getElementById('records');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-gray-400 px-4 py-2">${record.name}</td>
                        <td class="border border-gray-400 px-4 py-2">
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            <a href="edit_مستحضرات.php?id=${record.id}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">تعديل</a>
                        </td>
                    `;
                    records.appendChild(row);
                });
            })
            .catch(error => console.error('Error:', error));

        // Search functionality
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', searchRecords);

        function searchRecords() {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/مستحضرات.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const records = document.getElementById('records');
                        records.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-400 px-4 py-2">${record.name}</td>
                                <td class="border border-gray-400 px-4 py-2">
                                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                                    <a href="edit_مستحضرات.php?id=${record.id}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">تعديل</a>
                                </td>
                            `;
                            records.appendChild(row);
                        });
                    })
                    .catch(error => console.error('Error:', error));
            } else {
                fetch('../backend/مستحضرات.php')
                    .then(response => response.json())
                    .then(data => {
                        const records = document.getElementById('records');
                        records.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-400 px-4 py-2">${record.name}</td>
                                <td class="border border-gray-400 px-4 py-2">
                                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                                    <a href="edit_مستحضرات.php?id=${record.id}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">تعديل</a>
                                </td>
                            `;
                            records.appendChild(row);
                        });
                    })
                    .catch(error => console.error('Error:', error));
            }
        }

        // Delete record functionality
        function deleteRecord(id) {
            Swal.fire({
                title: 'تأكيد الحذف',
                text: 'هل أنت متأكد من حذف المستحضرة؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'نعم، احذفها!',
                cancelButtonText: 'لا، إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('../backend/مستحضرات.php', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id: id })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('حذفสำเรك', 'تم حذف المستحضرة بنجاح', 'success');
                                searchRecords();
                            } else {
                                Swal.fire('خطأ', 'حذف المستحضرة فشل', 'error');
                            }
                        })
                        .catch(error => console.error('Error:', error));
                }
            });
        }
    </script>
</body>
</html>

This code includes a premium Tailwind UI with a header navigation, table showing list of records, search bar, and AJAX functionality for fetching and deleting records. The search functionality filters elements in real-time, and the delete functionality uses a confirmation dialog before deleting a record.