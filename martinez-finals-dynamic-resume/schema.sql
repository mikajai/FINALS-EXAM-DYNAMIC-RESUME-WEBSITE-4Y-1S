CREATE TABLE user_accounts (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE about_section (
    about_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(255),
    profile_image VARCHAR(255) NULL,
    job_title VARCHAR(255),
    age INT,
    gender VARCHAR(50),
    status ENUM('Single', 'Married') DEFAULT 'Single',
    description TEXT,
    facebook_account TEXT,
    github_account TEXT,
    linkedin_account TEXT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE education_section (
    education_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    school_level VARCHAR(255),
    school_name VARCHAR(255),
    school_address VARCHAR(255),
    school_image VARCHAR(255) NULL,
    batch_year VARCHAR(50),
    awards_description TEXT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE certificate_section (
    certificate_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    certificate_image VARCHAR(255) NULL,
    certificate_description TEXT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE skills_section (
    skill_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category VARCHAR(255) NOT NULL,
    skill_name VARCHAR(255) NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE project_section (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_title VARCHAR(255) NOT NULL,
    project_description TEXT,
    project_link VARCHAR(500),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
