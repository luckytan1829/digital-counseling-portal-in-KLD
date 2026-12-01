<?php
declare(strict_types=1);

/**
 * Presentation Student Data Seeder (May 20, 2026 to October 2, 2026)
 * Digital Guidance Counseling Management System
 */

define('APP_ROOT', dirname(__DIR__));
require APP_ROOT . '/app/Core/Database.php';

use App\Core\Database;

$db = Database::getInstance();
$pdo = $db->getPdo();

echo "Starting presentation dummy data population...\n";

$defaultPassword = password_hash('Password@123', PASSWORD_BCRYPT);

// Array of students to insert
$studentsData = [
    // 1. Finished Sessions
    [
        'user' => [
            'email' => 'mark.bautista@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-05-22 09:15:00',
        ],
        'student' => [
            'student_number' => '2026-00104',
            'first_name' => 'Mark Kevin',
            'last_name' => 'Bautista',
            'middle_name' => 'Cruz',
            'course' => 'BS Information System',
            'year_level' => '1st Year',
            'is_profile_verified' => 1,
            'is_profile_submitted' => 1,
            'created_at' => '2026-05-22 09:30:00',
        ],
        'personal' => [
            'date_of_birth' => '2007-02-18',
            'place_of_birth' => 'Imus, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'A+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Blk 12 Lot 4, Bucandala III, Imus City, Cavite',
            'phone' => '0918-442-1209',
            'number_of_children' => 0,
            'employment_status' => 'Unemployed',
            'company_name' => null,
            'living_arrangement' => 'Living with Parents, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-05-22',
        ],
        'emergency' => [
            'ec_name' => 'Elena Bautista',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0918-442-9901',
            'guardian_name' => 'Danilo Bautista',
            'guardian_tel' => '0918-442-9902',
            'guardian_address' => 'Blk 12 Lot 4, Bucandala III, Imus City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Danilo Bautista', 'dob' => '1975-04-10', 'education' => 'High School Graduate', 'mobile' => '0918-442-9902', 'occupation' => 'Tricycle Driver'],
            ['relationship' => 'mother', 'name' => 'Elena Bautista', 'dob' => '1978-08-22', 'education' => 'College Undergraduate', 'mobile' => '0918-442-9901', 'occupation' => 'Homemaker'],
            ['relationship' => 'sibling', 'name' => 'Renz Bautista', 'dob' => '2010-09-12', 'education' => 'High School', 'mobile' => '0918-442-1111', 'occupation' => 'Student', 'sex' => 'Male', 'grade_or_year' => 'Grade 10'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'No major illness',
            'taking_medications' => 0,
            'childhood_experiences' => 'Academic adjustment and test anxiety',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Imus Pilot Elementary School', 'year' => '2019'],
                ['level' => 'Secondary', 'school' => 'General Emilio Aguinaldo National High School', 'year' => '2023'],
                ['level' => 'Senior High', 'school' => 'Imus National High School', 'year' => '2025'],
            ]),
            'extra_curricular' => 'KLD IT Society, Badminton Club',
        ],
        'request' => [
            'concern_category' => 'Academic Difficulty',
            'concern_detail' => 'Struggling with time management and adjustment to college programming subjects.',
            'preferred_date' => '2026-05-28',
            'preferred_time' => '10:00 AM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Done',
            'counselor_id' => 1,
            'counselor_remarks' => 'Completed all structured counseling sessions on study strategies.',
            'submitted_at' => '2026-05-23 11:00:00',
        ],
        'sessions' => [
            [
                'counselor_id' => 1,
                'session_date' => '2026-05-28 10:00:00',
                'duration_minutes' => 60,
                'concern_category' => 'Academic Difficulty',
                'session_notes' => 'Intake session. Assessed academic challenges and daily routines.',
                'status' => 'Completed',
                'counselor_remarks' => 'Student showed high willingness to adopt a study schedule.',
            ],
            [
                'counselor_id' => 1,
                'session_date' => '2026-06-12 10:00:00',
                'duration_minutes' => 50,
                'concern_category' => 'Academic Difficulty',
                'session_notes' => 'Reviewed Pomodoro technique and stress coping mechanisms.',
                'status' => 'Completed',
                'counselor_remarks' => 'Significant progress in time management.',
            ],
            [
                'counselor_id' => 1,
                'session_date' => '2026-07-10 10:00:00',
                'duration_minutes' => 45,
                'concern_category' => 'Academic Difficulty',
                'session_notes' => 'Concluding evaluation. Prelim exam scores improved.',
                'status' => 'Completed',
                'counselor_remarks' => 'Goals met. Case successfully closed.',
            ],
        ],
    ],

    // 2. Referred by Instructor
    [
        'user' => [
            'email' => 'patricia.delrosario@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-06-15 08:30:00',
        ],
        'student' => [
            'student_number' => '2026-00118',
            'first_name' => 'Patricia May',
            'last_name' => 'Del Rosario',
            'middle_name' => 'Santos',
            'course' => 'BS Psychology',
            'year_level' => '2nd Year',
            'is_profile_verified' => 1,
            'is_profile_submitted' => 1,
            'created_at' => '2026-06-15 09:00:00',
        ],
        'personal' => [
            'date_of_birth' => '2005-11-04',
            'place_of_birth' => 'Bacoor, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'B+',
            'nationality' => 'Filipino',
            'religion' => 'Born Again Christian',
            'language_spoken' => 'Filipino, English',
            'address' => 'Molino III, Bacoor City, Cavite',
            'phone' => '0927-310-8842',
            'number_of_children' => 0,
            'employment_status' => 'Employed (Part-time BPO Agent)',
            'company_name' => 'TaskUs Imus',
            'living_arrangement' => 'Living with Parents, Rented Apartment',
            'hh_persons' => 3,
            'hh_family_members' => 3,
            'hh_others' => 0,
            'signature_date' => '2026-06-15',
        ],
        'emergency' => [
            'ec_name' => 'Arthur Del Rosario',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0927-310-1122',
            'guardian_name' => 'Arthur Del Rosario',
            'guardian_tel' => '0927-310-1122',
            'guardian_address' => 'Molino III, Bacoor City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Arthur Del Rosario', 'dob' => '1976-05-14', 'education' => 'College Graduate', 'mobile' => '0927-310-1122', 'occupation' => 'Sales Supervisor'],
            ['relationship' => 'mother', 'name' => 'Corazon Del Rosario', 'dob' => '1977-10-02', 'education' => 'College Graduate', 'mobile' => '0927-310-3344', 'occupation' => 'Accounting Clerk'],
        ],
        'medical' => [
            'sought_counseling' => 1,
            'received_therapy' => 0,
            'medical_description' => 'Sleep deprivation and fatigue due to graveyard work shifts',
            'taking_medications' => 0,
            'childhood_experiences' => 'High personal standards, pressure as only child',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Molino Elementary School', 'year' => '2018'],
                ['level' => 'Secondary', 'school' => 'Bacoor National High School', 'year' => '2022'],
                ['level' => 'Senior High', 'school' => 'University of Perpetual Help Molino', 'year' => '2024'],
            ]),
            'extra_curricular' => 'Psychology Guild, KLD Choir',
        ],
        'request' => [
            'concern_category' => 'Other',
            'concern_detail' => 'Instructor Referral: Referred by Prof. J. Cruz due to noticeable fatigue, missing morning submissions, and signs of burnout.',
            'preferred_date' => '2026-06-25',
            'preferred_time' => '02:00 PM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Approved',
            'counselor_id' => 2,
            'counselor_remarks' => 'Faculty referral accepted. Scheduled for lifestyle and wellness coaching.',
            'submitted_at' => '2026-06-20 14:00:00',
        ],
        'sessions' => [
            [
                'counselor_id' => 2,
                'session_date' => '2026-06-25 14:00:00',
                'duration_minutes' => 60,
                'concern_category' => 'Personal/Family',
                'session_notes' => 'Faculty Referral intake session. Student discussed balancing night shift BPO work with 8 AM classes.',
                'status' => 'Ongoing',
                'counselor_remarks' => 'Assisted with sleep schedule adjustment and study load prioritization.',
            ],
        ],
    ],

    // 3. Finished Sessions (Angela Santos)
    [
        'user' => [
            'email' => 'angela.santos@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-07-08 10:15:00',
        ],
        'student' => [
            'student_number' => '2026-00125',
            'first_name' => 'Angela Marie',
            'last_name' => 'Santos',
            'middle_name' => 'Dela Cruz',
            'course' => 'BS Information System',
            'year_level' => '1st Year',
            'is_profile_verified' => 1,
            'is_profile_submitted' => 1,
            'created_at' => '2026-07-08 10:30:00',
        ],
        'personal' => [
            'date_of_birth' => '2008-03-14',
            'place_of_birth' => 'Dasmariñas, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'O+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Salawag, Dasmariñas City, Cavite',
            'phone' => '0917-555-0101',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-07-08',
        ],
        'emergency' => [
            'ec_name' => 'Maria Santos',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0917-555-1101',
            'guardian_name' => 'Roberto Santos',
            'guardian_tel' => '0917-555-1102',
            'guardian_address' => 'Salawag, Dasmariñas City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Roberto Santos', 'dob' => '1979-02-10', 'education' => 'College Graduate', 'mobile' => '0917-555-1102', 'occupation' => 'Electrician'],
            ['relationship' => 'mother', 'name' => 'Maria Santos', 'dob' => '1982-05-18', 'education' => 'College Graduate', 'mobile' => '0917-555-1101', 'occupation' => 'Teacher'],
            ['relationship' => 'sibling', 'name' => 'Joshua Santos', 'dob' => '2012-07-04', 'education' => 'Student, Grade 9', 'mobile' => '0917-555-3322', 'occupation' => 'Student', 'sex' => 'Male', 'grade_or_year' => 'Grade 9'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good health',
            'taking_medications' => 0,
            'childhood_experiences' => 'School Problems / Peer adjustment in new environment',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Salawag Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Dasmariñas Integrated High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Dasmariñas Integrated High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Volleyball, Red Cross Youth',
        ],
        'request' => [
            'concern_category' => 'Personal/Family',
            'concern_detail' => 'Transition difficulties to university routine, self-doubt regarding college course choice.',
            'preferred_date' => '2026-07-15',
            'preferred_time' => '01:00 PM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Done',
            'counselor_id' => 1,
            'counselor_remarks' => 'Completed guidance sessions. Student is well-adjusted and confident.',
            'submitted_at' => '2026-07-09 13:00:00',
        ],
        'sessions' => [
            [
                'counselor_id' => 1,
                'session_date' => '2026-07-15 13:00:00',
                'duration_minutes' => 60,
                'concern_category' => 'Personal/Family',
                'session_notes' => 'Explored career expectations and personal goals in BS Information System.',
                'status' => 'Completed',
                'counselor_remarks' => 'Student validated interest in system development.',
            ],
            [
                'counselor_id' => 1,
                'session_date' => '2026-09-08 13:00:00',
                'duration_minutes' => 45,
                'concern_category' => 'Personal/Family',
                'session_notes' => 'Follow-up check after midterms. High academic satisfaction reported.',
                'status' => 'Completed',
                'counselor_remarks' => 'Session finished successfully. No further follow-up required.',
            ],
        ],
    ],

    // 4. For Follow-Up
    [
        'user' => [
            'email' => 'jc.mendoza@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-08-12 14:00:00',
        ],
        'student' => [
            'student_number' => '2026-00142',
            'first_name' => 'John Carlos',
            'last_name' => 'Mendoza',
            'middle_name' => 'Alcantara',
            'course' => 'BS Accountancy',
            'year_level' => '2nd Year',
            'is_profile_verified' => 1,
            'is_profile_submitted' => 1,
            'created_at' => '2026-08-12 14:20:00',
        ],
        'personal' => [
            'date_of_birth' => '2007-08-22',
            'place_of_birth' => 'Trece Martires, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'O-',
            'nationality' => 'Filipino',
            'religion' => 'Iglesia ni Cristo',
            'language_spoken' => 'Filipino, English',
            'address' => 'Brgy. San Agustin, Trece Martires City, Cavite',
            'phone' => '0919-883-4512',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living with Mother and Sibling',
            'hh_persons' => 3,
            'hh_family_members' => 3,
            'hh_others' => 0,
            'signature_date' => '2026-08-12',
        ],
        'emergency' => [
            'ec_name' => 'Teresa Mendoza',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0919-883-7744',
            'guardian_name' => 'Teresa Mendoza',
            'guardian_tel' => '0919-883-7744',
            'guardian_address' => 'Brgy. San Agustin, Trece Martires City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Carlos Mendoza', 'dob' => '1974-03-12', 'education' => 'College Graduate', 'mobile' => '0919-883-0001', 'occupation' => 'Civil Engineer (OFW)', 'is_ofw' => 1],
            ['relationship' => 'mother', 'name' => 'Teresa Mendoza', 'dob' => '1978-06-19', 'education' => 'College Graduate', 'mobile' => '0919-883-7744', 'occupation' => 'Store Owner'],
            ['relationship' => 'sibling', 'name' => 'Carmina Mendoza', 'dob' => '2004-11-09', 'education' => 'College Graduate', 'mobile' => '0919-883-2211', 'occupation' => 'Junior Accountant', 'sex' => 'Female'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Recurrent tension headaches during exam weeks',
            'taking_medications' => 0,
            'childhood_experiences' => 'High pressure to meet family expectations in accounting',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Trece Martires Elementary School', 'year' => '2019'],
                ['level' => 'Secondary', 'school' => 'Trece Martires National High School', 'year' => '2023'],
                ['level' => 'Senior High', 'school' => 'Cavite State University SHS', 'year' => '2025'],
            ]),
            'extra_curricular' => 'Junior Philippine Institute of Accountants (JPIA), Chess Club',
        ],
        'request' => [
            'concern_category' => 'Academic Difficulty',
            'concern_detail' => 'Experiencing severe qualifying exam stress and fear of failing retention grade in BSA.',
            'preferred_date' => '2026-09-18',
            'preferred_time' => '11:00 AM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Urgent',
            'status' => 'Approved',
            'counselor_id' => 1,
            'counselor_remarks' => 'Intake completed. Ongoing follow-up scheduled for qualifying exam preparation.',
            'submitted_at' => '2026-09-15 08:30:00',
        ],
        'sessions' => [
            [
                'counselor_id' => 1,
                'session_date' => '2026-09-18 11:00:00',
                'duration_minutes' => 60,
                'concern_category' => 'Academic Difficulty',
                'session_notes' => 'Exam stress intake. Practiced cognitive reframing and deep breathing for tension headaches.',
                'status' => 'For Follow-up',
                'counselor_remarks' => 'Follow-up scheduled on October 10 to review mock exam stress levels.',
            ],
        ],
    ],

    // 5. Referred by Friend
    [
        'user' => [
            'email' => 'janine.ramirez@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-08-29 11:20:00',
        ],
        'student' => [
            'student_number' => '2026-00159',
            'first_name' => 'Janine Chloe',
            'last_name' => 'Ramirez',
            'middle_name' => 'Flores',
            'course' => 'BS Nursing',
            'year_level' => '1st Year',
            'is_profile_verified' => 1,
            'is_profile_submitted' => 1,
            'created_at' => '2026-08-29 11:45:00',
        ],
        'personal' => [
            'date_of_birth' => '2007-12-19',
            'place_of_birth' => 'Silang, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'AB+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Biga I, Silang, Cavite',
            'phone' => '0995-123-7789',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living with Extended Family',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-08-29',
        ],
        'emergency' => [
            'ec_name' => 'Remedios Ramirez',
            'ec_relationship' => 'Grandmother',
            'ec_contact_number' => '0995-123-0011',
            'guardian_name' => 'Ferdinand Ramirez',
            'guardian_tel' => '0995-123-4455',
            'guardian_address' => 'Biga I, Silang, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Ferdinand Ramirez', 'dob' => '1980-04-05', 'education' => 'High School', 'mobile' => '0995-123-4455', 'occupation' => 'Farmer'],
            ['relationship' => 'mother', 'name' => 'Jocelyn Ramirez (Deceased)', 'dob' => '1982-01-12', 'education' => 'High School', 'mobile' => 'N/A', 'occupation' => 'N/A'],
            ['relationship' => 'sibling', 'name' => 'Kevin Ramirez', 'dob' => '2014-06-18', 'education' => 'Grade 7', 'mobile' => 'N/A', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Grief and occasional emotional numbness',
            'taking_medications' => 0,
            'childhood_experiences' => 'Loss of mother during pandemic; coping with family adjustments',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Silang Central School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'General Vito Belarmino National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Silang National High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Art & Digital Media Club',
        ],
        'request' => [
            'concern_category' => 'Mental Health',
            'concern_detail' => 'Friend Referral (encouraged by classmate Angela Santos): Seeking guidance regarding grief processing and emotional isolation.',
            'preferred_date' => '2026-09-05',
            'preferred_time' => '03:00 PM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Approved',
            'counselor_id' => 1,
            'counselor_remarks' => 'Referred to student grief support network after initial session.',
            'submitted_at' => '2026-09-01 10:00:00',
        ],
        'sessions' => [
            [
                'counselor_id' => 1,
                'session_date' => '2026-09-05 15:00:00',
                'duration_minutes' => 60,
                'concern_category' => 'Mental Health',
                'session_notes' => 'Friend referral intake. Explored grief stages and safe emotional outlets.',
                'status' => 'Referred',
                'counselor_remarks' => 'Referred to KLD Peer Facilitators and external grief counseling resources.',
            ],
        ],
    ],

    // 6. Profile Rejected
    [
        'user' => [
            'email' => 'christian.alcantara@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-09-14 09:10:00',
        ],
        'student' => [
            'student_number' => '2026-00173',
            'first_name' => 'Christian Paul',
            'last_name' => 'Alcantara',
            'middle_name' => 'Navarro',
            'course' => 'BS Information Technology',
            'year_level' => '1st Year',
            'is_profile_verified' => -1, // REJECTED
            'is_profile_submitted' => 1,
            'profile_rejection_reason' => 'Incomplete/Invalid Submission',
            'profile_rejection_remarks' => 'Please re-upload a clear copy of your Certificate of Registration (COR) or Student ID and provide a valid e-signature in the personal information section.',
            'created_at' => '2026-09-14 09:30:00',
        ],
        'personal' => [
            'date_of_birth' => '2007-01-05',
            'place_of_birth' => 'General Trias, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'B-',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Brgy. Manggahan, General Trias City, Cavite',
            'phone' => '0908-765-4321',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 5,
            'hh_family_members' => 5,
            'hh_others' => 0,
            'signature_date' => '2026-09-14',
        ],
        'emergency' => [
            'ec_name' => 'Gary Alcantara',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0908-765-8899',
            'guardian_name' => 'Gary Alcantara',
            'guardian_tel' => '0908-765-8899',
            'guardian_address' => 'Brgy. Manggahan, General Trias City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Gary Alcantara', 'dob' => '1981-08-11', 'education' => 'Vocational', 'mobile' => '0908-765-8899', 'occupation' => 'Auto Mechanic'],
            ['relationship' => 'mother', 'name' => 'Cynthia Alcantara', 'dob' => '1983-03-24', 'education' => 'High School', 'mobile' => '0908-765-1122', 'occupation' => 'Caregiver'],
            ['relationship' => 'sibling', 'name' => 'Kyle Alcantara', 'dob' => '2011-12-05', 'education' => 'High School', 'mobile' => '0908-765-3344', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Asthma (controlled)',
            'taking_medications' => 0,
            'childhood_experiences' => 'Sibling rivalry and stress over tech equipment needs',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Manggahan Elementary School', 'year' => '2019'],
                ['level' => 'Secondary', 'school' => 'Governor Ferrer Memorial National High School', 'year' => '2023'],
                ['level' => 'Senior High', 'school' => 'Gen. Trias Senior High', 'year' => '2025'],
            ]),
            'extra_curricular' => 'Esports Club, Basketball Club',
        ],
        'request' => null,
        'sessions' => [],
    ],

    // 7. Not Yet Verified (Pending Verification)
    [
        'user' => [
            'email' => 'bea.villanueva@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-09-26 13:40:00',
        ],
        'student' => [
            'student_number' => '2026-00188',
            'first_name' => 'Bea Nicole',
            'last_name' => 'Villanueva',
            'middle_name' => 'Ocampo',
            'course' => 'BS Midwifery',
            'year_level' => '1st Year',
            'is_profile_verified' => 0, // PENDING VERIFICATION
            'is_profile_submitted' => 1, // SUBMITTED
            'profile_rejection_reason' => null,
            'profile_rejection_remarks' => null,
            'created_at' => '2026-09-26 14:00:00',
        ],
        'personal' => [
            'date_of_birth' => '2008-05-30',
            'place_of_birth' => 'Kawit, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'A-',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Binakayan, Kawit, Cavite',
            'phone' => '0945-890-1234',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 3,
            'hh_family_members' => 3,
            'hh_others' => 0,
            'signature_date' => '2026-09-26',
        ],
        'emergency' => [
            'ec_name' => 'Rebecca Villanueva',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0945-890-5678',
            'guardian_name' => 'Manuel Villanueva',
            'guardian_tel' => '0945-890-9900',
            'guardian_address' => 'Binakayan, Kawit, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Manuel Villanueva', 'dob' => '1977-09-02', 'education' => 'College Graduate', 'mobile' => '0945-890-9900', 'occupation' => 'Seaman', 'is_ofw' => 1],
            ['relationship' => 'mother', 'name' => 'Rebecca Villanueva', 'dob' => '1979-11-20', 'education' => 'College Graduate', 'mobile' => '0945-890-5678', 'occupation' => 'Nurse'],
            ['relationship' => 'sibling', 'name' => 'Chloe Villanueva', 'dob' => '2010-04-14', 'education' => 'Grade 11', 'mobile' => '0945-890-2211', 'occupation' => 'Student', 'sex' => 'Female'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Normal health',
            'taking_medications' => 0,
            'childhood_experiences' => 'Anxiety regarding first clinical patient interaction',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Kawit Central School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Emiliano Tria Tirona Memorial National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Kawit Senior High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Red Cross Youth, Nursing & Midwifery Society',
        ],
        'request' => null,
        'sessions' => [],
    ],

    // 8. Registered Only (Draft profile)
    [
        'user' => [
            'email' => 'ethan.salazar@kld.edu.ph',
            'role' => 'student',
            'is_verified' => 1,
            'is_active' => 1,
            'created_at' => '2026-10-02 16:20:00',
        ],
        'student' => [
            'student_number' => '2026-00201',
            'first_name' => 'Ethan Dave',
            'last_name' => 'Salazar',
            'middle_name' => 'Gomez',
            'course' => 'BS Civil Engineering',
            'year_level' => '1st Year',
            'is_profile_verified' => 0, // NOT VERIFIED
            'is_profile_submitted' => 0, // DRAFT / REGISTERED ONLY
            'profile_rejection_reason' => null,
            'profile_rejection_remarks' => null,
            'created_at' => '2026-10-02 16:30:00',
        ],
        'personal' => [
            'date_of_birth' => '2007-10-10',
            'place_of_birth' => 'Dasmariñas, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'O+',
            'nationality' => 'Filipino',
            'religion' => 'Christian',
            'language_spoken' => 'Filipino, English',
            'address' => 'Brgy. Sampaloc 1, Dasmariñas City, Cavite',
            'phone' => '0966-234-9876',
            'number_of_children' => 0,
            'employment_status' => null,
            'company_name' => null,
            'living_arrangement' => 'Living Together',
            'hh_persons' => 3,
            'hh_family_members' => 3,
            'hh_others' => 0,
            'signature_date' => null,
        ],
        'emergency' => [
            'ec_name' => 'Dennis Salazar',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0966-234-1122',
            'guardian_name' => 'Dennis Salazar',
            'guardian_tel' => '0966-234-1122',
            'guardian_address' => 'Brgy. Sampaloc 1, Dasmariñas City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Dennis Salazar', 'dob' => '1978-02-14', 'education' => 'College Graduate', 'mobile' => '0966-234-1122', 'occupation' => 'Contractor'],
            ['relationship' => 'mother', 'name' => 'Marivic Salazar', 'dob' => '1980-06-25', 'education' => 'College Graduate', 'mobile' => '0966-234-3344', 'occupation' => 'Office Administrator'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => null,
            'taking_medications' => 0,
            'childhood_experiences' => null,
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Dasmariñas Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Dasmariñas National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'KLD SHS Department', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Basketball, Gaming Club',
        ],
        'request' => null,
        'sessions' => [],
    ],
];

foreach ($studentsData as $idx => $data) {
    $email = $data['user']['email'];
    $sNum = $data['student']['student_number'];
    
    // Check if user already exists
    $existingUser = $db->fetchOne('SELECT id FROM users WHERE email = ?', [$email]);
    if ($existingUser) {
        $userId = (int) $existingUser['id'];
        $db->query(
            'UPDATE users SET password_hash = ?, is_verified = ?, is_active = ?, created_at = ? WHERE id = ?',
            [$defaultPassword, $data['user']['is_verified'], $data['user']['is_active'], $data['user']['created_at'], $userId]
        );
    } else {
        $db->query(
            'INSERT INTO users (email, password_hash, role, is_verified, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?)',
            [$email, $defaultPassword, 'student', $data['user']['is_verified'], $data['user']['is_active'], $data['user']['created_at']]
        );
        $userId = (int) $db->lastInsertId();
    }

    // Check student record
    $existingStudent = $db->fetchOne('SELECT id FROM students WHERE student_number = ? OR user_id = ?', [$sNum, $userId]);
    if ($existingStudent) {
        $studentId = (int) $existingStudent['id'];
        $db->query(
            'UPDATE students SET 
                user_id = ?,
                student_number = ?,
                first_name = ?,
                last_name = ?,
                middle_name = ?,
                course = ?,
                year_level = ?,
                is_profile_verified = ?,
                is_profile_submitted = ?,
                profile_rejection_reason = ?,
                profile_rejection_remarks = ?,
                created_at = ?
             WHERE id = ?',
            [
                $userId,
                $sNum,
                $data['student']['first_name'],
                $data['student']['last_name'],
                $data['student']['middle_name'],
                $data['student']['course'],
                $data['student']['year_level'],
                $data['student']['is_profile_verified'],
                $data['student']['is_profile_submitted'],
                $data['student']['profile_rejection_reason'] ?? null,
                $data['student']['profile_rejection_remarks'] ?? null,
                $data['student']['created_at'],
                $studentId
            ]
        );
    } else {
        $db->query(
            'INSERT INTO students (
                user_id, student_number, first_name, last_name, middle_name,
                course, year_level, is_profile_verified, is_profile_submitted,
                profile_rejection_reason, profile_rejection_remarks, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $userId,
                $sNum,
                $data['student']['first_name'],
                $data['student']['last_name'],
                $data['student']['middle_name'],
                $data['student']['course'],
                $data['student']['year_level'],
                $data['student']['is_profile_verified'],
                $data['student']['is_profile_submitted'],
                $data['student']['profile_rejection_reason'] ?? null,
                $data['student']['profile_rejection_remarks'] ?? null,
                $data['student']['created_at']
            ]
        );
        $studentId = (int) $db->lastInsertId();
    }

    // Personal Info
    $p = $data['personal'];
    $db->query('DELETE FROM student_personal_info WHERE student_id = ?', [$studentId]);
    $db->query(
        'INSERT INTO student_personal_info (
            student_id, date_of_birth, place_of_birth, gender, civil_status,
            blood_type, nationality, religion, language_spoken, address,
            phone, number_of_children, employment_status, company_name,
            living_arrangement, hh_persons, hh_family_members, hh_others,
            signature_date, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $studentId, $p['date_of_birth'], $p['place_of_birth'], $p['gender'], $p['civil_status'],
            $p['blood_type'], $p['nationality'], $p['religion'], $p['language_spoken'], $p['address'],
            $p['phone'], $p['number_of_children'], $p['employment_status'], $p['company_name'],
            $p['living_arrangement'], $p['hh_persons'], $p['hh_family_members'], $p['hh_others'],
            $p['signature_date'], $data['student']['created_at']
        ]
    );

    // Emergency Contacts
    $e = $data['emergency'];
    $db->query('DELETE FROM student_emergency_contacts WHERE student_id = ?', [$studentId]);
    $db->query(
        'INSERT INTO student_emergency_contacts (
            student_id, ec_name, ec_relationship, ec_contact_number,
            guardian_name, guardian_tel, guardian_address, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $studentId, $e['ec_name'], $e['ec_relationship'], $e['ec_contact_number'],
            $e['guardian_name'], $e['guardian_tel'], $e['guardian_address'], $data['student']['created_at']
        ]
    );

    // Family Background
    $db->query('DELETE FROM student_family_bg WHERE student_id = ?', [$studentId]);
    foreach ($data['family'] as $f) {
        $db->query(
            'INSERT INTO student_family_bg (
                student_id, relationship, name, dob, education, mobile, occupation,
                is_ofw, sex, grade_or_year, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $studentId,
                $f['relationship'],
                $f['name'],
                $f['dob'] ?? null,
                $f['education'] ?? null,
                $f['mobile'] ?? null,
                $f['occupation'] ?? null,
                $f['is_ofw'] ?? 0,
                $f['sex'] ?? null,
                $f['grade_or_year'] ?? null,
                $data['student']['created_at']
            ]
        );
    }

    // Medical History
    $m = $data['medical'];
    $db->query('DELETE FROM student_medical_history WHERE student_id = ?', [$studentId]);
    $db->query(
        'INSERT INTO student_medical_history (
            student_id, sought_counseling, received_therapy, medical_description,
            taking_medications, childhood_experiences, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?)',
        [
            $studentId, $m['sought_counseling'], $m['received_therapy'], $m['medical_description'],
            $m['taking_medications'], $m['childhood_experiences'], $data['student']['created_at']
        ]
    );

    // Educational History
    $ed = $data['education'];
    $db->query('DELETE FROM student_educational_history WHERE student_id = ?', [$studentId]);
    $db->query(
        'INSERT INTO student_educational_history (
            student_id, educational_background, extra_curricular, created_at
        ) VALUES (?, ?, ?, ?)',
        [
            $studentId, $ed['educational_background'], $ed['extra_curricular'], $data['student']['created_at']
        ]
    );

    // Counseling Request & Sessions
    if (!empty($data['request'])) {
        $req = $data['request'];
        $db->query('DELETE FROM counseling_requests WHERE student_id = ?', [$studentId]);
        $db->query(
            'INSERT INTO counseling_requests (
                student_id, counselor_id, concern_category, concern_detail,
                preferred_date, preferred_time, mode_of_session, urgency,
                status, counselor_remarks, submitted_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $studentId,
                $req['counselor_id'],
                $req['concern_category'],
                $req['concern_detail'],
                $req['preferred_date'],
                $req['preferred_time'],
                $req['mode_of_session'],
                $req['urgency'],
                $req['status'],
                $req['counselor_remarks'],
                $req['submitted_at']
            ]
        );
        $requestId = (int) $db->lastInsertId();

        // Sessions
        $db->query('DELETE FROM sessions WHERE student_id = ?', [$studentId]);
        if (!empty($data['sessions'])) {
            foreach ($data['sessions'] as $s) {
                $db->query(
                    'INSERT INTO sessions (
                        request_id, student_id, counselor_id, session_date,
                        duration_minutes, concern_category, session_notes,
                        status, counselor_remarks, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $requestId,
                        $studentId,
                        $s['counselor_id'],
                        $s['session_date'],
                        $s['duration_minutes'],
                        $s['concern_category'],
                        $s['session_notes'],
                        $s['status'],
                        $s['counselor_remarks'],
                        $s['session_date']
                    ]
                );
            }
        }
    }

    echo "✓ Processed Student: {$data['student']['first_name']} {$data['student']['last_name']} ({$sNum})\n";
}

echo "\nAll presentation student records populated successfully!\n";
