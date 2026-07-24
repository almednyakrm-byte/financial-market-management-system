<!-- login.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #0f0f0f, #0f0f0f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        
        .glassmorphic {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .gradient {
            background-image: linear-gradient(to bottom, #0f0f0f, #0f0f0f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
    </style>
</head>
<body class="bg-gray-900 h-screen flex justify-center items-center">
    <div class="glassmorphic w-96 p-8 rounded-lg shadow-lg bg-white">
        <h1 class="text-3xl font-bold text-emerald-600 mb-4">Login</h1>
        <form id="login-form" class="space-y-4">
            <div class="flex flex-col">
                <label for="username" class="text-gray-600 mb-2">Username</label>
                <input type="text" id="username" name="username" class="w-full p-2 border border-gray-400 rounded-lg focus:outline-none focus:ring focus:ring-emerald-600" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                <div id="username-error" class="text-red-600 hidden"></div>
            </div>
            <div class="flex flex-col">
                <label for="password" class="text-gray-600 mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full p-2 border border-gray-400 rounded-lg focus:outline-none focus:ring focus:ring-emerald-600" required>
                <div id="password-error" class="text-red-600 hidden"></div>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded-lg">Login</button>
            <p class="text-gray-600 mt-4">Don't have an account? <a href="register.php" class="text-emerald-600 hover:text-emerald-800">Register</a></p>
        </form>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('username-error');
        const passwordError = document.getElementById('password-error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            usernameError.classList.remove('text-red-600');
            passwordError.classList.remove('text-red-600');
            usernameError.textContent = '';
            passwordError.textContent = '';

            const response = await fetch('../backend/auth.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    username: usernameInput.value,
                    password: passwordInput.value
                })
            });

            const data = await response.json();

            if (data.success) {
                window.location.href = 'dashboard.php';
            } else {
                if (data.usernameError) {
                    usernameError.classList.add('text-red-600');
                    usernameError.textContent = data.usernameError;
                }
                if (data.passwordError) {
                    passwordError.classList.add('text-red-600');
                    passwordError.textContent = data.passwordError;
                }
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page using Tailwind CSS. It includes a glassmorphic layout, gradients, and a form for username and password input. The form is validated using standard HTML input pattern validators and AJAX JavaScript using the Fetch API to submit credentials to the backend. The response or error alerts are handled dynamically. The direct link to the register page is also included.