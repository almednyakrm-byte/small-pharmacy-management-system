<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-100 flex justify-center items-center">
    <div class="bg-white p-8 rounded shadow-md w-1/2">
        <h2 class="text-2xl font-bold mb-4">Register</h2>
        <form id="register-form">
            <div class="mb-4">
                <label for="username" class="block text-gray-700 font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" required pattern="[A-Za-z\u0600-\u06FF0-9\s]+" class="block w-full p-2 border border-gray-400 rounded">
                <span class="text-red-500 text-sm" id="username-error"></span>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" required class="block w-full p-2 border border-gray-400 rounded">
                <span class="text-red-500 text-sm" id="email-error"></span>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-gray-700 font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required pattern="[A-Za-z\u0600-\u06FF0-9\s]+" class="block w-full p-2 border border-gray-400 rounded">
                <span class="text-red-500 text-sm" id="password-error"></span>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Register</button>
        </form>
        <div class="text-green-500 text-sm" id="success-message"></div>
    </div>

    <script>
        const form = document.getElementById('register-form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const usernameError = document.getElementById('username-error');
            const emailError = document.getElementById('email-error');
            const passwordError = document.getElementById('password-error');

            if (username === '') {
                usernameError.textContent = 'Username is required';
                return;
            } else {
                usernameError.textContent = '';
            }

            if (email === '') {
                emailError.textContent = 'Email is required';
                return;
            } else {
                emailError.textContent = '';
            }

            if (password === '') {
                passwordError.textContent = 'Password is required';
                return;
            } else {
                passwordError.textContent = '';
            }

            fetch('../backend/auth.php?action=register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    username: username,
                    email: email,
                    password: password
                })
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    document.getElementById('success-message').textContent = 'Registration successful';
                } else {
                    document.getElementById('success-message').textContent = 'Registration failed';
                }
            })
            .catch((error) => {
                console.error(error);
            });
        });
    </script>
</body>
</html>