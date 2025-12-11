<?php
header('Content-Type: application/json');
session_start();

// Setup PDO connection
$dsn = 'mysql:host=localhost;dbname=resume_db;charset=utf8mb4';
$username = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

$user_id = $_SESSION['user']['user_id'] ?? null;

// Handles both JSON input and POST form-data
$input = json_decode(file_get_contents('php://input'), true);
$action = $_POST['action'] ?? $_GET['action'] ?? ($input['action'] ?? '');

// Image Upload Directories
$profileDir = "uploads/profile_images/";
$certDir = "uploads/certificates/";
$educationDir = "uploads/education_images/";

if (!is_dir($profileDir)) mkdir($profileDir, 0777, true);
if (!is_dir($certDir)) mkdir($certDir, 0777, true);
if (!is_dir($educationDir)) mkdir($educationDir, 0777, true);


switch ($action) {

    // Handles logging into the system
    case 'loginUser':
        $username = trim($input['username'] ?? '');
        $password = trim($input['password'] ?? '');

        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }

        $stmt = $pdo->prepare('SELECT * FROM user_accounts WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
            exit;
        }

        $_SESSION['user'] = [
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name']
        ];

        echo json_encode(['success' => true, 'message' => "Welcome, {$user['first_name']}!"]);
        exit;


    // Handles registering into the system
    case 'registerUser':
        $first_name = trim($input['first_name'] ?? '');
        $last_name = trim($input['last_name'] ?? '');
        $username = trim($input['username'] ?? '');
        $password = trim($input['password'] ?? '');

        if (!$first_name || !$last_name || !$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'All fields are required.']);
            exit;
        }

        $stmt = $pdo->prepare('SELECT user_id FROM user_accounts WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Username already exists.']);
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO user_accounts(first_name, last_name, username, password) VALUES (?, ?, ?, ?)');
        $success = $stmt->execute([$first_name, $last_name, $username, $hashed_password]);

        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Your account has been successfully created.' : 'Registration failed'
        ]);
        exit;


    // Handles creating and updating details under about section
    case 'updateAbout':
        $user_id = $_SESSION['user']['user_id'];
        $full_name = $_POST['full_name'] ?? '';
        $job_title = $_POST['job_title'] ?? '';
        $age = $_POST['age'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $status = $_POST['status'] ?? '';
        $description = $_POST['description'] ?? '';
        $facebook = $_POST['facebook'] ?? '';
        $github = $_POST['github'] ?? '';
        $linkedin = $_POST['linkedin'] ?? '';

        // For uploading a profile picture
        $profile_image = null;

        if (!empty($_FILES['profile_image']['name'])) {
            $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
            $newName = "profile_" . time() . "." . $ext;
            $targetPath = $profileDir . $newName;  // <-- fixed

            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {
                $profile_image = $newName;
            }
        }
        
        // Checks if the About Section exists
        $stmt = $pdo->prepare("SELECT about_id FROM about_section WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $exists = $stmt->fetch();

        if ($exists) {

            // Handles updating the details in About Section
            if ($profile_image) {
                $sql = "UPDATE about_section 
                        SET full_name = ?, job_title = ?, age = ?, gender = ?, status = ?, description = ?, 
                            facebook_account = ?, github_account = ?, linkedin_account = ?, profile_image = ? 
                        WHERE user_id = ?";
                $params = [$full_name, $job_title, $age, $gender, $status, $description,
                           $facebook, $github, $linkedin, $profile_image, $user_id];
            } else {
                $sql = "UPDATE about_section 
                        SET full_name = ?, job_title = ?, age = ?, gender = ?, status = ?, description = ?, 
                            facebook_account = ?, github_account = ?, linkedin_account = ? 
                        WHERE user_id = ?";
                $params = [$full_name, $job_title, $age, $gender, $status, $description, $facebook, $github, $linkedin, $user_id];
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            echo json_encode(['success' => true, 'message' => 'About section updated successfully.']);

        } else {

            // Handles creating details in About Section
            $stmt = $pdo->prepare("INSERT INTO about_section 
                (user_id, full_name, job_title, age, gender, status, description, facebook_account, github_account, linkedin_account, profile_image)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $full_name, $job_title, $age, $gender, $status, $description, $facebook, $github, $linkedin, $profile_image]);
            echo json_encode(['success' => true, 'message' => 'About section created successfully.']);
        }
        exit;


    // Handles getting the About details
    case 'getAbout':

        $stmt = $pdo->prepare("SELECT * FROM about_section WHERE user_id = ?");
        $stmt->execute([$_SESSION['user']['user_id']]);
        $about = $stmt->fetch();

        echo json_encode(['success' => true, 'data' => $about ?? null]);
        exit;


    // Handles getting all the certificates 
    case 'getCertificates':

        $stmt = $pdo->prepare("SELECT * FROM certificate_section WHERE user_id = ? ORDER BY date_added DESC");
        $stmt->execute([$user_id]);
        $certificates = $stmt->fetchAll();

        echo json_encode(['success' => true, 'data' => $certificates]);
        exit;


    // Handles saving/creating certificates 
    case 'createCertificate':

        $cert_id = intval($_POST['certificate_id'] ?? 0);
        $description = $_POST['certificate_description'] ?? '';
        $filename = null;

        // Handles uploading an image for certificate
        if (!empty($_FILES['certificate_image']['name'])) {
            $allowed = ['jpg','jpeg','png','webp'];
            $file = $_FILES['certificate_image'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                echo json_encode(['success'=>false,'message'=>'Invalid certificate image type']);
                exit;
            }

            $filename = uniqid('cert_') . '.' . $ext;
            move_uploaded_file($file['tmp_name'], $certDir . $filename);
        }


        if ($cert_id) {

            // Updating certificate info
            $stmt = $pdo->prepare("SELECT certificate_image FROM certificate_section WHERE certificate_id = ? AND user_id = ?");
            $stmt->execute([$cert_id, $user_id]);
            $old = $stmt->fetch();

            if ($filename && !empty($old['certificate_image']) && file_exists($certDir . $old['certificate_image'])) {
                unlink($certDir . $old['certificate_image']);
            }

            if ($filename) {
                $stmt = $pdo->prepare("UPDATE certificate_section 
                    SET certificate_description = ?, certificate_image = ? 
                    WHERE certificate_id = ? AND user_id = ?");
                $success = $stmt->execute([$description, $filename, $cert_id, $user_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE certificate_section 
                    SET certificate_description = ? 
                    WHERE certificate_id = ? AND user_id = ?");
                $success = $stmt->execute([$description, $cert_id, $user_id]);
            }

            echo json_encode(['success' => $success, 'message' => 'Certificate updated']);
        } 
        else {
            
            // Create a certificate info
            $stmt = $pdo->prepare("INSERT INTO certificate_section 
                (user_id, certificate_description, certificate_image)
                VALUES (?, ?, ?)");
            $success = $stmt->execute([$user_id, $description, $filename]);

            echo json_encode(['success' => $success, 'message' => 'Certificate added']);
        }
        exit;

    // Handles deleting a certificate
    case 'deleteCertificate':

        $id = intval($_POST['id'] ?? 0);

        $stmt = $pdo->prepare("SELECT certificate_image FROM certificate_section WHERE certificate_id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        $cert = $stmt->fetch();

        if (!empty($cert['certificate_image']) && file_exists($certDir . $cert['certificate_image'])) {
            unlink($certDir . $cert['certificate_image']);
        }

        $stmt = $pdo->prepare("DELETE FROM certificate_section WHERE certificate_id = ? AND user_id = ?");
        $success = $stmt->execute([$id, $user_id]);

        echo json_encode(['success' => $success, 'message' => 'Certificate deleted']);
        exit;



    // Handles getting education/school details
    case 'getEducation':

        $stmt = $pdo->prepare("SELECT * FROM education_section WHERE user_id = ? ORDER BY education_id ASC");
        $stmt->execute([$user_id]);
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;

    // Handles creating educational background
    case 'createEducation':

        $educ_id = $_POST['education_id'] ?? null;
        $schoolLevel = $_POST['school_level'] ?? '';
        $schoolName = $_POST['school_name'] ?? '';
        $schoolAddress = $_POST['school_address'] ?? '';
        $batchYear = $_POST['batch_year'] ?? '';
        $awards = $_POST['awards_description'] ?? '';

        $filename = null;

        // Handles uploading image for school logo
        if (!empty($_FILES['school_image']['name'])) {
            $ext = pathinfo($_FILES['school_image']['name'], PATHINFO_EXTENSION);
            $filename = time() . '_' . rand(1000, 9999) . '.' . $ext;
            move_uploaded_file($_FILES['school_image']['tmp_name'], $educationDir . $filename);
        }

        // Inserting educational background
        if (!$educ_id) {
            $stmt = $pdo->prepare("INSERT INTO education_section 
                (user_id, school_level, school_name, school_address, school_image, batch_year, awards_description)
                VALUES (?, ?, ?, ?, ?, ?, ?)");

            $stmt->execute([
                $user_id, $schoolLevel, $schoolName, $schoolAddress,
                $filename, $batchYear, $awards
            ]);

            echo json_encode(['success' => true, 'message' => 'Education added successfully']);
            exit;
        }

        // Handles updating educational background
        if ($filename) {
            $stmt = $pdo->prepare("UPDATE education_section 
                SET school_level=?, school_name=?, school_address=?, school_image=?, batch_year=?, awards_description=?
                WHERE education_id=? AND user_id=?");

            $stmt->execute([
                $schoolLevel, $schoolName, $schoolAddress, $filename,
                $batchYear, $awards, $educ_id, $user_id
            ]);
        } else {
            $stmt = $pdo->prepare("UPDATE education_section 
                SET school_level=?, school_name=?, school_address=?, batch_year=?, awards_description=?
                WHERE education_id=? AND user_id=?");

            $stmt->execute([
                $schoolLevel, $schoolName, $schoolAddress,
                $batchYear, $awards, $educ_id, $user_id
            ]);
        }

        echo json_encode(['success' => true, 'message' => 'Education updated successfully']);
        exit;


    // Handles deleting educational background detail
    case 'deleteEducation':
        $educ_id = $_POST['education_id'] ?? null;

        if (!$educ_id) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit;
        }

        // Deletes image file
        $stmt = $pdo->prepare("SELECT school_image FROM education_section WHERE education_id = ? AND user_id = ?");
        $stmt->execute([$educ_id, $user_id]);
        $old = $stmt->fetch();

        // Deletes old image
        if (!empty($old['school_image']) && file_exists($educationDir . $old['school_image'])) {
            unlink($educationDir . $old['school_image']);
        }

        $stmt = $pdo->prepare("DELETE FROM education_section WHERE education_id = ? AND user_id = ?");
        $stmt->execute([$educ_id, $user_id]);

        echo json_encode(['success' => true, 'message' => 'Education entry deleted']);
        exit;


    // Handles creating new skill
    case "addSkill":

        $category = $_POST['category'];
        $skill = $_POST['skill_name'];

        $stmt = $pdo->prepare("INSERT INTO skills_section (user_id, category, skill_name) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $category, $skill]);

        echo json_encode(['success' => true, 'message' => 'Skill added']);
        exit;


    // Handles deleting skill
    case "deleteSkill":
        $id = $_POST['skill_id'];

        $stmt = $pdo->prepare("DELETE FROM skills_section WHERE skill_id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);

        echo json_encode(['success' => true, 'message' => 'Skill deleted']);
        exit;


    // Handles getting all projects
    case 'getProjects':

        $stmt = $pdo->prepare("SELECT * FROM project_section WHERE user_id = ? ORDER BY project_id ASC");
        $stmt->execute([$user_id]);

        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;


    // Handles creating a project
    case 'createProject':

        $project_id = $_POST['project_id'] ?? null;
        $title = $_POST['project_title'] ?? '';
        $description = $_POST['project_description'] ?? '';
        $link = $_POST['project_link'] ?? '';

        if (!$title) {
            echo json_encode(['success' => false, 'message' => 'Project title is required.']);
            exit;
        }

        if (!$project_id) {
            $stmt = $pdo->prepare("INSERT INTO project_section 
                (user_id, project_title, project_description, project_link)
                VALUES (?, ?, ?, ?)");

            $stmt->execute([$user_id, $title, $description, $link]);

            echo json_encode(['success' => true, 'message' => 'Project added successfully']);
            exit;
        }

        // Handles updating a project
        $stmt = $pdo->prepare("UPDATE project_section 
            SET project_title=?, project_description=?, project_link=? 
            WHERE project_id=? AND user_id=?");

        $stmt->execute([$title, $description, $link, $project_id, $user_id]);

        echo json_encode(['success' => true, 'message' => 'Project updated successfully']);
        exit;


    // Handles deleting a project
    case 'deleteProject':
        $project_id = $_POST['project_id'] ?? null;

        if (!$project_id) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM project_section WHERE project_id = ? AND user_id = ?");
        $stmt->execute([$project_id, $user_id]);

        echo json_encode(['success' => true, 'message' => 'Project deleted successfully']);
        exit;


    // Handles logging out of the system
    case 'logoutUser':
        session_unset();
        session_destroy();
        echo json_encode(['success' => true]);
        exit;


    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        exit;
}
?>
