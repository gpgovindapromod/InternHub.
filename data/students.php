<?php
/**
 * Student data fetched from MySQL Database
 */

require_once __DIR__ . '/../config/database.php';

function formatStudentData(array $row): array {
    if (isset($row['skills']) && is_string($row['skills'])) {
        $row['skills'] = json_decode($row['skills'], true) ?: [];
    }
    return $row;
}

function getAllStudents(): array {
    $pdo = getDbConnection();
    if (!$pdo) return [];

    $stmt = $pdo->query("SELECT * FROM students");
    $students = $stmt->fetchAll();
    return array_map('formatStudentData', $students);
}

function getStudentById(int $id): ?array {
    $pdo = getDbConnection();
    if (!$pdo) return null;

    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch();
    return $student ? formatStudentData($student) : null;
}

function getStudentByEmail(string $email): ?array {
    // Note: Email is in the users table, but the previous array had it in the student object.
    // Let's join with the users table to find it.
    $pdo = getDbConnection();
    if (!$pdo) return null;

    $stmt = $pdo->prepare("
        SELECT s.*, u.email 
        FROM students s 
        JOIN users u ON u.role_id = s.id AND u.role = 'student' 
        WHERE u.email = ?
    ");
    $stmt->execute([$email]);
    $student = $stmt->fetch();
    return $student ? formatStudentData($student) : null;
}

function getStudentsByFaculty(int $facultyId): array {
    $pdo = getDbConnection();
    if (!$pdo) return [];

    $stmt = $pdo->prepare("SELECT * FROM students WHERE faculty_id = ?");
    $stmt->execute([$facultyId]);
    $students = $stmt->fetchAll();
    return array_map('formatStudentData', $students);
}
