<?php
/**
 * Dummy internship data – replace queries with ShaktiDB when integrating
 */

function getAllInternships(): array {
    return [
        [
            'id' => 1,
            'title' => 'Frontend Developer Intern',
            'company_id' => 1,
            'company' => 'TechNova Solutions',
            'company_logo' => null,
            'location' => 'Bangalore, India',
            'type' => 'hybrid',
            'duration' => '3 months',
            'stipend' => 15000,
            'stipend_type' => 'monthly',
            'category' => 'Engineering',
            'skills' => ['React', 'JavaScript', 'Tailwind CSS', 'Git'],
            'description' => 'Join our dynamic team as a Frontend Developer Intern and work on real-world products. You will collaborate with senior engineers to build responsive web interfaces using modern frameworks.',
            'requirements' => 'B.Tech/BE in CS/IT, Knowledge of React or Vue.js, Strong understanding of HTML/CSS',
            'openings' => 3,
            'applications' => 28,
            'status' => 'active',
            'deadline' => '2025-03-15',
            'posted_date' => '2025-01-10',
            'perks' => ['Certificate', 'Letter of Recommendation', 'Pre-Placement Offer'],
        ],
        [
            'id' => 2,
            'title' => 'Machine Learning Intern',
            'company_id' => 2,
            'company' => 'DataMind AI',
            'company_logo' => null,
            'location' => 'Remote',
            'type' => 'remote',
            'duration' => '6 months',
            'stipend' => 20000,
            'stipend_type' => 'monthly',
            'category' => 'Data Science',
            'skills' => ['Python', 'TensorFlow', 'scikit-learn', 'SQL', 'Pandas'],
            'description' => 'Work with our AI research team on cutting-edge machine learning models. You will get hands-on experience building and deploying ML pipelines for real business problems.',
            'requirements' => 'Strong Python skills, Knowledge of ML algorithms, Statistics background preferred',
            'openings' => 2,
            'applications' => 45,
            'status' => 'active',
            'deadline' => '2025-02-28',
            'posted_date' => '2025-01-05',
            'perks' => ['Certificate', 'Mentorship', 'Pre-Placement Offer', 'Flexible Hours'],
        ],
        [
            'id' => 3,
            'title' => 'UI/UX Design Intern',
            'company_id' => 3,
            'company' => 'Pixelcraft Studios',
            'company_logo' => null,
            'location' => 'Mumbai, India',
            'type' => 'onsite',
            'duration' => '2 months',
            'stipend' => 12000,
            'stipend_type' => 'monthly',
            'category' => 'Design',
            'skills' => ['Figma', 'Adobe XD', 'Prototyping', 'User Research'],
            'description' => 'Collaborate with our design team to create intuitive and beautiful user experiences for web and mobile applications.',
            'requirements' => 'Portfolio of design work, Proficiency in Figma, Basic understanding of HTML/CSS',
            'openings' => 2,
            'applications' => 18,
            'status' => 'active',
            'deadline' => '2025-02-20',
            'posted_date' => '2025-01-08',
            'perks' => ['Certificate', 'Portfolio Projects', 'Mentorship'],
        ],
        [
            'id' => 4,
            'title' => 'Backend Developer Intern (Node.js)',
            'company_id' => 4,
            'company' => 'CloudStack Inc',
            'company_logo' => null,
            'location' => 'Hyderabad, India',
            'type' => 'hybrid',
            'duration' => '4 months',
            'stipend' => 18000,
            'stipend_type' => 'monthly',
            'category' => 'Engineering',
            'skills' => ['Node.js', 'Express', 'MongoDB', 'REST APIs', 'Docker'],
            'description' => 'Join our backend team to build scalable APIs and microservices. You will work on real products serving thousands of users.',
            'requirements' => 'Knowledge of Node.js, Understanding of REST APIs, Database basics',
            'openings' => 4,
            'applications' => 36,
            'status' => 'active',
            'deadline' => '2025-03-10',
            'posted_date' => '2025-01-12',
            'perks' => ['Certificate', 'Pre-Placement Offer', 'Letter of Recommendation'],
        ],
        [
            'id' => 5,
            'title' => 'Digital Marketing Intern',
            'company_id' => 5,
            'company' => 'GrowthPeak',
            'company_logo' => null,
            'location' => 'Remote',
            'type' => 'remote',
            'duration' => '3 months',
            'stipend' => 8000,
            'stipend_type' => 'monthly',
            'category' => 'Marketing',
            'skills' => ['SEO', 'Google Analytics', 'Content Writing', 'Social Media'],
            'description' => 'Help us grow our online presence through targeted digital marketing campaigns, content creation, and analytics.',
            'requirements' => 'Any degree, Interest in marketing, Good communication skills',
            'openings' => 5,
            'applications' => 52,
            'status' => 'active',
            'deadline' => '2025-02-15',
            'posted_date' => '2025-01-06',
            'perks' => ['Certificate', 'Performance Bonus', 'Flexible Hours'],
        ],
        [
            'id' => 6,
            'title' => 'Cybersecurity Intern',
            'company_id' => 1,
            'company' => 'TechNova Solutions',
            'company_logo' => null,
            'location' => 'Bangalore, India',
            'type' => 'onsite',
            'duration' => '6 months',
            'stipend' => 22000,
            'stipend_type' => 'monthly',
            'category' => 'Security',
            'skills' => ['Network Security', 'Ethical Hacking', 'Python', 'Kali Linux'],
            'description' => 'Work with our security team on vulnerability assessments, penetration testing, and security audits.',
            'requirements' => 'CS/IT background, Interest in cybersecurity, Basic networking knowledge',
            'openings' => 2,
            'applications' => 24,
            'status' => 'active',
            'deadline' => '2025-03-01',
            'posted_date' => '2025-01-09',
            'perks' => ['Certificate', 'Training', 'Pre-Placement Offer'],
        ],
        [
            'id' => 7,
            'title' => 'Business Analyst Intern',
            'company_id' => 6,
            'company' => 'FinBridge Capital',
            'company_logo' => null,
            'location' => 'Chennai, India',
            'type' => 'hybrid',
            'duration' => '3 months',
            'stipend' => 14000,
            'stipend_type' => 'monthly',
            'category' => 'Business',
            'skills' => ['Excel', 'Data Analysis', 'PowerPoint', 'SQL'],
            'description' => 'Analyze business processes, prepare reports, and help leadership make data-driven decisions.',
            'requirements' => 'MBA/BBA or Engineering, Strong Excel skills, Analytical mindset',
            'openings' => 3,
            'applications' => 31,
            'status' => 'active',
            'deadline' => '2025-02-25',
            'posted_date' => '2025-01-11',
            'perks' => ['Certificate', 'Mentorship', 'Letter of Recommendation'],
        ],
        [
            'id' => 8,
            'title' => 'Android Developer Intern',
            'company_id' => 2,
            'company' => 'DataMind AI',
            'company_logo' => null,
            'location' => 'Pune, India',
            'type' => 'onsite',
            'duration' => '4 months',
            'stipend' => 16000,
            'stipend_type' => 'monthly',
            'category' => 'Engineering',
            'skills' => ['Kotlin', 'Android Studio', 'Firebase', 'REST APIs'],
            'description' => 'Build and maintain Android applications as part of our mobile development team.',
            'requirements' => 'Experience with Kotlin or Java, Basic Android development knowledge',
            'openings' => 2,
            'applications' => 19,
            'status' => 'active',
            'deadline' => '2025-03-05',
            'posted_date' => '2025-01-14',
            'perks' => ['Certificate', 'Pre-Placement Offer'],
        ],
    ];
}

function getInternshipById(int $id): ?array {
    foreach (getAllInternships() as $internship) {
        if ($internship['id'] === $id) return $internship;
    }
    return null;
}

function getInternshipsByCompany(int $companyId): array {
    return array_filter(getAllInternships(), fn($i) => $i['company_id'] === $companyId);
}

function getActiveInternships(): array {
    return array_filter(getAllInternships(), fn($i) => $i['status'] === 'active');
}

function getInternshipCategories(): array {
    $cats = array_unique(array_column(getAllInternships(), 'category'));
    sort($cats);
    return $cats;
}

function searchInternships(string $query = '', string $category = '', string $type = ''): array {
    $results = getAllInternships();
    if ($query) {
        $q = strtolower($query);
        $results = array_filter($results, fn($i) =>
            str_contains(strtolower($i['title']), $q) ||
            str_contains(strtolower($i['company']), $q) ||
            str_contains(strtolower($i['location']), $q)
        );
    }
    if ($category) $results = array_filter($results, fn($i) => $i['category'] === $category);
    if ($type) $results = array_filter($results, fn($i) => $i['type'] === $type);
    return array_values($results);
}
