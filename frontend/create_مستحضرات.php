**create_مستحضرات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'nav.php';

// Include form validation and submission
require_once 'form_validation.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $errors = validate_form_data($_POST);

    // If no errors, submit form data to backend
    if (empty($errors)) {
        $data = array(
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'price' => $_POST['price'],
            'quantity' => $_POST['quantity'],
        );

        // Send AJAX request to backend
        $response = send_ajax_request('../backend/مستحضرات.php', $data);

        // If successful, redirect back to list page
        if ($response['success']) {
            header('Location: list_مستحضرات.php');
            exit;
        } else {
            // Display error message
            echo '<div class="bg-red-500 text-white p-4 mb-4">' . $response['message'] . '</div>';
        }
    } else {
        // Display error messages
        echo '<div class="bg-red-500 text-white p-4 mb-4">';
        foreach ($errors as $error) {
            echo '<p>' . $error . '</p>';
        }
        echo '</div>';
    }
}

// Include form view
require_once 'form_view.php';
?>

<script>
    // Send AJAX request to backend on form submission
    document.getElementById('create-form').addEventListener('submit', function(event) {
        event.preventDefault();

        var formData = new FormData(this);

        fetch('../backend/مستحضرات.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_مستحضرات.php';
            } else {
                document.getElementById('error-message').innerHTML = data.message;
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>


**form_validation.php**

<?php
function validate_form_data($data) {
    $errors = array();

    if (empty($data['name'])) {
        $errors[] = 'Please enter a name';
    }

    if (empty($data['description'])) {
        $errors[] = 'Please enter a description';
    }

    if (empty($data['price'])) {
        $errors[] = 'Please enter a price';
    } elseif (!is_numeric($data['price'])) {
        $errors[] = 'Price must be a number';
    }

    if (empty($data['quantity'])) {
        $errors[] = 'Please enter a quantity';
    } elseif (!is_numeric($data['quantity'])) {
        $errors[] = 'Quantity must be a number';
    }

    return $errors;
}


**form_view.php**

<?php
?>

<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-4">Create New مستحضرات</h1>

    <form id="create-form" class="bg-white p-4 rounded shadow-md">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter name">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter description"></textarea>
        </div>

        <div class="mb-4">
            <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Price:</label>
            <input type="number" id="price" name="price" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter price">
        </div>

        <div class="mb-4">
            <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">Quantity:</label>
            <input type="number" id="quantity" name="quantity" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter quantity">
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create</button>
    </form>

    <div id="error-message" class="bg-red-500 text-white p-4 mb-4"></div>
</div>


**header.php** and **nav.php** are assumed to be existing files that include the necessary HTML for the header and navigation.

**send_ajax_request.php** is assumed to be a function that sends an AJAX request to the backend and returns the response as an array.

function send_ajax_request($url, $data) {
    $options = array(
        'method' => 'POST',
        'headers' => array('Content-Type' => 'application/json'),
        'body' => json_encode($data)
    );

    $response = json_decode(file_get_contents($url, false, stream_context_create($options)), true);

    return $response;
}