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
    <title>Login Page</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#D4BEE4] flex items-center justify-center min-h-screen font-[Courier]">
    
    <div class="bg-white shadow-md rounded-lg p-8 w-full max-w-md">

        <div class="flex items-center justify-center gap-3 mb-4">
            <img src="sample_images/logo2.png" alt="logo" class="h-14 w-auto">
        </div>

        <hr>
        <h2 class="text-center text-2xl font-semibold text-[#3B1E54] my-4">Login Here!</h2>

        <form id="loginForm" class="space-y-4">
            <div>
                <label for="username" class="block text-md font-semibold mb-1">Username:</label>
                <input type="text" class="w-full border border-gray-300 rounded-md px-3 py-2" id="username" name="username"/>
            </div>
        
            <div>
                <label for="password" class="block text-md font-semibold mb-1">Password:</label>
                <input type="password" class="w-full border border-gray-300 rounded-md px-3 py-2" id="password" name="password"/>
            </div>

            <button type="submit" class="w-full bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-bold py-2 rounded-md transition">Log In</button>
        </form>

        <p class="mt-4 text-center">No account yet? <a href="register.php" class="text-[#3B1E54] font-bold">Register Here!</a></p> 

    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (event) => {
            event.preventDefault();

            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!username || !password) {
                Swal.fire('Error', 'All fields are required.', 'error');
                return;
            }

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json'},
                    body: JSON.stringify({
                        action: 'loginUser', 
                        username, 
                        password
                    })
                });

                const data = await res.json();

                if (data.success) {
                    Swal.fire('Success', data.message, 'success')
                        .then(() => window.location.href = 'index.php');
                } else {
                    Swal.fire('Error', data.message, 'error');
                }

            } catch(err) {
                console.error(err);
                Swal.fire('Error','Something went wrong.','error');
            }
        });
    </script>
    
</body>
</html>
