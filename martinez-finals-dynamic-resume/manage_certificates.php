<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificates Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        <h2 class="text-center text-2xl font-semibold text-[#3B1E54] my-2">You are managing your Certificates Section</h2>
        <hr class="border-b-1 border-[#441752] mb-4">

        <form id="certificateForm" enctype="multipart/form-data" class="p-6">
            <div class="mb-4">
                <label class="font-bold">Certificate Image:</label>
                <input type="file" id="certificate_image" accept="image/*" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="font-bold">Certificate Description:</label>
                <textarea id="certificate_description" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <input type="hidden" id="certificate_id">
            <button type="submit" class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-bold py-2 px-4 rounded">Save</button>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg max-w-7xl mx-auto p-6 mt-12">
        <h2 class="text-[#441752] text-2xl font-bold mb-4">Your Certificates</h2>
        <hr class="border-b-1 border-[#441752] mb-4">
        <div id="certificateList" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>
    </div>

    <script>
    const uploadDir = 'uploads/certificates/';

    function loadCertificates() {
        $.get('api.php?action=getCertificates', data => {
            if (data.success) {
                const list = $('#certificateList').empty();
                (data.data || []).forEach(cert => {
                    list.append(`
                        <div class="bg-[#F9F8F6] p-4 rounded shadow-md relative">
                            <img src="${uploadDir}${cert.certificate_image}" class="w-auto h-auto object-cover rounded-md mb-4">
                            <hr class="border-b-1 border-[#441752] mt-4 mb-4">
                            <p class="text-sm leading-relaxed tracking-widest mb-2 text-center">${cert.certificate_description}</p>
                            
                            <div class="flex justify-end space-x-2 mt-4">
                                <button class="editBtn bg-[#9B7EBD] hover:bg-[#3B1E54] text-white px-2 py-1 rounded" data-id="${cert.certificate_id}">
                                    Edit
                                </button>
                                <button class="deleteBtn bg-[#9B7EBD] hover:bg-[#3B1E54] text-white px-2 py-1 rounded" data-id="${cert.certificate_id}">
                                    Delete
                                </button>
                            </div>
                        </div>
                    `);
                });
            }
        }, 'json');
    }

    $('#certificateForm').on('submit', function(e){
        e.preventDefault();
        const formData = new FormData();
        formData.append('action', 'createCertificate');
        formData.append('certificate_id', $('#certificate_id').val());
        formData.append('certificate_description', $('#certificate_description').val());
        const file = $('#certificate_image')[0].files[0];
        if (file) formData.append('certificate_image', file);

       $.ajax({
            url: 'api.php',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(data){
                
                if (data.success) {
                    Swal.fire('Success', data.message, 'success').then(() => {
                        window.location.href = 'index.php#certificates';
                    });
                    $('#certificateForm')[0].reset();
                    $('#certificate_id').val('');
                    loadCertificates();

                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            }
        });

    });

    $(document).on('click', '.editBtn', function(){
        const id = $(this).data('id');
        $.get('api.php?action=getCertificate&id=' + id, data=>{
            if(data.success && data.data){
                const cert = data.data;
                $('#certificate_id').val(cert.certificate_id);
                $('#certificate_description').val(cert.certificate_description);

                Swal.fire("Loaded!", "Now you can edit the project above.", "info");
            }
        });
    });

    $(document).on('click', '.deleteBtn', function(){
        const id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then((result)=>{
            if(result.isConfirmed){
                $.post('api.php', {action:'deleteCertificate', id:id}, function(data){
                    if(data.success){
                        Swal.fire('Deleted!', data.message, 'success');
                        loadCertificates();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                }, 'json');
            }
        });
    });

    loadCertificates();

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
