<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#D4BEE4] flex items-center justify-center min-h-screen font-[Courier]">

    <div class="bg-white shadow-md rounded-lg p-8 w-full max-w-3xl">

        <h2 class="text-center text-2xl font-semibold text-[#3B1E54] my-4">Register Here!</h2>

        <form id="registrationForm" class="space-y-4">

            <div class="flex space-x-4">
                <div class="flex-1">
                    <label>First Name:</label>
                    <input type="text" id="first_name" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex-1">
                    <label>Last Name:</label>
                    <input type="text" id="last_name" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div>
                <label>Username:</label>
                <input type="text" id="username" class="w-full border rounded px-3 py-2">
            </div>

            <div class="flex space-x-4">
                <div class="flex-1">
                    <label>Password:</label>
                    <input type="password" id="password" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex-1">
                    <label>Confirm Password:</label>
                    <input type="password" id="cpassword" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-bold py-2 rounded-md">
                Create Account
            </button>
        </form>

        <p class="mt-4 text-center">
            Already have an account?
            <a href="login.php" class="text-[#3B1E54] font-bold">Login Here!</a>
        </p>

    </div>

    <script>
        document.getElementById('registrationForm').addEventListener('submit', async (event) => {
            event.preventDefault();

            const first_name = document.getElementById('first_name').value.trim();
            const last_name = document.getElementById('last_name').value.trim();
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const cpassword = document.getElementById('cpassword').value.trim();

            if (!first_name || !last_name || !username || !password || !cpassword) {
                Swal.fire('Error', 'All fields are required.', 'error');
                return;
            }

            if (password !== cpassword) {
                Swal.fire('Error', 'Passwords do not match.', 'error');
                return;
            }

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'registerUser',
                        first_name,
                        last_name,
                        username,
                        password
                    })
                });

                const data = await res.json();

                if (data.success) {
                    Swal.fire('Success', data.message, 'success')
                        .then(() => window.location.href = 'login.php');
                } else {
                    Swal.fire('Error', data.message, 'error');
                }

            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Something went wrong.', 'error');
            }
        });

    </script>

</body>
</html>
