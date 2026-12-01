<?php
declare(strict_types=1);

/**
 * Seed 11 Additional Pending Students (Profile Pending Verification & Pending Requests)
 * Date Range: September 20 to October 02, 2026
 */

define('APP_ROOT', dirname(__DIR__));
require APP_ROOT . '/app/Core/Database.php';

use App\Core\Database;

$db = Database::getInstance();
$pdo = $db->getPdo();

echo "Seeding additional pending students...\n";

$defaultPassword = password_hash('Password@123', PASSWORD_BCRYPT);

$pendingStudents = [
    [
        'email' => 'joshua.dizon@kld.edu.ph',
        'student_number' => '2026-00190',
        'first_name' => 'Joshua Rafael',
        'last_name' => 'Dizon',
        'middle_name' => 'Aquino',
        'course' => 'BS Information Technology',
        'year_level' => '1st Year',
        'created_at' => '2026-09-27 08:30:00',
        'personal' => [
            'date_of_birth' => '2007-07-15',
            'place_of_birth' => 'Dasmariñas, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'O+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Blk 5 Lot 12, Area C, Dasmariñas City, Cavite',
            'phone' => '0917-111-2233',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-09-27',
        ],
        'emergency' => [
            'ec_name' => 'Rolando Dizon',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0917-111-9988',
            'guardian_name' => 'Rolando Dizon',
            'guardian_tel' => '0917-111-9988',
            'guardian_address' => 'Blk 5 Lot 12, Area C, Dasmariñas City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Rolando Dizon', 'dob' => '1976-03-21', 'education' => 'College Graduate', 'mobile' => '0917-111-9988', 'occupation' => 'Technician'],
            ['relationship' => 'mother', 'name' => 'Rowena Dizon', 'dob' => '1978-11-05', 'education' => 'College Graduate', 'mobile' => '0917-111-4455', 'occupation' => 'Admin Assistant'],
            ['relationship' => 'sibling', 'name' => 'Lance Dizon', 'dob' => '2011-09-14', 'education' => 'High School', 'mobile' => '0917-111-7788', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good health',
            'taking_medications' => 0,
            'childhood_experiences' => 'Anxiety regarding programming coursework',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Dasmariñas Bagong Bayan Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Dasmariñas East Integrated High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Dasmariñas East Integrated High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Robotics Club, Esports Guild',
        ],
        'request' => [
            'concern_category' => 'Academic Difficulty',
            'concern_detail' => 'Seeking counseling for subject adjustment and study schedule planning.',
            'preferred_date' => '2026-10-06',
            'preferred_time' => '09:00 AM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Pending',
            'submitted_at' => '2026-09-27 10:00:00',
        ],
    ],
    [
        'email' => 'samantha.castro@kld.edu.ph',
        'student_number' => '2026-00191',
        'first_name' => 'Samantha Faye',
        'last_name' => 'Castro',
        'middle_name' => 'Valdez',
        'course' => 'BS Accountancy',
        'year_level' => '1st Year',
        'created_at' => '2026-09-28 09:15:00',
        'personal' => [
            'date_of_birth' => '2008-01-20',
            'place_of_birth' => 'Imus, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'A+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Phase 2, Anabu II-D, Imus City, Cavite',
            'phone' => '0928-222-3344',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-09-28',
        ],
        'emergency' => [
            'ec_name' => 'Lourdes Castro',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0928-222-8877',
            'guardian_name' => 'Ferdinand Castro',
            'guardian_tel' => '0928-222-6655',
            'guardian_address' => 'Phase 2, Anabu II-D, Imus City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Ferdinand Castro', 'dob' => '1975-06-12', 'education' => 'College Graduate', 'mobile' => '0928-222-6655', 'occupation' => 'Accountant'],
            ['relationship' => 'mother', 'name' => 'Lourdes Castro', 'dob' => '1977-09-30', 'education' => 'College Graduate', 'mobile' => '0928-222-8877', 'occupation' => 'Bank Officer'],
            ['relationship' => 'sibling', 'name' => 'Hannah Castro', 'dob' => '2010-04-02', 'education' => 'High School', 'mobile' => '0928-222-1100', 'occupation' => 'Student', 'sex' => 'Female'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'None',
            'taking_medications' => 0,
            'childhood_experiences' => 'Parental pressure for high academic marks',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Anabu II Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Imus National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Imus National High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Junior Accountants Guild, Debate Society',
        ],
        'request' => [
            'concern_category' => 'Mental Health',
            'concern_detail' => 'High stress levels and panic before quizzes.',
            'preferred_date' => '2026-10-07',
            'preferred_time' => '01:30 PM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Pending',
            'submitted_at' => '2026-09-28 11:30:00',
        ],
    ],
    [
        'email' => 'gabriel.ocampo@kld.edu.ph',
        'student_number' => '2026-00192',
        'first_name' => 'Gabriel James',
        'last_name' => 'Ocampo',
        'middle_name' => 'Reyes',
        'course' => 'BS Nursing',
        'year_level' => '2nd Year',
        'created_at' => '2026-09-28 14:00:00',
        'personal' => [
            'date_of_birth' => '2006-09-08',
            'place_of_birth' => 'Bacoor, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'B+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Habay II, Bacoor City, Cavite',
            'phone' => '0939-333-4455',
            'number_of_children' => 0,
            'employment_status' => 'Part-time Freelance',
            'company_name' => 'Self-Employed',
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 3,
            'hh_family_members' => 3,
            'hh_others' => 0,
            'signature_date' => '2026-09-28',
        ],
        'emergency' => [
            'ec_name' => 'Theresa Ocampo',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0939-333-9900',
            'guardian_name' => 'Theresa Ocampo',
            'guardian_tel' => '0939-333-9900',
            'guardian_address' => 'Habay II, Bacoor City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Nestor Ocampo (Deceased)', 'dob' => '1973-05-18', 'education' => 'College Graduate', 'mobile' => 'N/A', 'occupation' => 'N/A'],
            ['relationship' => 'mother', 'name' => 'Theresa Ocampo', 'dob' => '1976-12-04', 'education' => 'College Graduate', 'mobile' => '0939-333-9900', 'occupation' => 'Nurse'],
            ['relationship' => 'sibling', 'name' => 'Beatrice Ocampo', 'dob' => '2009-02-28', 'education' => 'High School', 'mobile' => '0939-333-1122', 'occupation' => 'Student', 'sex' => 'Female'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Migraine episodes',
            'taking_medications' => 0,
            'childhood_experiences' => 'Loss of father during high school',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Bacoor Elementary School', 'year' => '2019'],
                ['level' => 'Secondary', 'school' => 'Bacoor National High School', 'year' => '2023'],
                ['level' => 'Senior High', 'school' => 'St. Dominic College SHS', 'year' => '2025'],
            ]),
            'extra_curricular' => 'CS Code Guild, Math Society',
        ],
        'request' => null,
    ],
    [
        'email' => 'hannah.navarro@kld.edu.ph',
        'student_number' => '2026-00193',
        'first_name' => 'Hannah Marie',
        'last_name' => 'Navarro',
        'middle_name' => 'Gomez',
        'course' => 'BS Psychology',
        'year_level' => '1st Year',
        'created_at' => '2026-09-29 08:40:00',
        'personal' => [
            'date_of_birth' => '2008-04-11',
            'place_of_birth' => 'General Trias, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'AB+',
            'nationality' => 'Filipino',
            'religion' => 'Christian',
            'language_spoken' => 'Filipino, English',
            'address' => 'San Francisco, General Trias City, Cavite',
            'phone' => '0947-444-5566',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-09-29',
        ],
        'emergency' => [
            'ec_name' => 'Eduardo Navarro',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0947-444-9911',
            'guardian_name' => 'Eduardo Navarro',
            'guardian_tel' => '0947-444-9911',
            'guardian_address' => 'San Francisco, General Trias City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Eduardo Navarro', 'dob' => '1977-01-15', 'education' => 'College Graduate', 'mobile' => '0947-444-9911', 'occupation' => 'Logistics Officer'],
            ['relationship' => 'mother', 'name' => 'Cynthia Navarro', 'dob' => '1980-07-22', 'education' => 'College Graduate', 'mobile' => '0947-444-8822', 'occupation' => 'Public School Teacher'],
            ['relationship' => 'sibling', 'name' => 'David Navarro', 'dob' => '2012-10-18', 'education' => 'Grade 8', 'mobile' => '0947-444-3311', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good health',
            'taking_medications' => 0,
            'childhood_experiences' => 'Social anxiety in large classroom presentations',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'General Trias Central School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Gov. Ferrer Memorial National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Gov. Ferrer Memorial SHS', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Psychology Society, Peer Counselor Trainee',
        ],
        'request' => [
            'concern_category' => 'Personal/Family',
            'concern_detail' => 'Overcoming social anxiety during speech and group recitations.',
            'preferred_date' => '2026-10-08',
            'preferred_time' => '10:30 AM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Pending',
            'submitted_at' => '2026-09-29 10:15:00',
        ],
    ],
    [
        'email' => 'miguel.ramos@kld.edu.ph',
        'student_number' => '2026-00194',
        'first_name' => 'Miguel Antonio',
        'last_name' => 'Ramos',
        'middle_name' => 'Santos',
        'course' => 'BS Civil Engineering',
        'year_level' => '1st Year',
        'created_at' => '2026-09-29 15:30:00',
        'personal' => [
            'date_of_birth' => '2007-05-19',
            'place_of_birth' => 'Dasmariñas, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'O+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Brgy. San Jose, Dasmariñas City, Cavite',
            'phone' => '0956-555-6677',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 5,
            'hh_family_members' => 5,
            'hh_others' => 0,
            'signature_date' => '2026-09-29',
        ],
        'emergency' => [
            'ec_name' => 'Antonio Ramos',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0956-555-1122',
            'guardian_name' => 'Antonio Ramos',
            'guardian_tel' => '0956-555-1122',
            'guardian_address' => 'Brgy. San Jose, Dasmariñas City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Antonio Ramos', 'dob' => '1974-08-09', 'education' => 'College Graduate', 'mobile' => '0956-555-1122', 'occupation' => 'Site Engineer'],
            ['relationship' => 'mother', 'name' => 'Maricel Ramos', 'dob' => '1976-02-14', 'education' => 'College Graduate', 'mobile' => '0956-555-3344', 'occupation' => 'Businesswoman'],
            ['relationship' => 'sibling', 'name' => 'Patricia Ramos', 'dob' => '2005-03-21', 'education' => 'College Student', 'mobile' => '0956-555-4433', 'occupation' => 'Student', 'sex' => 'Female'],
            ['relationship' => 'sibling', 'name' => 'Lucas Ramos', 'dob' => '2013-11-10', 'education' => 'Grade 7', 'mobile' => 'N/A', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'None',
            'taking_medications' => 0,
            'childhood_experiences' => 'None reported',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'San Jose Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Dasmariñas National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Dasmariñas Integrated High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Civil Engineering Student Guild, Basketball Varsity',
        ],
        'request' => null,
    ],
    [
        'email' => 'princess.legaspi@kld.edu.ph',
        'student_number' => '2026-00195',
        'first_name' => 'Princess Joy',
        'last_name' => 'Legaspi',
        'middle_name' => 'Morales',
        'course' => 'Bachelor of Secondary Education',
        'year_level' => '2nd Year',
        'created_at' => '2026-09-30 09:10:00',
        'personal' => [
            'date_of_birth' => '2006-03-25',
            'place_of_birth' => 'Silang, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'A+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Brgy. Lalaan I, Silang, Cavite',
            'phone' => '0967-666-7788',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-09-30',
        ],
        'emergency' => [
            'ec_name' => 'Gloria Legaspi',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0967-666-9900',
            'guardian_name' => 'Gloria Legaspi',
            'guardian_tel' => '0967-666-9900',
            'guardian_address' => 'Brgy. Lalaan I, Silang, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Manuel Legaspi', 'dob' => '1972-10-18', 'education' => 'High School Graduate', 'mobile' => '0967-666-3322', 'occupation' => 'Agriculturalist'],
            ['relationship' => 'mother', 'name' => 'Gloria Legaspi', 'dob' => '1975-04-12', 'education' => 'College Graduate', 'mobile' => '0967-666-9900', 'occupation' => 'Barangay Health Worker'],
            ['relationship' => 'sibling', 'name' => 'Mark Legaspi', 'dob' => '2009-08-30', 'education' => 'High School', 'mobile' => '0967-666-4411', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good health',
            'taking_medications' => 0,
            'childhood_experiences' => 'Financial anxiety regarding school supplies and commute costs',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Lalaan Elementary School', 'year' => '2019'],
                ['level' => 'Secondary', 'school' => 'Silang National High School', 'year' => '2023'],
                ['level' => 'Senior High', 'school' => 'Silang National High School', 'year' => '2025'],
            ]),
            'extra_curricular' => 'Future Educators Guild, Girl Scouts of the Philippines',
        ],
        'request' => [
            'concern_category' => 'Financial Concern',
            'concern_detail' => 'Inquiry on university scholarship opportunities and student assistantship programs.',
            'preferred_date' => '2026-10-09',
            'preferred_time' => '02:00 PM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Pending',
            'submitted_at' => '2026-09-30 11:20:00',
        ],
    ],
    [
        'email' => 'daniel.mercado@kld.edu.ph',
        'student_number' => '2026-00196',
        'first_name' => 'Daniel Luis',
        'last_name' => 'Mercado',
        'middle_name' => 'Tan',
        'course' => 'BS Business Administration',
        'year_level' => '1st Year',
        'created_at' => '2026-09-30 14:15:00',
        'personal' => [
            'date_of_birth' => '2007-11-03',
            'place_of_birth' => 'Trece Martires, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'B+',
            'nationality' => 'Filipino',
            'religion' => 'Christian',
            'language_spoken' => 'Filipino, English',
            'address' => 'De Ocampo, Trece Martires City, Cavite',
            'phone' => '0978-777-8899',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-09-30',
        ],
        'emergency' => [
            'ec_name' => 'Luis Mercado',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0978-777-1100',
            'guardian_name' => 'Luis Mercado',
            'guardian_tel' => '0978-777-1100',
            'guardian_address' => 'De Ocampo, Trece Martires City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Luis Mercado', 'dob' => '1976-06-20', 'education' => 'College Graduate', 'mobile' => '0978-777-1100', 'occupation' => 'Store Manager'],
            ['relationship' => 'mother', 'name' => 'Evelyn Mercado', 'dob' => '1979-09-15', 'education' => 'College Graduate', 'mobile' => '0978-777-2233', 'occupation' => 'HR Staff'],
            ['relationship' => 'sibling', 'name' => 'Andrea Mercado', 'dob' => '2011-01-25', 'education' => 'High School', 'mobile' => '0978-777-4411', 'occupation' => 'Student', 'sex' => 'Female'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good health',
            'taking_medications' => 0,
            'childhood_experiences' => 'None reported',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Trece Martires Central School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Trece Martires National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Trece Martires National High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Junior Marketers Guild, Table Tennis Club',
        ],
        'request' => null,
    ],
    [
        'email' => 'angelica.cruz@kld.edu.ph',
        'student_number' => '2026-00197',
        'first_name' => 'Angelica Louise',
        'last_name' => 'Cruz',
        'middle_name' => 'Bautista',
        'course' => 'BS Information System',
        'year_level' => '1st Year',
        'created_at' => '2026-10-01 08:20:00',
        'personal' => [
            'date_of_birth' => '2008-02-14',
            'place_of_birth' => 'Dasmariñas, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'O+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Paliparan III, Dasmariñas City, Cavite',
            'phone' => '0989-888-9900',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-10-01',
        ],
        'emergency' => [
            'ec_name' => 'Carmela Cruz',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0989-888-4422',
            'guardian_name' => 'Carmela Cruz',
            'guardian_tel' => '0989-888-4422',
            'guardian_address' => 'Paliparan III, Dasmariñas City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Ramon Cruz (OFW)', 'dob' => '1975-01-08', 'education' => 'College Graduate', 'mobile' => '0989-888-1122', 'occupation' => 'Heavy Equipment Operator', 'is_ofw' => 1],
            ['relationship' => 'mother', 'name' => 'Carmela Cruz', 'dob' => '1978-08-19', 'education' => 'College Graduate', 'mobile' => '0989-888-4422', 'occupation' => 'Tailor / Store Owner'],
            ['relationship' => 'sibling', 'name' => 'Elijah Cruz', 'dob' => '2012-05-10', 'education' => 'Grade 8', 'mobile' => '0989-888-7733', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Asthma (controlled with inhaler)',
            'taking_medications' => 0,
            'childhood_experiences' => 'Separation anxiety when father leaves for overseas work contracts',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Paliparan Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Paliparan National High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Paliparan National High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'IT Society, Red Cross Youth',
        ],
        'request' => [
            'concern_category' => 'Career Guidance',
            'concern_detail' => 'Clarification on specialization pathways in BS Information System.',
            'preferred_date' => '2026-10-09',
            'preferred_time' => '10:00 AM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Pending',
            'submitted_at' => '2026-10-01 10:00:00',
        ],
    ],
    [
        'email' => 'christian.pascual@kld.edu.ph',
        'student_number' => '2026-00198',
        'first_name' => 'Christian Dave',
        'last_name' => 'Pascual',
        'middle_name' => 'Soriano',
        'course' => 'BS Criminology',
        'year_level' => '1st Year',
        'created_at' => '2026-10-01 13:45:00',
        'personal' => [
            'date_of_birth' => '2007-06-28',
            'place_of_birth' => 'Kawit, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'O-',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Gahak, Kawit, Cavite',
            'phone' => '0999-999-1122',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-10-01',
        ],
        'emergency' => [
            'ec_name' => 'Danilo Pascual',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0999-999-7788',
            'guardian_name' => 'Danilo Pascual',
            'guardian_tel' => '0999-999-7788',
            'guardian_address' => 'Gahak, Kawit, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Danilo Pascual', 'dob' => '1974-12-01', 'education' => 'College Graduate', 'mobile' => '0999-999-7788', 'occupation' => 'Barangay Tanod Commander'],
            ['relationship' => 'mother', 'name' => 'Grace Pascual', 'dob' => '1977-03-14', 'education' => 'College Graduate', 'mobile' => '0999-999-5566', 'occupation' => 'Store Owner'],
            ['relationship' => 'sibling', 'name' => 'Alden Pascual', 'dob' => '2010-10-15', 'education' => 'High School', 'mobile' => '0999-999-3322', 'occupation' => 'Student', 'sex' => 'Male'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good physical condition',
            'taking_medications' => 0,
            'childhood_experiences' => 'Disciplinary adjustments',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Kawit Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Emiliano Tria Tirona Memorial High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Emiliano Tria Tirona Memorial SHS', 'year' => '2026'],
            ]),
            'extra_curricular' => 'Criminology Student Association, Martial Arts / Karatedo',
        ],
        'request' => null,
    ],
    [
        'email' => 'maryjoy.espiritu@kld.edu.ph',
        'student_number' => '2026-00199',
        'first_name' => 'Mary Joyline',
        'last_name' => 'Espiritu',
        'middle_name' => 'Lim',
        'course' => 'BS Hospitality Management',
        'year_level' => '2nd Year',
        'created_at' => '2026-10-02 09:30:00',
        'personal' => [
            'date_of_birth' => '2006-10-12',
            'place_of_birth' => 'Imus, Cavite',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'blood_type' => 'A+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'Tanzang Luma IV, Imus City, Cavite',
            'phone' => '0917-888-0011',
            'number_of_children' => 0,
            'employment_status' => 'Employed (Part-time Barista)',
            'company_name' => 'Local Cafe Imus',
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 3,
            'hh_family_members' => 3,
            'hh_others' => 0,
            'signature_date' => '2026-10-02',
        ],
        'emergency' => [
            'ec_name' => 'Corazon Espiritu',
            'ec_relationship' => 'Mother',
            'ec_contact_number' => '0917-888-9922',
            'guardian_name' => 'Corazon Espiritu',
            'guardian_tel' => '0917-888-9922',
            'guardian_address' => 'Tanzang Luma IV, Imus City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Renato Espiritu', 'dob' => '1973-04-18', 'education' => 'College Graduate', 'mobile' => '0917-888-5544', 'occupation' => 'Chef'],
            ['relationship' => 'mother', 'name' => 'Corazon Espiritu', 'dob' => '1976-08-25', 'education' => 'College Graduate', 'mobile' => '0917-888-9922', 'occupation' => 'Caterer'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good health',
            'taking_medications' => 0,
            'childhood_experiences' => 'Fatigue from balancing laboratory classes and barista shifts',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Tanzang Luma Elementary School', 'year' => '2019'],
                ['level' => 'Secondary', 'school' => 'Imus National High School', 'year' => '2023'],
                ['level' => 'Senior High', 'school' => 'Imus National High School', 'year' => '2025'],
            ]),
            'extra_curricular' => 'HM Culinary Guild, Hotel & Tourism Society',
        ],
        'request' => [
            'concern_category' => 'Academic Difficulty',
            'concern_detail' => 'Guidance on balancing internship hours and major kitchen laboratory requirements.',
            'preferred_date' => '2026-10-10',
            'preferred_time' => '03:00 PM',
            'mode_of_session' => 'Face-to-Face',
            'urgency' => 'Normal',
            'status' => 'Pending',
            'submitted_at' => '2026-10-02 11:00:00',
        ],
    ],
    [
        'email' => 'justin.aguilar@kld.edu.ph',
        'student_number' => '2026-00200',
        'first_name' => 'Justin Cedric',
        'last_name' => 'Aguilar',
        'middle_name' => 'Perez',
        'course' => 'BS Information Technology',
        'year_level' => '1st Year',
        'created_at' => '2026-10-02 14:00:00',
        'personal' => [
            'date_of_birth' => '2008-05-02',
            'place_of_birth' => 'Dasmariñas, Cavite',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'blood_type' => 'B+',
            'nationality' => 'Filipino',
            'religion' => 'Roman Catholic',
            'language_spoken' => 'Filipino, English',
            'address' => 'San Agustin 2, Dasmariñas City, Cavite',
            'phone' => '0929-111-2244',
            'number_of_children' => 0,
            'employment_status' => 'No',
            'company_name' => null,
            'living_arrangement' => 'Living Together, Own House',
            'hh_persons' => 4,
            'hh_family_members' => 4,
            'hh_others' => 0,
            'signature_date' => '2026-10-02',
        ],
        'emergency' => [
            'ec_name' => 'Cedric Aguilar Sr.',
            'ec_relationship' => 'Father',
            'ec_contact_number' => '0929-111-8899',
            'guardian_name' => 'Cedric Aguilar Sr.',
            'guardian_tel' => '0929-111-8899',
            'guardian_address' => 'San Agustin 2, Dasmariñas City, Cavite',
        ],
        'family' => [
            ['relationship' => 'father', 'name' => 'Cedric Aguilar Sr.', 'dob' => '1975-09-11', 'education' => 'College Graduate', 'mobile' => '0929-111-8899', 'occupation' => 'Network Administrator'],
            ['relationship' => 'mother', 'name' => 'Lorena Aguilar', 'dob' => '1978-01-29', 'education' => 'College Graduate', 'mobile' => '0929-111-6677', 'occupation' => 'Executive Assistant'],
            ['relationship' => 'sibling', 'name' => 'Hannah Aguilar', 'dob' => '2011-08-07', 'education' => 'High School', 'mobile' => '0929-111-3322', 'occupation' => 'Student', 'sex' => 'Female'],
        ],
        'medical' => [
            'sought_counseling' => 0,
            'received_therapy' => 0,
            'medical_description' => 'Good health',
            'taking_medications' => 0,
            'childhood_experiences' => 'None reported',
        ],
        'education' => [
            'educational_background' => json_encode([
                ['level' => 'Elementary', 'school' => 'Dasmariñas Central Elementary School', 'year' => '2020'],
                ['level' => 'Secondary', 'school' => 'Dasmariñas Integrated High School', 'year' => '2024'],
                ['level' => 'Senior High', 'school' => 'Dasmariñas Integrated High School', 'year' => '2026'],
            ]),
            'extra_curricular' => 'KLD Cyber Security Club, Badminton Team',
        ],
        'request' => null,
    ],
];

foreach ($pendingStudents as $data) {
    $email = $data['email'];
    $sNum = $data['student_number'];

    // Check user
    $existingUser = $db->fetchOne('SELECT id FROM users WHERE email = ?', [$email]);
    if ($existingUser) {
        $userId = (int) $existingUser['id'];
        $db->query(
            'UPDATE users SET password_hash = ?, is_verified = 1, is_active = 1, created_at = ? WHERE id = ?',
            [$defaultPassword, $data['created_at'], $userId]
        );
    } else {
        $db->query(
            'INSERT INTO users (email, password_hash, role, is_verified, is_active, created_at) VALUES (?, ?, ?, 1, 1, ?)',
            [$email, $defaultPassword, 'student', $data['created_at']]
        );
        $userId = (int) $db->lastInsertId();
    }

    // Check student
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
                is_profile_verified = 0,
                is_profile_submitted = 1,
                profile_rejection_reason = NULL,
                profile_rejection_remarks = NULL,
                created_at = ?
             WHERE id = ?',
            [
                $userId,
                $sNum,
                $data['first_name'],
                $data['last_name'],
                $data['middle_name'],
                $data['course'],
                $data['year_level'],
                $data['created_at'],
                $studentId
            ]
        );
    } else {
        $db->query(
            'INSERT INTO students (
                user_id, student_number, first_name, last_name, middle_name,
                course, year_level, is_profile_verified, is_profile_submitted,
                profile_rejection_reason, profile_rejection_remarks, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 0, 1, NULL, NULL, ?)',
            [
                $userId,
                $sNum,
                $data['first_name'],
                $data['last_name'],
                $data['middle_name'],
                $data['course'],
                $data['year_level'],
                $data['created_at']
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
            $p['signature_date'], $data['created_at']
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
            $e['guardian_name'], $e['guardian_tel'], $e['guardian_address'], $data['created_at']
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
                $data['created_at']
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
            $m['taking_medications'], $m['childhood_experiences'], $data['created_at']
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
            $studentId, $ed['educational_background'], $ed['extra_curricular'], $data['created_at']
        ]
    );

    // Optional Pending Request
    if (!empty($data['request'])) {
        $req = $data['request'];
        $db->query('DELETE FROM counseling_requests WHERE student_id = ?', [$studentId]);
        $db->query(
            'INSERT INTO counseling_requests (
                student_id, concern_category, concern_detail,
                preferred_date, preferred_time, mode_of_session, urgency,
                status, submitted_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $studentId,
                $req['concern_category'],
                $req['concern_detail'],
                $req['preferred_date'],
                $req['preferred_time'],
                $req['mode_of_session'],
                $req['urgency'],
                $req['status'],
                $req['submitted_at']
            ]
        );
    }

    echo "✓ Added Pending Student: {$data['first_name']} {$data['last_name']} ({$sNum})\n";
}

echo "\nAll 11 additional pending students added successfully!\n";
