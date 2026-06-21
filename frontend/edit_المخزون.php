**edit_المخزون.php**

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
$existingRecord = json_decode(file_get_contents('../backend/المخزون.php?id=' . $id), true);

// Check if record exists
if (!$existingRecord) {
    echo 'Record not found';
    exit;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المخزون</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
        <h1 class="text-lg font-bold mb-4">تعديل المخزون</h1>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold mb-2">اسم المخزون:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-400 rounded" value="<?= $existingRecord['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-sm font-bold mb-2">الكمية:</label>
                <input type="number" id="quantity" name="quantity" class="block w-full p-2 border border-gray-400 rounded" value="<?= $existingRecord['quantity'] ?>">
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">حفظ التغييرات</button>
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
                    url: '../backend/المخزون.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_المخزون.php';
                        } else {
                            alert('Error updating record');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/المخزون.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Invalid id']);
    exit;
}

// Get id
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get existing record
$query = "SELECT * FROM المخزون WHERE id = '$id'";
$result = $conn->query($query);

// Check if record exists
if ($result->num_rows > 0) {
    // Fetch record
    $record = $result->fetch_assoc();
    echo json_encode($record);
} else {
    echo json_encode(['error' => 'Record not found']);
}

// Close connection
$conn->close();
?>


**backend/edit_المخزون.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Invalid id']);
    exit;
}

// Get id
$id = $_GET['id'];

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if record exists
$query = "SELECT * FROM المخزون WHERE id = '$id'";
$result = $conn->query($query);
if ($result->num_rows > 0) {
    // Update record
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $query = "UPDATE المخزون SET name = '$name', quantity = '$quantity' WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Record not found']);
}

// Close connection
$conn->close();
?>