**list_المبيعات.php**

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
    <title>المبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom styles */
        .table-container {
            max-width: 1200px;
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
    <div class="container mx-auto p-4">
        <header class="bg-gray-800 text-white py-4">
            <nav class="flex justify-between items-center">
                <a href="index.php" class="text-lg font-bold">الرئيسية</a>
                <div class="flex items-center">
                    <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
                </div>
            </nav>
        </header>
        <div class="table-container">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_المبيعات.php'">إضافة جديد</button>
            <input type="search" id="search" placeholder="بحث" class="block p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500">
            <table>
                <thead>
                    <tr>
                        <th>اسم</th>
                        <th>وصف</th>
                        <th>سعر</th>
                        <th>تاريخ الإضافة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $records = json_decode(file_get_contents('../backend/المبيعات.php'), true);
                    foreach ($records as $record) {
                        ?>
                        <tr>
                            <td><?= $record['اسم'] ?></td>
                            <td><?= $record['وصف'] ?></td>
                            <td><?= $record['سعر'] ?></td>
                            <td><?= $record['تاريخ الإضافة'] ?></td>
                            <td>
                                <a href="edit_المبيعات.php?id=<?= $record['id'] ?>" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const records = document.getElementById('records');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const recordsHTML = records.innerHTML;
            const filteredRecords = recordsHTML.replace(/<tr>/g, '').replace(/<\/tr>/g, '').split('</tr>');
            const filteredRecordsHTML = filteredRecords.filter(record => {
                const recordText = record.replace(/<td>/g, '').replace(/<\/td>/g, '').replace(/<a.*?>|<\/a>/g, '').replace(/<button.*?>|<\/button>/g, '');
                return recordText.toLowerCase().includes(searchValue);
            }).join('</tr>');
            records.innerHTML = filteredRecordsHTML;
        });

        // Delete record
        function deleteRecord(id) {
            fetch('../backend/المبيعات.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم حذف السجل بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف السجل');
                }
            })
            .catch(error => console.error(error));
        }
    </script>
</body>
</html>

**backend/المبيعات.php**

<?php
// Fetch records from database
$records = array();
$records[] = array(
    'id' => 1,
    'اسم' => 'سعر',
    'وصف' => 'وصف',
    'سعر' => 100,
    'تاريخ الإضافة' => '2022-01-01'
);
$records[] = array(
    'id' => 2,
    'اسم' => 'سعر',
    'وصف' => 'وصف',
    'سعر' => 200,
    'تاريخ الإضافة' => '2022-01-02'
);
$records[] = array(
    'id' => 3,
    'اسم' => 'سعر',
    'وصف' => 'وصف',
    'سعر' => 300,
    'تاريخ الإضافة' => '2022-01-03'
);
echo json_encode($records);

Note: This is a basic example and you should replace the backend code with your actual database connection and query to fetch records.