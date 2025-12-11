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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Education</title>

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


    <div class="bg-white shadow-md rounded-lg max-w-5xl mx-auto p-6 mt-12">
        <h1 class="text-center text-2xl font-semibold text-[#3B1E54] my-2">You are managing your Education Section</h1>
        <hr class="border-b-1 border-[#441752] mb-4">
        
        <form id="educationForm" enctype="multipart/form-data" class="p-6">
            <input type="hidden" id="education_id" name="education_id">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="font-bold">School Level:</label>
                    <select name="school_level" id="school_level" required
                            class="w-full border rounded px-3 py-2">
                        <option value="">Select Level</option>
                        <option>Elementary</option>
                        <option>Junior High School</option>
                        <option>Senior High School</option>
                        <option>College</option>
                    </select>
                </div>

                <div>
                    <label class="font-bold">School Name:</label>
                    <input type="text" id="school_name" name="school_name"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="font-bold">School Address:</label>
                    <input type="text" id="school_address" name="school_address"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="font-bold">Batch Year:</label>
                    <input type="text" id="batch_year" name="batch_year"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="md:col-span-2">
                    <label class="font-bold">Awards:</label>
                    <textarea id="awards_description" name="awards_description"
                              class="w-full border rounded px-3 py-2 h-24"></textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="font-bold">School Logo:</label>
                    <input type="file" id="school_image" name="school_image"
                           class="w-full border rounded px-3 py-2">
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit"
                        class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white py-2 px-6 rounded font-bold w-auto">
                        Save
                    </button>
                </div>
            </div>
        </form>
    </div>


    <div class="bg-white shadow-md rounded-lg max-w-7xl mx-auto p-6 mt-12">
        <h2 class="text-[#441752] text-2xl font-bold mb-4">Your Education</h2>
        <hr class="border-b-1 border-[#441752] mb-4">

        <div id="educationList" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>
    </div>


    <script>

        $(document).ready(function () {

            loadEducation();

            function loadEducation() {
                $.get("api.php?action=getEducation", function (response) {
                    if (!response.success) return;

                    let html = "";
                    response.data.forEach(item => {

                        let imgSrc = item.school_image 
                            ? `uploads/education_images/${item.school_image}` 
                            : ' ';

                        html += `
                            <div class="flex flex-col items-center bg-white rounded-lg shadow-md p-6 w-full md:w-full">
                                <h3 class="text-sm leading-relaxed tracking-widest mb-1">${item.school_level}</h3>
                                <hr class="border-b-1 border-black w-full mb-4">
                                <p class="text-xl font-bold text-center">${item.school_name}</p>
                                <p class="text-xs text-gray-600 leading-relaxed tracking-wide mb-4">${item.school_address}</p>
                                <img src="${imgSrc}" class="w-32 h-32 object-cover rounded-md mb-4">
                                <p class="text-sm leading-relaxed tracking-wider">Batch ${item.batch_year}</p>
                                <p class="text-sm leading-relaxed tracking-wider">${item.awards_description}</p>

                                <div class="flex justify-end space-x-2 mt-4">
                                    <button onclick="editEducation(${item.education_id})"
                                        class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white px-2 py-1 rounded">Edit</button>

                                    <button onclick="deleteEducation(${item.education_id})"
                                        class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white px-2 py-1 rounded">Delete</button>
                                </div>
                            </div>
                        `;

                    });

                    $("#educationList").html(html);
                });
            }


            $("#educationForm").submit(function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                formData.append("action", "createEducation");

                $.ajax({
                    url: "api.php",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (res) {

                        if (res.success) {
                            Swal.fire("Success!", res.message, "success").then(() => {
                                window.location.href = 'index.php#education';
                            });
                            $("#educationForm")[0].reset();
                            $("#education_id").val("");
                            loadEducation();
                        } else {
                            Swal.fire("Error", res.message, "error");
                        }
                    }
                });

            });
        });


        function editEducation(id) {
            $.get("api.php?action=getEducation", function (res) {
                let item = res.data.find(i => i.education_id == id);
                if (!item) return;

                $("#education_id").val(item.education_id);
                $("#school_level").val(item.school_level);
                $("#school_name").val(item.school_name);
                $("#school_address").val(item.school_address);
                $("#batch_year").val(item.batch_year);
                $("#awards_description").val(item.awards_description);

                Swal.fire("Loaded!", "You can now edit the data.", "info");
            });
        }


        function deleteEducation(id) {
            Swal.fire({
                title: "Delete?",
                text: "This cannot be undone.",
                icon: "warning",
                showCancelButton: true
            }).then(result => {
                if (result.isConfirmed) {
                    $.post("api.php", {
                        action: "deleteEducation",
                        education_id: id
                    }, function (res) {
                        Swal.fire("Deleted!", res.message, "success");
                        location.reload();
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
