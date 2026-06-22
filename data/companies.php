<?php
/**
 * Dummy company data – replace with ShaktiDB queries when integrating
 */

function getAllCompanies(): array {
    return [
        [
            'id' => 1,
            'name' => 'TechNova Solutions',
            'email' => 'hr@technova.com',
            'password' => 'hashed_password',
            'role' => 'company',
            'logo' => null,
            'industry' => 'Information Technology',
            'size' => '500-1000',
            'founded' => 2012,
            'website' => 'https://technova.com',
            'location' => 'Bangalore, India',
            'description' => 'TechNova Solutions is a leading IT services company specializing in cloud computing, AI, and enterprise software. We believe in nurturing young talent and offer excellent internship programs.',
            'contact_person' => 'Rakesh Gupta',
            'contact_phone' => '+91 98001 12345',
            'linkedin' => 'https://linkedin.com/company/technova',
            'verified' => true,
            'status' => 'active',
            'joined_date' => '2024-06-01',
            'total_internships' => 6,
            'total_hired' => 18,
        ],
        [
            'id' => 2,
            'name' => 'DataMind AI',
            'email' => 'talent@datamind.ai',
            'password' => 'hashed_password',
            'role' => 'company',
            'logo' => null,
            'industry' => 'Artificial Intelligence',
            'size' => '100-500',
            'founded' => 2018,
            'website' => 'https://datamind.ai',
            'location' => 'Pune, India',
            'description' => 'DataMind AI is at the forefront of applied machine learning research. Our internship program gives students real-world experience with production AI systems.',
            'contact_person' => 'Aisha Menon',
            'contact_phone' => '+91 97002 23456',
            'linkedin' => 'https://linkedin.com/company/datamind-ai',
            'verified' => true,
            'status' => 'active',
            'joined_date' => '2024-06-15',
            'total_internships' => 4,
            'total_hired' => 12,
        ],
        [
            'id' => 3,
            'name' => 'Pixelcraft Studios',
            'email' => 'careers@pixelcraft.in',
            'password' => 'hashed_password',
            'role' => 'company',
            'logo' => null,
            'industry' => 'Design & Creative',
            'size' => '50-100',
            'founded' => 2016,
            'website' => 'https://pixelcraft.in',
            'location' => 'Mumbai, India',
            'description' => 'Award-winning design studio creating digital experiences for global brands. We mentor the next generation of designers through immersive internship programs.',
            'contact_person' => 'Neha Joshi',
            'contact_phone' => '+91 96003 34567',
            'linkedin' => 'https://linkedin.com/company/pixelcraft-studios',
            'verified' => true,
            'status' => 'active',
            'joined_date' => '2024-07-01',
            'total_internships' => 3,
            'total_hired' => 7,
        ],
        [
            'id' => 4,
            'name' => 'CloudStack Inc',
            'email' => 'intern@cloudstack.io',
            'password' => 'hashed_password',
            'role' => 'company',
            'logo' => null,
            'industry' => 'Cloud Computing',
            'size' => '200-500',
            'founded' => 2015,
            'website' => 'https://cloudstack.io',
            'location' => 'Hyderabad, India',
            'description' => 'CloudStack builds cloud infrastructure solutions for enterprise clients. Interns work on real microservices and distributed systems used in production.',
            'contact_person' => 'Vijay Reddy',
            'contact_phone' => '+91 95004 45678',
            'linkedin' => 'https://linkedin.com/company/cloudstack-inc',
            'verified' => true,
            'status' => 'active',
            'joined_date' => '2024-07-10',
            'total_internships' => 5,
            'total_hired' => 14,
        ],
        [
            'id' => 5,
            'name' => 'GrowthPeak',
            'email' => 'hr@growthpeak.in',
            'password' => 'hashed_password',
            'role' => 'company',
            'logo' => null,
            'industry' => 'Digital Marketing',
            'size' => '10-50',
            'founded' => 2019,
            'website' => 'https://growthpeak.in',
            'location' => 'Remote',
            'description' => 'GrowthPeak is a performance marketing agency helping startups grow through data-driven digital strategies. Our remote internships are fully structured with mentorship.',
            'contact_person' => 'Divya Kapoor',
            'contact_phone' => '+91 94005 56789',
            'linkedin' => 'https://linkedin.com/company/growthpeak',
            'verified' => false,
            'status' => 'active',
            'joined_date' => '2024-08-01',
            'total_internships' => 2,
            'total_hired' => 4,
        ],
        [
            'id' => 6,
            'name' => 'FinBridge Capital',
            'email' => 'people@finbridge.com',
            'password' => 'hashed_password',
            'role' => 'company',
            'logo' => null,
            'industry' => 'Financial Services',
            'size' => '100-200',
            'founded' => 2014,
            'website' => 'https://finbridge.com',
            'location' => 'Chennai, India',
            'description' => 'FinBridge Capital is a fintech company providing investment and wealth management solutions. Interns gain exposure to financial modeling, analytics, and product strategy.',
            'contact_person' => 'Sanjay Iyer',
            'contact_phone' => '+91 93006 67890',
            'linkedin' => 'https://linkedin.com/company/finbridge-capital',
            'verified' => true,
            'status' => 'active',
            'joined_date' => '2024-08-05',
            'total_internships' => 3,
            'total_hired' => 8,
        ],
    ];
}

function getCompanyById(int $id): ?array {
    foreach (getAllCompanies() as $company) {
        if ($company['id'] === $id) return $company;
    }
    return null;
}

function getCompanyByEmail(string $email): ?array {
    foreach (getAllCompanies() as $company) {
        if ($company['email'] === $email) return $company;
    }
    return null;
}

function getVerifiedCompanies(): array {
    return array_values(array_filter(getAllCompanies(), fn($c) => $c['verified']));
}
