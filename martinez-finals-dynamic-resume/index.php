<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$pdo = new PDO("mysql:host=localhost;dbname=resume_db;charset=utf8mb4", "root", "");

// Fetch About Section
$stmt = $pdo->prepare("SELECT * FROM about_section WHERE user_id = ?");
$stmt->execute([$user['user_id']]);
$about = $stmt->fetch();

// Fetch Certificate Section
$stmt = $pdo->prepare("SELECT * FROM certificate_section WHERE user_id = ? ORDER BY date_added DESC");
$stmt->execute([$user['user_id']]);
$certificates = $stmt->fetchAll();

// Fetch Education Section
$stmt = $pdo->prepare("SELECT * FROM education_section WHERE user_id = ? ORDER BY batch_year ASC");
$stmt->execute([$user['user_id']]);
$education = $stmt->fetchAll();

// Fetch Skill Section
$stmt = $pdo->prepare("SELECT * FROM skills_section WHERE user_id = ? ORDER BY category ASC, skill_name ASC");
$stmt->execute([$user['user_id']]);
$skills = $stmt->fetchAll();

// Group skills by their category
$groupedSkills = [];
foreach ($skills as $s) {
    $groupedSkills[$s['category']][] = $s['skill_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>This is, Mikka.</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#F2F2F2] font-serif min-h-screen flex flex-col pt-16">
    
    <!-- Navigation Bar -->
    <nav class="bg-[#441752] fixed w-full z-20 top-0 start-0 border-b border-default">
        <div class="max-w-screen-xl mx-auto p-4">

            <div class="flex items-center justify-center w-full space-x-10">
                <ul class="hidden md:flex md:space-x-6 font-medium">
                    <li>
                        <a href="#about" class="text-white py-2 px-8">About Me</a>
                        <a href="#education" class="text-white py-2 px-8">Education</a>
                    </li>
                </ul>

                <a href="index.php" class="flex items-center">
                    <img src="sample_images/logo.png" class="h-14 w-auto" alt="Website Logo">
                </a>

                <ul class="hidden md:flex md:space-x-6 font-medium">
                    <li>
                        <a href="#skills" class="text-white py-2 px-8">Skills</a>
                        <a href="#projects" class="text-white py-2 px-8">Projects</a>
                        <a href="#" id="logoutButton" class="text-white hover:text-[#9B7EBD] transition">Log Out</a> 
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <main class="flex-grow">

        <!-- Introduction -->
        <section id="intro" class="bg-gradient-to-b from-[#F9F9F9] to-[#E6D5F5] py-48 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-4">
                Hi! I'm <?php echo htmlspecialchars($user['first_name']); ?>
            </h1>
            <p class="text-xl md:text-xl text-gray-600 mb-4 pl-4">
                I am your aspiring <?= htmlspecialchars($about['job_title'] ?? 'Your job title here') ?>
            </p>
            <br>
            <a href="#about" class="bg-[#441752] text-sm text-white px-6 py-3 rounded hover:bg-[6E2B9C] transition">
                Get to Know Me!
            </a>
        </section>

        
        <!-- About Me -->
        <section id="about" class="bg-gradient-to-b from-[#F9F9F9] to-[#E6D5F5] py-24 ">
            <div class="max-w-screen-xl mx-auto px-14">

                <div class="flex flex-col md:flex-row items-start gap-3">

                    <!-- Profile Picture -->
                    <div class="flex flex-col items-center md:items-start md:w-1/3">
                        <img src="uploads/profile_images/<?= htmlspecialchars($about['profile_image'] ?? 'default.jpg') ?>" alt="profile" class="my-4 rounded-lg shadow-md w-64 h-64 md:w-80 md:h-80 object-cover">
                        <h1 class="mt-3 text-4xl md:text-3xl font-bold tracking-wide drop-shadow-lg"><?= htmlspecialchars($about['full_name'] ?? 'Enter your name in Manage About Section') ?></h1>
                        <p class="mt-1 text-md md:text-xl text-gray-700"> | <?= htmlspecialchars($about['job_title'] ?? 'Your job title here') ?></p>
                    </div>

                    <div class="md:w-2/3 space-y-6 text-black mt-4">

                        <!-- About Me and Manage Button -->
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-5xl font-extrabold text-[#441752]">
                                About Me
                            </h2>
                            <a href="manage_about.php" class="bg-[#441752] text-white mt-5 px-4 py-2 rounded-lg hover:bg-[#6b2b97] transition">
                                Manage
                            </a>
                        </div>

                        <hr class="border-b-2 border-[#441752]">
                        
                        <div class="flex gap-x-8 items-start"> 
                            <div>
                                <h2 class="text-lg font-bold text-center mb-2">Full Name:</h2>
                                <p class="text-lg leading-relaxed bg-white py-4 px-8 rounded-lg shadow-md tracking-wider"><?= htmlspecialchars($about['full_name'] ?? 'Enter your name in Manage About Section') ?></p>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-center mb-2">Age:</h2>
                                <p class="text-lg leading-relaxed bg-white py-4 px-6 rounded-lg shadow-md tracking-wider"><?= htmlspecialchars($about['age'] ?? '-') ?></p>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-center mb-2">Gender:</h2>
                                <p class="text-lg leading-relaxed bg-white py-4 px-6 rounded-lg shadow-md tracking-wider"><?= htmlspecialchars($about['gender'] ?? '-') ?></p>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-center mb-2">Status:</h2>
                                <p class="text-lg leading-relaxed bg-white py-4 px-6 rounded-lg shadow-md tracking-wider"><?= htmlspecialchars($about['status'] ?? '-') ?></p>
                            </div>
                        </div>
                    
                        <p class="text-md leading-relaxed bg-white p-6 rounded-lg shadow-md">
                           <?= nl2br(htmlspecialchars($about['description'] ?? 'Write your description in Manage About Section')) ?>
                        </p>

                        <!-- Socials -->
                        <h2 class="text-center text-sm">For professional inquiries or collaborations, <br> you can contact me through the following platforms:</h2>

                        <div class="max-w-screen-xl mx-auto">
                            <ul class="flex items-center justify-center gap-6">
                                <li>
                                    <a href="<?= htmlspecialchars($about['facebook_account'] ?? '#') ?>" target="_blank" class="transition hover:opacity-70">
                                        <img src="https://img.icons8.com/?size=48&id=118497&format=png" alt="Facebook" class="w-11 h-11">
                                    </a>
                                </li>

                                <li>
                                    <a href="<?= htmlspecialchars($about['github_account'] ?? '#') ?>" target="_blank" class="transition hover:opacity-70">
                                        <img src="https://cdn-icons-png.flaticon.com/128/2111/2111432.png" alt="GitHub" class="w-9 h-9">
                                    </a>
                                </li>

                                <li>
                                    <a href="<?= htmlspecialchars($about['linkedin_account'] ?? '#') ?>" target="_blank" class="transition hover:opacity-70">
                                        <img src="https://cdn-icons-png.flaticon.com/128/145/145807.png" alt="LinkedIn" class="w-9 h-9">
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Educational Attainment -->
        <section id="education" class="bg-gradient-to-b from-[#F9F9F9] to-[#E6D5F5] py-24">
            <div class="max-w-screen-2xl mx-auto px-24">

                <!-- Educational Attainment and Manage Button -->
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-center text-5xl font-extrabold text-[#441752] mt-8 mb-2">
                        Educational Attainment
                    </h2>

                    <a href="manage_education.php" class="bg-[#441752] text-white mt-5 px-4 py-2 rounded-lg hover:bg-[#6b2b97] transition">
                        Manage  
                    </a>
                </div>

                <hr class="border-b-2 border-[#441752] mx-auto mb-8">

                <div class="space-y-12 text-black mt-8 mx-auto text-center max-w-4xl">

                    <?php $pairlayout = array_chunk($education, 2); foreach ($pairlayout as $pair): ?>
                    
                        <div class="flex flex-col md:flex-row gap-8 justify-center items-start">

                            <?php foreach ($pair as $edu): ?>
                                <div class="flex flex-col items-center bg-white rounded-lg shadow-md p-6 w-full md:w-full">

                                    <p class="text-sm leading-relaxed tracking-widest mb-1 uppercase">
                                        <?= htmlspecialchars($edu['school_level']) ?>
                                    </p>

                                    <hr class="border-b-1 border-black w-full mb-4">

                                    <h2 class="text-xl font-bold text-center">
                                        <?= htmlspecialchars($edu['school_name']) ?>
                                    </h2>

                                    <p class="text-xs text-gray-600 leading-relaxed tracking-wide mb-4">
                                        <?= htmlspecialchars($edu['school_address']) ?>
                                    </p>

                                    <img src="uploads/education_images/<?= htmlspecialchars($edu['school_image'] ?? 'default.png') ?>">


                                    <p class="text-lg leading-relaxed tracking-wider">
                                        Batch <?= htmlspecialchars($edu['batch_year']) ?>
                                    </p>

                                    <p class="text-sm leading-relaxed tracking-wider">
                                        <?= htmlspecialchars($edu['awards_description'] ?: 'No awards listed') ?>
                                    </p>

                                </div>
                            <?php endforeach; ?>

                            <?php if (count($pair) === 1): ?>
                                <div class="w-full md:w-full"></div>
                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>
                </div>

                <!-- Certificates and Recognitions -->
                <section id="certificates" class="pt-2 w-full">

                    <!-- Certificates and Recognitions and Manage Button -->
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-5xl font-extrabold text-[#441752] mt-24 mb-2 text-center">
                            Certificates and Recognitions
                        </h2>

                        <a href="manage_certificates.php" class="bg-[#441752] text-white mt-24 px-4 py-2 rounded-lg hover:bg-[#6b2b97] transition">
                            Manage  
                        </a>
                    </div>
                        
                    <hr class="border-b-2 border-[#441752] mx-auto mb-8">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full md:px-8"> 

                        <?php foreach($certificates as $cert): ?>
                            <div class="flex flex-col items-center bg-white rounded-lg shadow-md p-6 flex-1 mx-2">
                                <img src="uploads/certificates/<?= htmlspecialchars($cert['certificate_image'] ?? 'default.jpg') ?>" class="w-auto h-auto object-cover rounded-md mb-4" alt="Certificate">
                                <hr class="border-b-1 border-black w-full mb-4">
                                <p class="text-sm leading-relaxed tracking-widest mb-1 text-center"><?= htmlspecialchars($cert['certificate_description'] ?? '') ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </section>
            </div>
        </section>


        <!-- Skills -->
        <section id="skills" class="py-24 bg-gradient-to-b from-[#F9F9F9] to-[#E6D5F5]">
            <div class="max-w-screen-xl mx-auto px-14">

                <div class="flex flex-col md:flex-row items-start gap-3">

                    <!-- Profile Picture -->
                    <div class="flex flex-col items-center md:items-start md:w-1/3">
                        <img src="uploads/profile_images/<?= htmlspecialchars($about['profile_image'] ?? 'default.jpg') ?>" 
                            class="my-4 rounded-lg shadow-md w-64 h-64 md:w-80 md:h-80 object-cover">

                        <h1 class="mt-3 text-4xl md:text-3xl font-bold tracking-wide drop-shadow-lg">
                            <?= htmlspecialchars($about['full_name'] ?? 'Your name') ?>
                        </h1>

                        <p class="mt-1 text-md md:text-xl text-gray-700">
                            | <?= htmlspecialchars($about['job_title'] ?? 'Your job title') ?>
                        </p>
                    </div>

                    <!-- List of Skills -->
                    <div class="md:w-2/3 space-y-6 text-black">

                        <!-- Skills and Manage Button -->
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-5xl font-extrabold text-[#441752] mt-8 mb-2">
                                Skills
                            </h2>

                            <a href="manage_skills.php" class="bg-[#441752] text-white mt-5 px-4 py-2 rounded-lg hover:bg-[#6b2b97] transition">
                                Manage  
                            </a>
                        </div>

                        <hr class="border-b-2 border-[#441752] mx-auto mb-8">

                        <?php foreach ($groupedSkills as $category => $skillList): ?>
                            <div>
                                <h2 class="text-lg font-bold text-left mb-2"><?= htmlspecialchars($category) ?>:</h2>

                                <ul class="bg-white py-4 px-6 rounded-lg shadow-md list-disc list-inside 
                                        grid grid-cols-1 md:grid-cols-2 gap-x-6">

                                    <?php foreach ($skillList as $skill): ?>
                                        <li class="text-md font-medium"><?= htmlspecialchars($skill) ?></li>
                                    <?php endforeach; ?>

                                </ul>
                            </div>
                        <?php endforeach; ?>

                    </div>

                </div>

            </div>
        </section>


        <!-- Projects -->
        <section id="projects" class="bg-gradient-to-b from-[#F9F9F9] to-[#E6D5F5] py-24">
            <div class="max-w-screen-2xl mx-auto px-8">

                <!-- Projects and Manage Button -->
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-5xl font-extrabold text-[#441752] mt-8 mb-2">
                        Projects
                    </h2>

                    <a href="manage_projects.php" class="bg-[#441752] text-white mt-5 px-4 py-2 rounded-lg hover:bg-[#6b2b97] transition">
                        Manage  
                    </a>
                </div>

                <hr class="border-b-2 border-[#441752] mx-auto">

                <p class="mt-2 mb-5 text-gray-700 text-sm text-center flex flex-col items-center">Here are some of my projects uploaded on GitHub. If you wish to browse more, you may do so by exploring my GitHub profile. 
                    <a href="<?= htmlspecialchars($about['github_account'] ?? '#') ?>" target="_blank" class="transition hover:opacity-70 mt-2">
                        <img src="https://cdn-icons-png.flaticon.com/128/2111/2111432.png" alt="GitHub" class="w-9 h-9">
                    </a>
                </p>
                
                <ul id="projectList" class="grid grid-cols-1 md:grid-cols-3 gap-6 list-none"></ul>

            </div>
        </section>

    </main>
   

    <!-- Footer -->
    <footer class="bg-[#441752] py-4">
        <div class="max-w-screen-xl mx-auto text-center">
            <p class="text-white text-sm">
                © This is, <?php echo htmlspecialchars($user['first_name']); ?>. All Rights Reserved.
            </p>
        </div>
    </footer>


    <script>
        $(document).ready(function () {
            loadProjects();

            function loadProjects() {
                $.get("api.php?action=getProjects", function (response) {

                    if (!response.success) return;

                    let html = "";
                    response.data.forEach(project => {
                        let img = project.project_image 
                            ? `uploads/projects/${project.project_image}`
                            : " ";

                        html += `
                        <li class="bg-white rounded-lg shadow-md p-6 border border-gray-300">
                            <h3 class="text-xl font-bold text-[#441752] mb-2">${project.project_title}</h3>
                            <p class="text-sm mb-4">${project.project_description}</p>
                            <a href="${project.project_link}" target="_blank"
                            class="text-sm font-medium text-blue-700 hover:underline">View Project →</a>
                        </li>`;
                    });

                    $("#projectList").html(html);
                });
            }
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