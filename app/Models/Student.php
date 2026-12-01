<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Student model — manages student records across the normalized profile tables:
 *   students                  — identity + academic info
 *   student_personal_info     — personal / household / employment / signature
 *   student_emergency_contacts — emergency contact + guardian
 *   student_family_bg           — normalized table for father, mother, spouse, siblings
 *   counselor_reports          — normalized table for counselor notes/signatures
 *   student_medical_history    — medical / mental health data
 *   student_educational_history — educational background (JSON) + extra-curricular
 */
class Student
{
    private Database $db;

    // Map: field name → which sub-table it belongs to
    private const TABLE_MAP = [
        // ── student_personal_info ──
        'date_of_birth'        => 'student_personal_info',
        'place_of_birth'       => 'student_personal_info',
        'gender'               => 'student_personal_info',
        'civil_status'         => 'student_personal_info',
        'blood_type'           => 'student_personal_info',
        'nationality'          => 'student_personal_info',
        'religion'             => 'student_personal_info',
        'language_spoken'      => 'student_personal_info',
        'address'              => 'student_personal_info',
        'phone'                => 'student_personal_info',
        'number_of_children'   => 'student_personal_info',
        'employment_status'    => 'student_personal_info',
        'company_name'         => 'student_personal_info',
        'living_arrangement'   => 'student_personal_info',
        'hh_persons'           => 'student_personal_info',
        'hh_family_members'    => 'student_personal_info',
        'hh_others'            => 'student_personal_info',
        'student_signature'    => 'student_personal_info',
        'signature_date'       => 'student_personal_info',

        // ── student_emergency_contacts ──
        'ec_name'              => 'student_emergency_contacts',
        'ec_relationship'      => 'student_emergency_contacts',
        'ec_contact_number'    => 'student_emergency_contacts',
        'guardian_name'        => 'student_emergency_contacts',
        'guardian_tel'         => 'student_emergency_contacts',
        'guardian_address'     => 'student_emergency_contacts',

        // student_family_bg and counselor_reports are handled manually
        // because of their normalized structure mapping to flattened flat keys

        // ── student_medical_history ──
        'sought_counseling'    => 'student_medical_history',
        'received_therapy'     => 'student_medical_history',
        'medical_description'  => 'student_medical_history',
        'taking_medications'   => 'student_medical_history',
        'medication_name'      => 'student_medical_history',
        'medication_dosage'    => 'student_medical_history',
        'medication_frequency' => 'student_medical_history',
        'medication_duration'  => 'student_medical_history',
        'childhood_experiences'=> 'student_medical_history',

        // ── student_educational_history ──
        'educational_background' => 'student_educational_history',
        'extra_curricular'       => 'student_educational_history',
    ];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // Create
    // ------------------------------------------------------------------

    /**
     * Create the basic student record after registration.
     */
    public function create(int $userId, ?string $studentNumber, string $firstName, string $lastName): int
    {
        $sNum = (!empty($studentNumber) && trim($studentNumber) !== '') ? trim($studentNumber) : null;
        $this->db->query(
            "INSERT INTO students (user_id, student_number, first_name, last_name, is_profile_verified, is_profile_submitted)
             VALUES (?, ?, ?, ?, 0, 0)",
            [$userId, $sNum, $firstName, $lastName]
        );
        return (int) $this->db->lastInsertId();
    }

    // ------------------------------------------------------------------
    // Read
    // ------------------------------------------------------------------

    public function findByUserId(int $userId): ?array
    {
        return $this->db->fetchOne(
            "SELECT s.*, u.email
             FROM students s
             JOIN users u ON u.id = s.user_id
             WHERE s.user_id = ?",
            [$userId]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT s.*, u.email
             FROM students s
             JOIN users u ON u.id = s.user_id
             WHERE s.id = ?",
            [$id]
        );
    }

    public function findByStudentNumber(string $number): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM students WHERE student_number = ?",
            [$number]
        );
    }

    /** Get all students (for counselor listings). */
    public function all(): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, u.email
             FROM students s
             JOIN users u ON u.id = s.user_id
             WHERE u.is_active = 1
             ORDER BY s.last_name, s.first_name"
        );
    }

    // ------------------------------------------------------------------
    // Update basic info (students table)
    // ------------------------------------------------------------------

    public function update(int $id, array $data): void
    {
        $allowed = ['first_name','last_name','middle_name','suffix','course','year_level','profile_photo','student_number','is_profile_verified','is_profile_submitted','profile_rejection_reason','profile_rejection_remarks'];
        $set = [];
        $values = [];

        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $set[]    = "$field = ?";
                $values[] = $data[$field];
            }
        }

        if (empty($set)) return;

        $values[] = $id;
        $this->db->query("UPDATE students SET " . implode(', ', $set) . " WHERE id = ?", $values);
    }

    // ------------------------------------------------------------------
    // Full Profile — read from all sub-tables via LEFT JOINs & extra queries
    // ------------------------------------------------------------------

    public function getProfile(int $studentId): ?array
    {
        // 1. Fetch data from 1-to-1 sub-tables
        $row = $this->db->fetchOne(
            "SELECT
                pi.*,
                ec.ec_name, ec.ec_relationship, ec.ec_contact_number,
                ec.guardian_name, ec.guardian_tel, ec.guardian_address,
                mh.sought_counseling, mh.received_therapy, mh.medical_description,
                mh.taking_medications, mh.medication_name, mh.medication_dosage,
                mh.medication_frequency, mh.medication_duration, mh.childhood_experiences,
                eh.educational_background, eh.extra_curricular
             FROM (SELECT ? AS sid) base
             LEFT JOIN student_personal_info      pi ON pi.student_id  = base.sid
             LEFT JOIN student_emergency_contacts ec ON ec.student_id  = base.sid
             LEFT JOIN student_medical_history    mh ON mh.student_id  = base.sid
             LEFT JOIN student_educational_history eh ON eh.student_id = base.sid",
            [$studentId]
        );

        if ($row === null || ($row['id'] === null && $row['ec_name'] === null)) {
            return [];
        }

        // 2. Fetch counselor_reports
        $counselorReport = $this->db->fetchOne("SELECT * FROM counselor_reports WHERE student_id = ?", [$studentId]);
        if ($counselorReport) {
            $row['counselor_notes']     = $counselorReport['notes'];
            $row['counselor_signature'] = $counselorReport['signature'];
            $row['counselor_sig_date']  = $counselorReport['signature_date'];
        } else {
            $row['counselor_notes']     = null;
            $row['counselor_signature'] = null;
            $row['counselor_sig_date']  = null;
        }

        // 3. Fetch student_family_bg and map back to structure for frontend display
        $familyMembers = $this->db->fetchAll("SELECT * FROM student_family_bg WHERE student_id = ?", [$studentId]);
        
        $parentsSpouse = [];
        $siblings = [];

        foreach ($familyMembers as $member) {
            $rel = $member['relationship'];
            if (in_array($rel, ['father', 'mother', 'spouse'])) {
                $parentsSpouse[] = [
                    'relationship' => ucfirst($rel),
                    'name'         => $member['name'],
                    'dob'          => $member['dob'],
                    'educ'         => $member['education'],
                    'mobile'       => $member['mobile'],
                    'occ'          => $member['occupation'],
                    'nat'          => $member['nationality'],
                    'emp'          => $member['employer'],
                    'biz'          => $member['business'],
                    'is_ofw'       => $member['is_ofw'],
                    'income'       => $member['income']
                ];
            } elseif ($rel === 'sibling') {
                $siblings[] = [
                    'name'         => $member['name'],
                    'sex'          => $member['sex'],
                    'dob'          => $member['dob'],
                    'civil_status' => $member['civil_status'],
                    'school'       => $member['school_or_company'], // legacy frontend JS maps 'school'
                    'grade'        => $member['grade_or_year']      // legacy frontend JS maps 'grade'
                ];
            }
        }
        
        // Encode family tables so that getProfileDecoded() decodes them back to arrays consistently
        $row['parents_spouse'] = json_encode($parentsSpouse);
        
        // Encode siblings so that getProfileDecoded() decodes it back to array consistently
        $row['siblings'] = json_encode($siblings);

        return $row;
    }

    public function getProfileDecoded(int $studentId): ?array
    {
        $row = $this->getProfile($studentId);
        if ($row === null) return null;

        foreach (['parents_spouse', 'siblings', 'educational_background'] as $col) {
            if (isset($row[$col]) && is_string($row[$col])) {
                $row[$col] = json_decode($row[$col], true) ?? [];
            }
        }

        return $row;
    }

    // ------------------------------------------------------------------
    // Full Profile — save (upsert) across all sub-tables
    // ------------------------------------------------------------------
    public function saveProfile(int $studentId, array $data): void
    {
        // 1. Handle auto-encoded JSON for simple columns
        foreach (['educational_background'] as $jsonCol) {
            if (isset($data[$jsonCol]) && is_array($data[$jsonCol])) {
                $data[$jsonCol] = json_encode($data[$jsonCol]);
            }
        }

        // 2. Bucket each incoming field into its 1-to-1 target table
        $buckets = [];
        foreach ($data as $field => $value) {
            if (isset(self::TABLE_MAP[$field])) {
                $table = self::TABLE_MAP[$field];
                $buckets[$table][$field] = $value;
            }
        }

        // Upsert 1-to-1 tables
        foreach ($buckets as $table => $fields) {
            $this->upsertSubTable($table, $studentId, $fields);
        }

        // 3. Handle student_family_bg (parents + spouse)
        if (isset($data['parents_spouse'])) {
            $psArr = is_string($data['parents_spouse']) ? json_decode($data['parents_spouse'], true) : $data['parents_spouse'];
            if (!is_array($psArr)) {
                $psArr = [];
            }
            
            // Delete old parents/spouse rows
            $this->db->query("DELETE FROM student_family_bg WHERE student_id = ? AND relationship IN ('father', 'mother', 'spouse')", [$studentId]);
            
            // Insert new rows
            foreach ($psArr as $ps) {
                if (empty(trim((string)($ps['name'] ?? '')))) continue;
                $rel = strtolower($ps['relationship'] ?? '');
                if (!in_array($rel, ['father', 'mother', 'spouse'])) $rel = 'father'; // fallback
                
                $this->db->query(
                    "INSERT INTO student_family_bg (student_id, relationship, name, dob, education, mobile, occupation, nationality, employer, business, is_ofw, income)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    [
                        $studentId,
                        $rel,
                        $ps['name'] ?? null,
                        $ps['dob'] ?? null,
                        $ps['educ'] ?? null,
                        $ps['mobile'] ?? null,
                        $ps['occ'] ?? null,
                        $ps['nat'] ?? null,
                        $ps['emp'] ?? null,
                        $ps['biz'] ?? null,
                        isset($ps['is_ofw']) && $ps['is_ofw'] == '1' ? 1 : 0,
                        $ps['income'] ?? null
                    ]
                );
            }
        }

        // 4. Handle student_family_bg (siblings)
        if (isset($data['siblings'])) {
            $siblingArr = is_string($data['siblings']) ? json_decode($data['siblings'], true) : $data['siblings'];
            if (!is_array($siblingArr)) {
                $siblingArr = [];
            }
            
            // Delete old sibling rows
            $this->db->query("DELETE FROM student_family_bg WHERE student_id = ? AND relationship = 'sibling'", [$studentId]);
            
            // Insert new sibling rows
            foreach ($siblingArr as $sib) {
                if (empty(trim((string)($sib['name'] ?? '')))) continue;
                $this->db->query(
                    "INSERT INTO student_family_bg (student_id, relationship, name, sex, dob, civil_status, school_or_company, grade_or_year)
                     VALUES (?, 'sibling', ?, ?, ?, ?, ?, ?)",
                    [
                        $studentId,
                        $sib['name'] ?? null,
                        $sib['sex'] ?? null,
                        $sib['dob'] ?? null,
                        $sib['civil_status'] ?? null,
                        $sib['school'] ?? null, // using frontend key 'school'
                        $sib['grade'] ?? null   // using frontend key 'grade'
                    ]
                );
            }
        }

        // 5. Handle counselor_reports
        // Only trigger upsert if counselor_notes or signatures are provided 
        // (usually comes from an admin form, but included in the profile scope)
        if (array_key_exists('counselor_notes', $data) || array_key_exists('counselor_signature', $data)) {
            $exists = $this->db->fetchOne("SELECT id FROM counselor_reports WHERE student_id = ?", [$studentId]);
            if ($exists) {
                $this->db->query(
                    "UPDATE counselor_reports SET notes = ?, signature = ?, signature_date = ? WHERE id = ?",
                    [
                        $data['counselor_notes'] ?? null,
                        $data['counselor_signature'] ?? null,
                        $data['counselor_sig_date'] ?? null,
                        $exists['id']
                    ]
                );
            } else {
                $this->db->query(
                    "INSERT INTO counselor_reports (student_id, notes, signature, signature_date) VALUES (?, ?, ?, ?)",
                    [
                        $studentId,
                        $data['counselor_notes'] ?? null,
                        $data['counselor_signature'] ?? null,
                        $data['counselor_sig_date'] ?? null
                    ]
                );
            }
        }
    }

    /**
     * INSERT ... ON DUPLICATE KEY UPDATE for a single sub-table.
     */
    private function upsertSubTable(string $table, int $studentId, array $fields): void
    {
        if (empty($fields)) return;

        $fields['student_id'] = $studentId;

        $cols    = implode(', ', array_keys($fields));
        $blanks  = implode(', ', array_fill(0, count($fields), '?'));
        $updates = implode(', ', array_map(fn($k) => "$k = VALUES($k)", array_keys($fields)));

        $this->db->query(
            "INSERT INTO $table ($cols) VALUES ($blanks)
             ON DUPLICATE KEY UPDATE $updates",
            array_values($fields)
        );
    }
}
