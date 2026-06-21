**create_المخزون.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Sanitize input data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $quantity = filter_var($_POST['quantity'], FILTER_SANITIZE_NUMBER_INT);
    $unit_price = filter_var($_POST['unit_price'], FILTER_SANITIZE_NUMBER_FLOAT);

    // Insert data into database
    $query = "INSERT INTO المخزون (name, quantity, unit_price) VALUES ('$name', '$quantity', '$unit_price')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect back to list_{mod_slug}.php
        header('Location: list_المخزون.php');
        exit;
    } else {
        // Display error message
        echo '<div class="alert alert-danger">Error creating record.</div>';
    }
}

// Include header
require_once '../includes/header.php';

// Include premium Tailwind UI form
?>

<div class="container mx-auto p-4">
    <div class="bg-white rounded shadow-md p-4">
        <h2 class="text-lg font-bold mb-4">Create New المخزون Record</h2>
        <form id="create-form" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Name:</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" type="text" name="name" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="quantity">Quantity:</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="quantity" type="number" name="quantity" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="unit_price">Unit Price:</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="unit_price" type="number" step="0.01" name="unit_price" required>
            </div>
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit" name="submit">Create Record</button>
        </form>
    </div>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**create_المخزون.js**
javascript
// Get form element
const form = document.getElementById('create-form');

// Add event listener to form submission
form.addEventListener('submit', (e) => {
    // Prevent default form submission
    e.preventDefault();

    // Get form data
    const formData = new FormData(form);

    // Send AJAX request to backend
    fetch('../backend/المخزون.php', {
        method: 'POST',
        body: formData,
    })
    .then((response) => response.json())
    .then((data) => {
        // Redirect back to list_{mod_slug}.php
        window.location.href = 'list_المخزون.php';
    })
    .catch((error) => {
        // Display error message
        console.error(error);
    });
});


**Note:** Make sure to replace `../backend/المخزون.php` with the actual backend script that handles the form data. Also, ensure that the database connection and query are correct.