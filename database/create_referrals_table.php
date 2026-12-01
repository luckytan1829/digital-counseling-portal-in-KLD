<?php
declare(strict_types=1);

define('APP_ROOT', __DIR__ . '/..');
require __DIR__ . '/../app/Core/Database.php';

$db = App\Core\Database::getInstance();

$sql = "CREATE TABLE IF NOT EXISTS referrals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    student_number VARCHAR(50) NOT NULL,
    student_name VARCHAR(150) NOT NULL,
    counselor_id INT NULL,
    counselor_name VARCHAR(150) NULL,
    reason TEXT NOT NULL,
    referred_to VARCHAR(255) NOT NULL,
    status ENUM('Pending', 'Referred', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    referred_by VARCHAR(100) DEFAULT 'Head Guidance',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_student_id (student_id),
    INDEX idx_counselor_id (counselor_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

$db->query($sql);
echo "✓ Table 'referrals' ensured successfully.\n";

// If empty, let's insert a couple of realistic seed records from existing students
$count = $db->fetchOne("SELECT COUNT(*) as cnt FROM referrals");
if ((int)($count['cnt'] ?? 0) === 0) {
    // Find registered students
    $students = $db->fetchAll("SELECT s.id, s.student_number, CONCAT(s.first_name, ' ', s.last_name) AS full_name, s.course, s.year_level FROM students s WHERE s.student_number != '' LIMIT 3");
    if (!empty($students)) {
        // Insert sample referrals
        $sampleData = [
            [
                'student' => $students[0],
                'reason' => 'Student exhibiting acute anxiety and panic symptoms during exams. Needs psychological assessment.',
                'referred_to' => 'Clinical Psychologist (KLD Wellness Clinic)',
                'status' => 'Referred'
            ]
        ];
        if (isset($students[1])) {
            $sampleData[] = [
                'student' => $students[1],
                'reason' => 'Chronic insomnia and depressive mood affecting academic attendance. Medical evaluation recommended.',
                'referred_to' => 'Psychiatrist / Neuro-Psych Specialist',
                'status' => 'Pending'
            ];
        }
        
        $counselors = $db->fetchAll("SELECT id, first_name, middle_name, last_name, designation, assigned_program, specialization FROM counselors WHERE designation != 'Head Guidance Counselor' AND designation NOT LIKE '%Vice President%' AND id NOT IN (1,2)");
        
        foreach ($sampleData as $item) {
            $st = $item['student'];
            // Find counselor
            $cMatch = null;
            foreach ($counselors as $c) {
                if (stripos($c['assigned_program'], $st['course']) !== false) {
                    $cMatch = $c;
                    break;
                }
            }
            $cId = $cMatch ? (int)$cMatch['id'] : null;
            $cName = $cMatch ? ($cMatch['first_name'] . ' ' . $cMatch['last_name']) : 'Unassigned';
            
            $db->query(
                "INSERT INTO referrals (student_id, student_number, student_name, counselor_id, counselor_name, reason, referred_to, status, referred_by, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Head Guidance', NOW())",
                [
                    $st['id'],
                    $st['student_number'],
                    $st['full_name'],
                    $cId,
                    $cName,
                    $item['reason'],
                    $item['referred_to'],
                    $item['status']
                ]
            );
        }
        echo "✓ Seeded initial referrals.\n";
    }
}
