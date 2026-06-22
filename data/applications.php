<?php
/**
 * Dummy applications data – replace with ShaktiDB queries when integrating
 */

function getAllApplications(): array {
    return [
        [
            'id' => 1,
            'student_id' => 1,
            'internship_id' => 1,
            'status' => 'approved',
            'faculty_status' => 'approved',
            'applied_date' => '2025-01-12',
            'cover_letter' => 'I am deeply passionate about frontend development and have been working with React for over a year. I believe this internship will help me take my skills to the next level while contributing meaningfully to TechNova.',
            'resume' => '/assets/uploads/arjun_resume.pdf',
            'company_notes' => 'Strong candidate with excellent React knowledge.',
            'faculty_notes' => 'Approved. Student meets academic requirements.',
            'interview_date' => '2025-01-20',
            'offer_date' => '2025-01-22',
            'start_date' => '2025-02-01',
            'end_date' => '2025-04-30',
            'progress' => 45,
        ],
        [
            'id' => 2,
            'student_id' => 2,
            'internship_id' => 2,
            'status' => 'under_review',
            'faculty_status' => 'pending',
            'applied_date' => '2025-01-08',
            'cover_letter' => 'Machine learning has been my primary interest since my second year. I have built several ML projects including a sentiment analyzer and a recommendation system.',
            'resume' => '/assets/uploads/priya_resume.pdf',
            'company_notes' => 'Impressive ML background for a student.',
            'faculty_notes' => null,
            'interview_date' => null,
            'offer_date' => null,
            'start_date' => null,
            'end_date' => null,
            'progress' => 0,
        ],
        [
            'id' => 3,
            'student_id' => 1,
            'internship_id' => 3,
            'status' => 'pending',
            'faculty_status' => 'pending',
            'applied_date' => '2025-01-15',
            'cover_letter' => 'While my primary skills are in development, I have always had a strong eye for design. I have worked with Figma on personal projects and believe I can contribute to your design team.',
            'resume' => '/assets/uploads/arjun_resume.pdf',
            'company_notes' => null,
            'faculty_notes' => null,
            'interview_date' => null,
            'offer_date' => null,
            'start_date' => null,
            'end_date' => null,
            'progress' => 0,
        ],
        [
            'id' => 4,
            'student_id' => 3,
            'internship_id' => 8,
            'status' => 'approved',
            'faculty_status' => 'approved',
            'applied_date' => '2025-01-16',
            'cover_letter' => 'Android development is my primary passion. I have published two apps on the Play Store with 500+ downloads each.',
            'resume' => '/assets/uploads/rohit_resume.pdf',
            'company_notes' => 'Great hands-on experience. Invited for interview.',
            'faculty_notes' => 'Approved with high priority.',
            'interview_date' => '2025-01-25',
            'offer_date' => '2025-01-27',
            'start_date' => '2025-02-05',
            'end_date' => '2025-06-05',
            'progress' => 20,
        ],
        [
            'id' => 5,
            'student_id' => 4,
            'internship_id' => 3,
            'status' => 'under_review',
            'faculty_status' => 'approved',
            'applied_date' => '2025-01-10',
            'cover_letter' => 'Design is not just my profession—it is my passion. I have completed 12 freelance projects and have a strong portfolio on Behance.',
            'resume' => '/assets/uploads/anjali_resume.pdf',
            'company_notes' => 'Shortlisted. Reviewing portfolio.',
            'faculty_notes' => 'Excellent candidate. Approved from our side.',
            'interview_date' => '2025-01-28',
            'offer_date' => null,
            'start_date' => null,
            'end_date' => null,
            'progress' => 0,
        ],
        [
            'id' => 6,
            'student_id' => 5,
            'internship_id' => 6,
            'status' => 'pending',
            'faculty_status' => 'pending',
            'applied_date' => '2025-01-14',
            'cover_letter' => 'Cybersecurity is my area of expertise. I actively participate in CTF competitions and have found multiple vulnerabilities through bug bounty programs.',
            'resume' => '/assets/uploads/karan_resume.pdf',
            'company_notes' => null,
            'faculty_notes' => null,
            'interview_date' => null,
            'offer_date' => null,
            'start_date' => null,
            'end_date' => null,
            'progress' => 0,
        ],
        [
            'id' => 7,
            'student_id' => 4,
            'internship_id' => 5,
            'status' => 'rejected',
            'faculty_status' => 'approved',
            'applied_date' => '2025-01-07',
            'cover_letter' => 'I am passionate about digital marketing and growth hacking strategies.',
            'resume' => '/assets/uploads/anjali_resume.pdf',
            'company_notes' => 'Looking for candidates with more marketing-specific background.',
            'faculty_notes' => 'Approved from our side.',
            'interview_date' => null,
            'offer_date' => null,
            'start_date' => null,
            'end_date' => null,
            'progress' => 0,
        ],
        [
            'id' => 8,
            'student_id' => 6,
            'internship_id' => 5,
            'status' => 'approved',
            'faculty_status' => 'approved',
            'applied_date' => '2025-01-09',
            'cover_letter' => 'My MBA curriculum has given me a solid foundation in marketing strategy and analytics. I want to apply these skills in a real digital marketing environment.',
            'resume' => '/assets/uploads/sneha_resume.pdf',
            'company_notes' => 'Strong analytical mindset. Selected.',
            'faculty_notes' => 'Approved.',
            'interview_date' => '2025-01-18',
            'offer_date' => '2025-01-19',
            'start_date' => '2025-02-01',
            'end_date' => '2025-04-30',
            'progress' => 30,
        ],
        [
            'id' => 9,
            'student_id' => 6,
            'internship_id' => 7,
            'status' => 'under_review',
            'faculty_status' => 'pending',
            'applied_date' => '2025-01-13',
            'cover_letter' => 'My analytical skills and business acumen make me a strong fit for a business analyst role. I have experience with Excel modeling and SQL querying.',
            'resume' => '/assets/uploads/sneha_resume.pdf',
            'company_notes' => 'Good profile. Under evaluation.',
            'faculty_notes' => null,
            'interview_date' => null,
            'offer_date' => null,
            'start_date' => null,
            'end_date' => null,
            'progress' => 0,
        ],
    ];
}

function getApplicationById(int $id): ?array {
    foreach (getAllApplications() as $app) {
        if ($app['id'] === $id) return $app;
    }
    return null;
}

function getApplicationsByStudent(int $studentId): array {
    return array_values(array_filter(getAllApplications(), fn($a) => $a['student_id'] === $studentId));
}

function getApplicationsByInternship(int $internshipId): array {
    return array_values(array_filter(getAllApplications(), fn($a) => $a['internship_id'] === $internshipId));
}

function getPendingFacultyApplications(): array {
    return array_values(array_filter(getAllApplications(), fn($a) => $a['faculty_status'] === 'pending'));
}

function getApplicationStats(): array {
    $apps = getAllApplications();
    return [
        'total'        => count($apps),
        'pending'      => count(array_filter($apps, fn($a) => $a['status'] === 'pending')),
        'under_review' => count(array_filter($apps, fn($a) => $a['status'] === 'under_review')),
        'approved'     => count(array_filter($apps, fn($a) => $a['status'] === 'approved')),
        'rejected'     => count(array_filter($apps, fn($a) => $a['status'] === 'rejected')),
    ];
}

function getStatusLabel(string $status): string {
    return match($status) {
        'pending'      => 'Pending',
        'under_review' => 'Under Review',
        'approved'     => 'Approved',
        'rejected'     => 'Rejected',
        'withdrawn'    => 'Withdrawn',
        default        => ucfirst($status),
    };
}

function getStatusBadgeClass(string $status): string {
    return match($status) {
        'pending'      => 'badge-yellow',
        'under_review' => 'badge-blue',
        'approved'     => 'badge-green',
        'rejected'     => 'badge-red',
        'withdrawn'    => 'badge-gray',
        default        => 'badge-gray',
    };
}
