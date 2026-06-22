<?php
require_once __DIR__ . '/../config/database.php';

echo "Initializing Database...\n";

try {
    // Connect without dbname to create the database
    $pdo = getDbConnection(false);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS internhub");
    $pdo->exec("USE internhub");

    echo "Database created/selected.\n";

    // Drop tables if they exist to start fresh
    $pdo->exec("DROP TABLE IF EXISTS applications");
    $pdo->exec("DROP TABLE IF EXISTS internships");
    $pdo->exec("DROP TABLE IF EXISTS companies");
    $pdo->exec("DROP TABLE IF EXISTS students");
    $pdo->exec("DROP TABLE IF EXISTS users");

    // 1. Create Users Table
    $pdo->exec("
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(50) NOT NULL,
            role_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            avatar VARCHAR(255)
        )
    ");

    // 2. Create Students Table (id matches role_id in users)
    $pdo->exec("
        CREATE TABLE students (
            id INT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            phone VARCHAR(50),
            college VARCHAR(255),
            department VARCHAR(255),
            year VARCHAR(50),
            cgpa DECIMAL(3,2),
            skills JSON,
            resume VARCHAR(255),
            bio TEXT,
            linkedin VARCHAR(255),
            github VARCHAR(255),
            portfolio VARCHAR(255),
            faculty_id INT,
            joined_date DATE,
            status VARCHAR(50)
        )
    ");

    // 3. Create Companies Table
    $pdo->exec("
        CREATE TABLE companies (
            id INT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            industry VARCHAR(255),
            size VARCHAR(50),
            founded INT,
            website VARCHAR(255),
            location VARCHAR(255),
            description TEXT,
            contact_person VARCHAR(255),
            contact_phone VARCHAR(50),
            linkedin VARCHAR(255),
            verified BOOLEAN DEFAULT 0,
            status VARCHAR(50),
            joined_date DATE,
            total_internships INT DEFAULT 0,
            total_hired INT DEFAULT 0
        )
    ");

    // 4. Create Internships Table
    $pdo->exec("
        CREATE TABLE internships (
            id INT PRIMARY KEY,
            company_id INT,
            title VARCHAR(255) NOT NULL,
            location VARCHAR(255),
            type VARCHAR(50),
            duration VARCHAR(50),
            stipend INT,
            stipend_type VARCHAR(50),
            category VARCHAR(100),
            skills JSON,
            description TEXT,
            requirements TEXT,
            openings INT,
            applications_count INT DEFAULT 0,
            status VARCHAR(50),
            deadline DATE,
            posted_date DATE,
            perks JSON,
            FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
        )
    ");

    // 5. Create Applications Table
    $pdo->exec("
        CREATE TABLE applications (
            id INT PRIMARY KEY,
            student_id INT,
            internship_id INT,
            status VARCHAR(50),
            faculty_status VARCHAR(50),
            applied_date DATE,
            cover_letter TEXT,
            resume VARCHAR(255),
            company_notes TEXT,
            faculty_notes TEXT,
            interview_date DATE,
            offer_date DATE,
            start_date DATE,
            end_date DATE,
            progress INT DEFAULT 0,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
            FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
        )
    ");

    echo "Tables created successfully.\n";

    // Load mock data
    require_once __DIR__ . '/../data/students.php';
    require_once __DIR__ . '/../data/companies.php';
    require_once __DIR__ . '/../data/internships.php';
    require_once __DIR__ . '/../data/applications.php';

    // Insert Users
    $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role, role_id, name, avatar) VALUES (?, ?, ?, ?, ?, ?)");

    // Insert Students
    $stmtStudent = $pdo->prepare("INSERT INTO students (id, name, phone, college, department, year, cgpa, skills, resume, bio, linkedin, github, portfolio, faculty_id, joined_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    function getMockStudents()
    {
        return [
            ['id' => 1, 'name' => 'Arjun Sharma', 'email' => 'arjun.sharma@college.edu', 'password' => '123456', 'role' => 'student', 'avatar' => null, 'phone' => '1234567890', 'college' => 'Engineering College', 'department' => 'CS', 'year' => '3rd', 'cgpa' => 8.5, 'skills' => ['React'], 'resume' => '/assets/uploads/arjun_resume.pdf', 'bio' => 'Frontend Dev', 'linkedin' => '', 'github' => '', 'portfolio' => '', 'faculty_id' => 1, 'joined_date' => '2024-01-01', 'status' => 'active'],
            ['id' => 2, 'name' => 'Priya', 'email' => 'priya@college.edu', 'password' => '123456', 'role' => 'student', 'avatar' => null, 'phone' => '1234567890', 'college' => 'Engineering College', 'department' => 'CS', 'year' => '3rd', 'cgpa' => 8.5, 'skills' => ['ML'], 'resume' => '/assets/uploads/priya_resume.pdf', 'bio' => 'ML Dev', 'linkedin' => '', 'github' => '', 'portfolio' => '', 'faculty_id' => 1, 'joined_date' => '2024-01-01', 'status' => 'active'],
            ['id' => 3, 'name' => 'Rohit', 'email' => 'rohit@college.edu', 'password' => '123456', 'role' => 'student', 'avatar' => null, 'phone' => '1234567890', 'college' => 'Engineering College', 'department' => 'CS', 'year' => '3rd', 'cgpa' => 8.5, 'skills' => ['Android'], 'resume' => '/assets/uploads/rohit_resume.pdf', 'bio' => 'Android Dev', 'linkedin' => '', 'github' => '', 'portfolio' => '', 'faculty_id' => 1, 'joined_date' => '2024-01-01', 'status' => 'active'],
            ['id' => 4, 'name' => 'Anjali', 'email' => 'anjali@college.edu', 'password' => '123456', 'role' => 'student', 'avatar' => null, 'phone' => '1234567890', 'college' => 'Engineering College', 'department' => 'CS', 'year' => '3rd', 'cgpa' => 8.5, 'skills' => ['Design'], 'resume' => '/assets/uploads/anjali_resume.pdf', 'bio' => 'Designer', 'linkedin' => '', 'github' => '', 'portfolio' => '', 'faculty_id' => 1, 'joined_date' => '2024-01-01', 'status' => 'active'],
            ['id' => 5, 'name' => 'Karan', 'email' => 'karan@college.edu', 'password' => '123456', 'role' => 'student', 'avatar' => null, 'phone' => '1234567890', 'college' => 'Engineering College', 'department' => 'CS', 'year' => '3rd', 'cgpa' => 8.5, 'skills' => ['Security'], 'resume' => '/assets/uploads/karan_resume.pdf', 'bio' => 'Security Analyst', 'linkedin' => '', 'github' => '', 'portfolio' => '', 'faculty_id' => 1, 'joined_date' => '2024-01-01', 'status' => 'active'],
            ['id' => 6, 'name' => 'Sneha', 'email' => 'sneha@college.edu', 'password' => '123456', 'role' => 'student', 'avatar' => null, 'phone' => '1234567890', 'college' => 'Engineering College', 'department' => 'CS', 'year' => '3rd', 'cgpa' => 8.5, 'skills' => ['Marketing'], 'resume' => '/assets/uploads/sneha_resume.pdf', 'bio' => 'Marketer', 'linkedin' => '', 'github' => '', 'portfolio' => '', 'faculty_id' => 1, 'joined_date' => '2024-01-01', 'status' => 'active']
        ];
    }
    foreach (getMockStudents() as $student) {
        $stmtUser->execute([
            $student['email'],
            $student['password'],
            $student['role'],
            $student['id'],
            $student['name'],
            $student['avatar']
        ]);

        $stmtStudent->execute([
            $student['id'],
            $student['name'],
            $student['phone'],
            $student['college'],
            $student['department'],
            $student['year'],
            $student['cgpa'],
            json_encode($student['skills']),
            $student['resume'],
            $student['bio'],
            $student['linkedin'],
            $student['github'],
            $student['portfolio'],
            $student['faculty_id'],
            $student['joined_date'],
            $student['status']
        ]);
    }

    // Insert Companies
    $stmtCompany = $pdo->prepare("INSERT INTO companies (id, name, industry, size, founded, website, location, description, contact_person, contact_phone, linkedin, verified, status, joined_date, total_internships, total_hired) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach (getAllCompanies() as $company) {
        $stmtUser->execute([
            $company['email'],
            $company['password'],
            $company['role'],
            $company['id'],
            $company['name'],
            $company['logo']
        ]);

        $stmtCompany->execute([
            $company['id'],
            $company['name'],
            $company['industry'],
            $company['size'],
            $company['founded'],
            $company['website'],
            $company['location'],
            $company['description'],
            $company['contact_person'],
            $company['contact_phone'],
            $company['linkedin'],
            $company['verified'] ? 1 : 0,
            $company['status'],
            $company['joined_date'],
            $company['total_internships'],
            $company['total_hired']
        ]);
    }

    // Insert Faculty and Admin Demo Users (since they don't have tables yet)
    $stmtUser->execute(['prof.mehta@college.edu', 'faculty123', 'faculty', 1, 'Prof. Anil Mehta', null]);
    $stmtUser->execute(['prof.sharma@college.edu', 'faculty123', 'faculty', 2, 'Prof. Rakesh Sharma', null]);
    $stmtUser->execute(['admin@internhub.edu', 'admin123', 'admin', 1, 'System Admin', null]);

    // Update the passwords for students and companies demo accounts as well, since they were hashed but the login script uses plain text demo accounts. 
    // We will set them to the known plain text from the demo login form so the user can log in.
    $pdo->exec("UPDATE users SET password = 'student123' WHERE email = 'arjun.sharma@college.edu'");
    $pdo->exec("UPDATE users SET password = 'company123' WHERE email = 'hr@technova.com'");

    // Insert Internships
    $stmtInternship = $pdo->prepare("INSERT INTO internships (id, company_id, title, location, type, duration, stipend, stipend_type, category, skills, description, requirements, openings, applications_count, status, deadline, posted_date, perks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach (getAllInternships() as $internship) {
        $stmtInternship->execute([
            $internship['id'],
            $internship['company_id'],
            $internship['title'],
            $internship['location'],
            $internship['type'],
            $internship['duration'],
            $internship['stipend'],
            $internship['stipend_type'],
            $internship['category'],
            json_encode($internship['skills']),
            $internship['description'],
            $internship['requirements'],
            $internship['openings'],
            $internship['applications'],
            $internship['status'],
            $internship['deadline'],
            $internship['posted_date'],
            json_encode($internship['perks'])
        ]);
    }

    // Insert Applications
    $stmtApp = $pdo->prepare("INSERT INTO applications (id, student_id, internship_id, status, faculty_status, applied_date, cover_letter, resume, company_notes, faculty_notes, interview_date, offer_date, start_date, end_date, progress) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach (getAllApplications() as $app) {
        $stmtApp->execute([
            $app['id'],
            $app['student_id'],
            $app['internship_id'],
            $app['status'],
            $app['faculty_status'],
            $app['applied_date'],
            $app['cover_letter'],
            $app['resume'],
            $app['company_notes'],
            $app['faculty_notes'],
            $app['interview_date'],
            $app['offer_date'],
            $app['start_date'],
            $app['end_date'],
            $app['progress']
        ]);
    }

    echo "Data seeded successfully. Ready to use MySQL!\n";

} catch (PDOException $e) {
    die("Error initializing database: " . $e->getMessage() . "\n");
}
