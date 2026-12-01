<?php
declare(strict_types=1);

/**
 * 1. Update all Guidance Counselors & Administrators to Real KLD Staff Info
 * 2. Convert ~75 registered students to Completed Counseling cases (10-15 per active counselor)
 *    spanning May to September 2026, matched by counselor program assignments.
 */

define('APP_ROOT', dirname(__DIR__));
require APP_ROOT . '/app/Core/Database.php';

use App\Core\Database;

$db = Database::getInstance();
$pdo = $db->getPdo();

echo "1. Updating Counselors to Genuine KLD Staff...\n";

$counselorStaff = [
    [
        'email' => 'mfestacion@kld.edu.ph',
        'first_name' => 'Ma. Fatima',
        'middle_name' => 'B.',
        'last_name' => 'Estacion',
        'designation' => 'OIC Vice President for Regal Formation and Student Life',
        'specialization' => 'MAED, LPT, RGC, RPM',
        'assigned_program' => '-',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RGC-00101',
    ],
    [
        'email' => 'hoquiambao@kld.edu.ph',
        'first_name' => 'Hanna',
        'middle_name' => 'O.',
        'last_name' => 'Quiambao',
        'designation' => 'Director, Center for Student Life',
        'specialization' => 'MAED',
        'assigned_program' => 'BSN - 2nd Year, 3rd Year, 4th Year',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RGC-00102',
    ],
    [
        'email' => 'mmendoza@kld.edu.ph',
        'first_name' => 'Michael',
        'middle_name' => 'A.',
        'last_name' => 'Mendoza',
        'designation' => 'Guidance Counselor',
        'specialization' => 'MAED, RGC, RPM, LPT, CHRA',
        'assigned_program' => 'BSP - 1st Year, BSP - 2nd Year',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RGC-00103',
    ],
    [
        'email' => 'rakcanaria@kld.edu.ph',
        'first_name' => 'Rose Anne Kristalene',
        'middle_name' => 'C.',
        'last_name' => 'Canaria',
        'designation' => 'Guidance Counselor',
        'specialization' => 'MAED-GC',
        'assigned_program' => 'BSIS - 1st Year, BSCE - 1st Year, BSCE - 3rd Year, BSCE - 4th Year',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RGC-00104',
    ],
    [
        'email' => 'kjcombo@kld.edu.ph',
        'first_name' => 'Karen',
        'middle_name' => 'J.',
        'last_name' => 'Combo',
        'designation' => 'Guidance Counselor',
        'specialization' => 'MAED-GC',
        'assigned_program' => 'BSIS - 2nd Year, BSIS - 3rd Year, BSIS - 4th Year',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RGC-00105',
    ],
    [
        'email' => 'mltrapani@kld.edu.ph',
        'first_name' => 'Mike Louis',
        'middle_name' => 'S.',
        'last_name' => 'Trapani',
        'designation' => 'Guidance Counselor',
        'specialization' => 'RPM',
        'assigned_program' => 'BSDS - 1st Year, BSCS - 1st Year, BSMLS - 1st Year, BSM - 1st Year, BSM - 2nd Year, BSM - 3rd Year, BSM - 4th Year',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RPM-00106',
    ],
    [
        'email' => 'assegubre@kld.edu.ph',
        'first_name' => 'Angustia',
        'middle_name' => 'S.',
        'last_name' => 'Segubre',
        'designation' => 'Guidance Counselor',
        'specialization' => 'RGC, LPT',
        'assigned_program' => 'BSSW - 1st Year, BSSW - 2nd Year',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RGC-00107',
    ],
    [
        'email' => 'ggalit@kld.edu.ph',
        'first_name' => 'Garry',
        'middle_name' => 'L.',
        'last_name' => 'Galit',
        'designation' => 'Guidance Counselor',
        'specialization' => 'MAED, RGC, RPM, LPT',
        'assigned_program' => 'BSN - 1st Year, BSLS - 1st Year, BSLS - 2nd Year',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RGC-00108',
    ],
    [
        'email' => 'pjamones@kld.edu.ph',
        'first_name' => 'Pearlyn Joy Alexia',
        'middle_name' => null,
        'last_name' => 'Mones',
        'designation' => 'Psychometrician',
        'specialization' => 'RPM, LPT',
        'assigned_program' => '-',
        'availability' => 'Mon–Fri (8:00 AM - 5:00 PM)',
        'license_number' => 'RPM-00109',
    ],
];

$defaultPassword = password_hash('Password@123', PASSWORD_BCRYPT);
$counselorMap = []; // Key: email -> counselor_id

// Upsert counselors
foreach ($counselorStaff as $staff) {
    $existingUser = $db->fetchOne('SELECT id FROM users WHERE email = ?', [$staff['email']]);
    if ($existingUser) {
        $userId = (int) $existingUser['id'];
        $db->query(
            'UPDATE users SET role = ?, is_verified = 1, is_active = 1 WHERE id = ?',
            ['counselor', $userId]
        );
    } else {
        $db->query(
            'INSERT INTO users (email, password_hash, role, is_verified, is_active) VALUES (?, ?, ?, 1, 1)',
            [$staff['email'], $defaultPassword, 'counselor']
        );
        $userId = (int) $db->lastInsertId();
    }

    $existingCounselor = $db->fetchOne('SELECT id FROM counselors WHERE user_id = ?', [$userId]);
    if ($existingCounselor) {
        $counselorId = (int) $existingCounselor['id'];
        $db->query(
            'UPDATE counselors SET
                first_name = ?, middle_name = ?, last_name = ?,
                designation = ?, specialization = ?, assigned_program = ?,
                availability = ?, license_number = ?, can_manage_requests = 1
             WHERE id = ?',
            [
                $staff['first_name'], $staff['middle_name'], $staff['last_name'],
                $staff['designation'], $staff['specialization'], $staff['assigned_program'],
                $staff['availability'], $staff['license_number'], $counselorId
            ]
        );
    } else {
        $db->query(
            'INSERT INTO counselors (
                user_id, first_name, middle_name, last_name,
                designation, specialization, assigned_program,
                availability, license_number, can_manage_requests
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)',
            [
                $userId, $staff['first_name'], $staff['middle_name'], $staff['last_name'],
                $staff['designation'], $staff['specialization'], $staff['assigned_program'],
                $staff['availability'], $staff['license_number']
            ]
        );
        $counselorId = (int) $db->lastInsertId();
    }

    $counselorMap[$staff['email']] = $counselorId;
    echo "✓ Counselor Configured: {$staff['first_name']} {$staff['last_name']} ({$staff['email']}) -> ID {$counselorId}\n";
}

echo "\n2. Converting Registered-Only Students to Completed Cases (May to September 2026)...\n";

// Helper function to match counselor by program
function getAssignedCounselorId(string $course, string $yearLevel, array $map): int {
    $c = strtoupper($course);
    $y = strtoupper($yearLevel);

    // Hanna Quiambao: BSN 2nd, 3rd, 4th
    if (str_contains($c, 'NURS') && (str_contains($y, '2') || str_contains($y, '3') || str_contains($y, '4'))) {
        return $map['hoquiambao@kld.edu.ph'];
    }
    // Garry Galit: BSN 1st, BSLS 1st, 2nd
    if (str_contains($c, 'NURS') && str_contains($y, '1')) {
        return $map['ggalit@kld.edu.ph'];
    }
    if (str_contains($c, 'LEGAL') || str_contains($c, 'BSLS')) {
        return $map['ggalit@kld.edu.ph'];
    }
    // Michael Mendoza: BSP (Psychology) 1st, 2nd
    if (str_contains($c, 'PSYCH')) {
        return $map['mmendoza@kld.edu.ph'];
    }
    // Rose Anne Canaria: BSIS 1st, BSCE 1st, 3rd, 4th
    if (str_contains($c, 'SYSTEM') && str_contains($y, '1')) {
        return $map['rakcanaria@kld.edu.ph'];
    }
    if (str_contains($c, 'CIVIL') || str_contains($c, 'BSCE')) {
        return $map['rakcanaria@kld.edu.ph'];
    }
    // Karen Combo: BSIS 2nd, 3rd, 4th
    if (str_contains($c, 'SYSTEM') || str_contains($c, 'BSIS')) {
        return $map['kjcombo@kld.edu.ph'];
    }
    // Angustia Segubre: BSSW 1st, 2nd
    if (str_contains($c, 'SOCIAL') || str_contains($c, 'BSSW') || str_contains($c, 'CRIM')) {
        return $map['assegubre@kld.edu.ph'];
    }
    // Mike Louis Trapani: BSDS, BSCS, BSMLS, BSM (Midwifery)
    return $map['mltrapani@kld.edu.ph'];
}

// Concern scenarios
$concerns = [
    ['Academic Difficulty', 'Difficulty in time management and adapting to modular laboratory schedules.'],
    ['Academic Difficulty', 'Struggling with midterm subjects and heavy exam workload.'],
    ['Personal/Family', 'Family communication issues and balancing household responsibilities.'],
    ['Personal/Family', 'Adjustment difficulties in university environment and social circles.'],
    ['Mental Health', 'General stress and anxiety management techniques for daily coursework.'],
    ['Mental Health', 'Sleep routine disruption and burnout from exam preparation.'],
    ['Career Guidance', 'Clarification of elective tracks and future career opportunities.'],
    ['Career Guidance', 'Internship readiness and professional development counseling.'],
    ['Financial Concern', 'Advice on balancing part-time employment with academic subjects.'],
];

// Months from May to September
$dates = [
    ['req' => '2026-05-20', 'sess1' => '2026-05-26', 'sess2' => '2026-06-08'],
    ['req' => '2026-05-28', 'sess1' => '2026-06-02', 'sess2' => '2026-06-16'],
    ['req' => '2026-06-05', 'sess1' => '2026-06-11', 'sess2' => '2026-06-25'],
    ['req' => '2026-06-18', 'sess1' => '2026-06-24', 'sess2' => '2026-07-08'],
    ['req' => '2026-07-02', 'sess1' => '2026-07-09', 'sess2' => '2026-07-23'],
    ['req' => '2026-07-15', 'sess1' => '2026-07-21', 'sess2' => '2026-08-04'],
    ['req' => '2026-07-28', 'sess1' => '2026-08-03', 'sess2' => '2026-08-17'],
    ['req' => '2026-08-05', 'sess1' => '2026-08-12', 'sess2' => '2026-08-26'],
    ['req' => '2026-08-18', 'sess1' => '2026-08-24', 'sess2' => '2026-09-07'],
    ['req' => '2026-09-01', 'sess1' => '2026-09-08', 'sess2' => '2026-09-22'],
    ['req' => '2026-09-10', 'sess1' => '2026-09-15', 'sess2' => '2026-09-29'],
];

// Fetch registered-only students (exclude our showcase students 2026-00104 to 2026-00201)
$candidates = $db->fetchAll("
    SELECT s.id, s.user_id, s.student_number, s.first_name, s.last_name, s.course, s.year_level
    FROM students s
    WHERE s.is_profile_submitted = 0 
      AND s.student_number NOT IN (
        '2026-00104', '2026-00118', '2026-00125', '2026-00142',
        '2026-00159', '2026-00173', '2026-00188', '2026-00201',
        '2026-00190', '2026-00191', '2026-00192', '2026-00193',
        '2026-00194', '2026-00195', '2026-00196', '2026-00197',
        '2026-00198', '2026-00199', '2026-00200'
      )
    ORDER BY s.id ASC
    LIMIT 77
");

echo "Found " . count($candidates) . " students to convert to Completed.\n";

$counselorCounts = [];

foreach ($candidates as $i => $st) {
    $studentId = (int) $st['id'];
    $userId = (int) $st['user_id'];
    $course = $st['course'] ?? 'BS Information System';
    $yearLevel = $st['year_level'] ?? '1st Year';
    
    $counselorId = getAssignedCounselorId($course, $yearLevel, $counselorMap);
    $counselorCounts[$counselorId] = ($counselorCounts[$counselorId] ?? 0) + 1;

    $dIdx = $i % count($dates);
    $cIdx = $i % count($concerns);
    $datePair = $dates[$dIdx];
    $concern = $concerns[$cIdx];

    $regDate = $datePair['req'] . ' 08:30:00';
    $sess1Date = $datePair['sess1'] . ' 10:00:00';
    $sess2Date = $datePair['sess2'] . ' 14:00:00';

    // 1. Update student
    $db->query(
        "UPDATE students SET
            is_profile_verified = 1,
            is_profile_submitted = 1,
            profile_rejection_reason = NULL,
            profile_rejection_remarks = NULL,
            created_at = ?
         WHERE id = ?",
        [$regDate, $studentId]
    );

    // 2. Personal Info
    $db->query("DELETE FROM student_personal_info WHERE student_id = ?", [$studentId]);
    $db->query(
        "INSERT INTO student_personal_info (
            student_id, date_of_birth, place_of_birth, gender, civil_status,
            blood_type, nationality, religion, language_spoken, address,
            phone, number_of_children, employment_status, living_arrangement,
            hh_persons, hh_family_members, hh_others, signature_date, created_at
        ) VALUES (?, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', 'Living Together, Own House', 4, 4, 0, ?, ?)",
        [$studentId, $datePair['req'], $regDate]
    );

    // 3. Emergency Contacts
    $db->query("DELETE FROM student_emergency_contacts WHERE student_id = ?", [$studentId]);
    $db->query(
        "INSERT INTO student_emergency_contacts (
            student_id, ec_name, ec_relationship, ec_contact_number,
            guardian_name, guardian_tel, guardian_address, created_at
        ) VALUES (?, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', ?)",
        [$studentId, $regDate]
    );

    // 4. Family Background
    $db->query("DELETE FROM student_family_bg WHERE student_id = ?", [$studentId]);
    $db->query(
        "INSERT INTO student_family_bg (student_id, relationship, name, education, occupation, is_ofw, created_at)
         VALUES (?, 'father', 'Parent Father', 'College Graduate', 'Employed', 0, ?),
                (?, 'mother', 'Parent Mother', 'College Graduate', 'Employed', 0, ?)",
        [$studentId, $regDate, $studentId, $regDate]
    );

    // 5. Medical History
    $db->query("DELETE FROM student_medical_history WHERE student_id = ?", [$studentId]);
    $db->query(
        "INSERT INTO student_medical_history (student_id, sought_counseling, received_therapy, medical_description, taking_medications, created_at)
         VALUES (?, 0, 0, 'Good physical health', 0, ?)",
        [$studentId, $regDate]
    );

    // 6. Educational History
    $db->query("DELETE FROM student_educational_history WHERE student_id = ?", [$studentId]);
    $db->query(
        "INSERT INTO student_educational_history (student_id, educational_background, extra_curricular, created_at)
         VALUES (?, ?, 'Student Guild Member', ?)",
        [$studentId, json_encode([['level' => 'Secondary', 'school' => 'Cavite National High School', 'year' => '2024']]), $regDate]
    );

    // 7. Counseling Request
    $db->query("DELETE FROM counseling_requests WHERE student_id = ?", [$studentId]);
    $db->query(
        "INSERT INTO counseling_requests (
            student_id, counselor_id, concern_category, concern_detail,
            preferred_date, preferred_time, mode_of_session, urgency,
            status, counselor_remarks, submitted_at, done_at
        ) VALUES (?, ?, ?, ?, ?, '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', ?, ?)",
        [
            $studentId, $counselorId, $concern[0], $concern[1],
            $datePair['sess1'], $regDate, $sess2Date
        ]
    );
    $requestId = (int) $db->lastInsertId();

    // 8. Sessions (2 Completed sessions per student)
    $db->query("DELETE FROM sessions WHERE student_id = ?", [$studentId]);
    $db->query(
        "INSERT INTO sessions (
            request_id, student_id, counselor_id, session_date,
            duration_minutes, concern_category, session_notes,
            status, counselor_remarks, created_at
        ) VALUES
        (?, ?, ?, ?, 60, ?, 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', ?),
        (?, ?, ?, ?, 45, ?, 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', ?)",
        [
            $requestId, $studentId, $counselorId, $sess1Date, $concern[0], $sess1Date,
            $requestId, $studentId, $counselorId, $sess2Date, $concern[0], $sess2Date
        ]
    );
}

echo "✓ Converted " . count($candidates) . " students to Completed cases!\n";
echo "\nCase distribution across counselors:\n";
foreach ($counselorStaff as $staff) {
    $cid = $counselorMap[$staff['email']];
    $cnt = $counselorCounts[$cid] ?? 0;
    echo "• {$staff['first_name']} {$staff['last_name']} ({$staff['assigned_program']}): {$cnt} completed cases\n";
}

echo "\nDone!\n";
