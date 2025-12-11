<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$pdo = new PDO("mysql:host=localhost;dbname=resume_db;charset=utf8mb4", "root", "");

$stmt = $pdo->prepare("SELECT * FROM skills_section WHERE user_id = ? ORDER BY category ASC");
$stmt->execute([$user['user_id']]);
$skills = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Manage Skills</title>
</head>

<body class="bg-[#D4BEE4] min-h-screen font-serif pt-16 p-6">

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


    <div class="bg-white shadow-md rounded-lg max-w-5xl mx-auto p-6 mt-12">
        <h1 class="text-center text-2xl font-semibold text-[#3B1E54] my-2">You are managing your Skills Section</h1>
        <hr class="border-b-1 border-[#441752] mb-4">

        <form id="addSkillForm" class="p-6">
            <input type="hidden" name="action" value="addSkill">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="font-bold">Category</label>
                    <input type="text" name="category" class="w-full border rounded px-3 py-2" placeholder="e.g. Programming Languages" required>
                </div>

                <div>
                    <label class="font-bold">Skill Name</label>
                    <input type="text" name="skill_name" class="w-full border rounded px-3 py-2" placeholder="e.g. PHP, JavaScript" required>
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white py-2 px-6 rounded font-bold w-auto">
                        Save
                    </button>
                </div>
            </div>
        </form>
    </div>


    <div class="bg-white shadow-md rounded-lg max-w-7xl mx-auto p-6 mt-12">
        <h2 class="text-[#441752] text-2xl font-bold mb-4">Your Skills</h2>
        <hr class="border-b-1 border-[#441752] mb-4">

        <div class="space-y-4">
            <?php foreach ($skills as $skill): ?>
                <div class="flex justify-between bg-gray-50 p-3 rounded border">
                    <div>
                        <p class="font-bold"><?= htmlspecialchars($skill['category']) ?></p>
                        <p><?= htmlspecialchars($skill['skill_name']) ?></p>
                    </div>

                    <button class="deleteSkill bg-red-600 text-white px-3 py-1 rounded" data-id="<?= $skill['skill_id'] ?>">
                        Delete
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>

        $("#addSkillForm").submit(function(e) {
            e.preventDefault();

            $.post("api.php", $(this).serialize(), function (res) {
                if (res.success) {
                    Swal.fire({
                        title: "Success",
                        text: res.message,
                        icon: "success"
                    }).then(() => {
                        window.location.href = "index.php#skills";
                    });

                } else {
                    Swal.fire({
                        title: "Error",
                        text: res.message,  
                        icon: "error"
                    });
                }
            }, "json");
        });


        $(".deleteSkill").click(function() {
            let id = $(this).data("id");

            Swal.fire({
                title: "Delete?",
                text: "This action cannot be undone.",
                icon: "warning",
                showCancelButton: true
            }).then(result => {
                if (result.isConfirmed) {
                    $.post("api.php", { action: "deleteSkill", skill_id: id }, function(res) {
                        Swal.fire("Deleted", res.message, "success")
                            window.location.reload();
                    }, 'json');
                }
            });
        });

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
