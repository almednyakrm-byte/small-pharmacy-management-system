**edit_المبيعات.php**

<?php
// Session validation
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/المبيعات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Set page title and mod slug
$page_title = 'تعديل المبيعات';
$mod_slug = 'المبيعات';

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>

    <form id="edit-form" class="bg-white rounded shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">اسم المبيعات:</label>
            <input id="name" class="block w-full p-2 border border-gray-300 rounded" type="text" value="<?= $data['name'] ?>">
        </div>
        <div class="grid grid-cols-1 gap-4 mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">وصف المبيعات:</label>
            <textarea id="description" class="block w-full p-2 border border-gray-300 rounded" rows="4"><?= $data['description'] ?></textarea>
        </div>
        <button id="submit-btn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/المبيعات.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', (e) => {
        e.preventDefault();

        // Create AJAX PUT request
        fetch('../backend/المبيعات.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?= $id ?>,
                name: document.getElementById('name').value,
                description: document.getElementById('description').value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_<?= $mod_slug ?>.php';
            } else {
                console.error(data.error);
            }
        })
        .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/المبيعات.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Check if ID is valid
if (!is_numeric($id)) {
    header('Location: index.php');
    exit;
}

// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch existing record details
$query = "SELECT * FROM المبيعات WHERE id = '$id'";
$result = mysqli_query($conn, $query);

// Check if record exists
if (mysqli_num_rows($result) > 0) {
    // Get record details
    $row = mysqli_fetch_assoc($result);
    echo json_encode($row);
} else {
    echo json_encode(array('error' => 'Record not found'));
}

// Close connection
mysqli_close($conn);
?>


**backend/المبيعات.php (PUT request handler)**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Check if ID is valid
if (!is_numeric($id)) {
    header('Location: index.php');
    exit;
}

// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if request method is PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    header('Location: index.php');
    exit;
}

// Get request body
$body = json_decode(file_get_contents('php://input'), true);

// Update record
$query = "UPDATE المبيعات SET name = '$body[name]', description = '$body[description]' WHERE id = '$id'";
mysqli_query($conn, $query);

// Check if update was successful
if (mysqli_affected_rows($conn) > 0) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('error' => 'Update failed'));
}

// Close connection
mysqli_close($conn);
?>