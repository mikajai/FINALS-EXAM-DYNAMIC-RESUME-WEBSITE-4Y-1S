<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#D4BEE4] flex items-center justify-center min-h-screen font-serif">

    <!-- Navigation Bar -->
    <nav class="bg-[#441752] fixed w-full z-20 top-0 start-0 border-b border-default">
        <div class="max-w-screen-xl mx-auto p-4">

            <div class="flex items-center justify-center w-full space-x-10">
                <ul class="hidden md:flex md:space-x-6 font-medium">
                    <li>
                        <a href="index.php#about" class="text-white py-2 px-8">About Me</a>
                        <a href="index.php#education" class="text-white py-2 px-8">Education</a>
                    </li>
                </ul>

                <a href="index.php" class="flex items-center">
                    <img src="sample_images/logo.png" class="h-14 w-auto" alt="Website Logo">
                </a>

                <ul class="hidden md:flex md:space-x-6 font-medium">
                    <li>
                        <a href="index.php#skills" class="text-white py-2 px-8">Skills</a>
                        <a href="index.php#projects" class="text-white py-2 px-8">Projects</a>
                        <a href="#" id="logoutButton" class="text-white hover:text-[#9B7EBD] transition">Log Out</a> 
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="bg-white shadow-md rounded-lg mt-32 mb-12 p-8 w-full max-w-5xl">
        <h2 class="text-center text-2xl font-semibold text-[#3B1E54] my-2">You are managing your About Section</h2>
        <hr class="border-b-1 border-[#441752] mb-4">

        <form id="aboutForm" class="space-y-4">

            <!-- Profile -->
            <div>
                <label class="font-bold">Profile Image:</label>
                <input type="file" id="profile_image" accept="image/*" class="w-full border rounded px-3 py-2">
            </div>

            <!-- First Name & Job Title Fields -->
            <div class="flex space-x-4">
                <div class="flex-1">
                    <label class="font-bold">Full Name:</label>
                    <input type="text" id="full_name" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex-1">
                    <label class="font-bold">Job Title:</label>
                    <input type="text" id="job_title" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <!-- Age, Gender, Status Fields -->
            <div class="flex space-x-4">
                <div class="flex-1">
                    <label class="font-bold">Age:</label>
                    <input type="number" id="age" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex-1">
                    <label class="font-bold">Gender:</label>
                    <input type="text" id="gender" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex-1">
                    <label class="font-bold">Status:</label>
                    <select id="status" class="w-full border rounded px-3 py-2">
                        <option value=""></option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                    </select>
                </div>
            </div>

            <!-- Description Field -->
            <div>
                <label class="font-bold">Describe yourself:</label>
                <textarea id="description" cols="30" rows="4" class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <!-- Socials Fields -->
            <div class="flex space-x-4">
                <div class="flex-1">
                    <label class="font-bold">Facebook:</label>
                    <input type="text" id="facebook" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex-1">
                    <label class="font-bold">GitHub:</label>
                    <input type="text" id="github" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex-1">
                    <label class="font-bold">LinkedIn:</label>
                    <input type="text" id="linkedin" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white py-2 px-6 rounded font-bold w-auto">
                    Save
                </button>
            </div>
        </form>
    </div>


    <script>
        document.getElementById('aboutForm').addEventListener('submit', async (event) => {
            event.preventDefault();

            const formData = new FormData();
            formData.append("action", "updateAbout");
            formData.append("full_name", document.getElementById('full_name').value);
            formData.append("job_title", document.getElementById('job_title').value);
            formData.append("age", document.getElementById('age').value);
            formData.append("gender", document.getElementById('gender').value);
            formData.append("status", document.getElementById('status').value);
            formData.append("description", document.getElementById('description').value);
            formData.append("facebook", document.getElementById('facebook').value);
            formData.append("github", document.getElementById('github').value);
            formData.append("linkedin", document.getElementById('linkedin').value);

            const profileFile = document.getElementById('profile_image').files[0];
            if (profileFile) formData.append("profile_image", profileFile);

            try {
                const res = await fetch("api.php", {
                    method: "POST",
                    body: formData
                });

                const data = await res.json();

                if (data.success) {
                    Swal.fire("Success", data.message, "success").then(() => {
                        window.location.href = 'index.php#about';
                    });
                } else {
                    Swal.fire("Error", data.message, "error");
                }
            } catch (error) {
                console.error(error);
                Swal.fire("Error", "Something went wrong.", "error");
            }
        });


        async function loadAbout() {
            try {
                const res = await fetch("api.php?action=getAbout");
                const data = await res.json();

                if (data.success && data.data) {
                    const about = data.data;

                    document.getElementById('full_name').value = about.full_name || '';
                    document.getElementById('job_title').value = about.job_title || '';
                    document.getElementById('age').value = about.age || '';
                    document.getElementById('gender').value = about.gender || '';
                    document.getElementById('status').value = about.status || '';
                    document.getElementById('description').value = about.description || '';
                    document.getElementById('facebook').value = about.facebook_account || '';
                    document.getElementById('github').value = about.github_account || '';
                    document.getElementById('linkedin').value = about.linkedin_account || '';

                    if (about.profile_image) {
                        document.getElementById('profilePreview').src = "uploads/profile_images/" + about.profile_image;
                    }
                }
            } catch (err) {
                console.error("Error loading About data:", err);
            }
        }

        document.getElementById('profile_image').addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    document.getElementById('profilePreview').src = ev.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        loadAbout();

        // Handles logging out of the system
        document.getElementById('logoutButton').addEventListener('click', async (event) => {
            event.preventDefault();

            const {isConfirmed} = await Swal.fire({
                title: 'You are Logging Out..',
                showCancelButton: true,
                confirmButtonText: 'Log Out',
                cancelButtonText: 'Cancel',
                icon: 'warning'
            });

            if (!isConfirmed) return;

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json'},
                    body: JSON.stringify({
                        action: 'logoutUser'
                    })
                });

                const data = await res.json();

                if (data.success) {
                    window.location.href = 'login.php';
                } else {
                    Swal.fire('Error', data.message || 'Something went wrong logging out.', 'error');
                }
            } catch(err) {
                console.error(err);
                Swal.fire('Error','Something went wrong.','error');
            }
        });

    </script>

</body>
</html>