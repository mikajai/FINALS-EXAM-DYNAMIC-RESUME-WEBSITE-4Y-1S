<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Management</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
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


    <div class="bg-white shadow-md rounded-lg max-w-4xl mx-auto p-6 mt-12">
        <h1 class="text-center text-2xl font-semibold text-[#3B1E54] mb-4">You are managing your Projects Section</h1>
        <hr class="border-b-1 border-[#441752] mb-4">

        <form id="projectForm" enctype="multipart/form-data" class="p-4">

            <input type="hidden" name="project_id" id="project_id">
            <input type="hidden" name="action" id="action" value="createProject">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="font-bold">Project Title:</label>
                    <input type="text" name="project_title" id="project_title"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="font-bold">Project Link:</label>
                    <input type="text" name="project_link" id="project_link"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="md:col-span-2">
                    <label class="font-bold">Description:</label>
                    <textarea name="project_description" id="project_description"
                            class="w-full border rounded px-3 py-2 h-24"></textarea>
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
        <h2 class="text-[#441752] text-2xl font-bold mb-4">Your Projects</h2>
        <hr class="border-b-1 border-[#441752] mb-4">

        <div id="projectList" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>
    </div>


    <script>
    $(document).ready(function () {
        loadProjects();

        function loadProjects() {
            $.get("api.php?action=getProjects", function (res) {
                if (!res.success) return;

                let html = "";

                res.data.forEach(p => {

                    let img = p.project_image
                        ? `uploads/projects/${p.project_image}`
                        : "https://via.placeholder.com/300x200?text=No+Image";

                    html += `
                    <div class="bg-[#F9F8F6] rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-bold">${p.project_title}</h3>
                        <p class="text-sm mt-1">${p.project_description}</p>

                        <a href="${p.project_link}" target="_blank"
                        class="text-blue-700 hover:underline text-sm">View →</a>

                        <div class="flex justify-end space-x-2 mt-4">
                            <button onclick="editProject(${p.project_id})"
                                class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white px-3 py-1 rounded">Edit</button>

                            <button onclick="deleteProject(${p.project_id})"
                                class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white px-3 py-1 rounded">Delete</button>
                        </div>
                    </div>`;
                });

                $("#projectList").html(html);
            });
        }


        $("#projectForm").submit(function (e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "api.php",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json", // optional but recommended
                success: function (res) {

                    if (res.success) {
                        Swal.fire({
                            title: "Success",
                            text: res.message,
                            icon: "success"
                        }).then(() => {
                            window.location.href = "index.php#projects";
                        });

                        $("#projectForm")[0].reset();
                        $("#project_id").val("");
                        loadProjects();
                    } else {
                        Swal.fire("Error", res.message, "error");
                    }

                },
                error: function (xhr) {
                    Swal.fire("Error", "AJAX request failed", "error");
                    console.error(xhr.responseText);
                }
            });
        });


    });


    function editProject(id) {
        $.get("api.php?action=getProjects", function (res) {

            let proj = res.data.find(x => x.project_id == id);
            if (!proj) return;

            $("#project_id").val(proj.project_id);
            $("#project_title").val(proj.project_title);
            $("#project_description").val(proj.project_description);
            $("#project_link").val(proj.project_link);

            Swal.fire("Loaded!", "Now you can edit the project above.", "info");
        });
    }


    function deleteProject(id) {
        Swal.fire({
            title: "Delete this project?",
            icon: "warning",
            showCancelButton: true
        }).then(v => {
            if (v.isConfirmed) {
                $.post("api.php", { action: "deleteProject", project_id: id }, function (res) {
                    Swal.fire("Deleted!", res.message, "success")
                        .then(() => location.reload());
                });
            }
        });
    }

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
