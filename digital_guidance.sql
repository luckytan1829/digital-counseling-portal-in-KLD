-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 21, 2026 at 01:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digital_guidance`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `audience` varchar(100) NOT NULL DEFAULT 'All Staff & Students',
  `priority` varchar(50) NOT NULL DEFAULT 'General',
  `author` varchar(150) NOT NULL DEFAULT 'Head Guidance Counselor',
  `status` varchar(50) NOT NULL DEFAULT 'Published',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `description`, `audience`, `priority`, `author`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Counselor Documentation & Session Guidelines', 'All handling counselors are reminded to complete and file detailed session notes within 24 hours of concluding each student counseling appointment. Ensure confidentiality guidelines are strictly maintained.', 'Counselors Only', 'Urgent', 'Head Guidance Counselor', 'Archived', '2026-07-10 09:00:00', '2026-10-15 00:24:52'),
(2, 'Schedule for Academic Advice Sessions (AY 2025–2026)', 'Bookings for academic guidance for the first semester are now open. Counselors assigned to BSIS, BSN, and BSCE are advised to monitor intake requests and coordinate with the head office for caseload reallocations.', 'All Staff & Students', 'Important', 'Head Guidance Counselor', 'Archived', '2026-04-10 10:30:00', '2026-10-15 00:21:48'),
(3, 'Welcome to KLD GCSCAU Digital Guidance Portal', 'The digital counseling system is now fully live and available for all Kolehiyo ng Lungsod ng Dasmariñas students and staff.', 'General Notice', 'General', 'Head Guidance Counselor', 'Published', '2026-03-20 08:00:00', '2026-08-31 03:57:00'),
(4, 'Upcoming Career Development Seminars', 'Join us next week for a series of seminars on building outstanding resumes and portfolio designs.', 'All Staff & Students', 'Normal', 'Head Guidance Counselor', 'Archived', '2026-07-18 14:00:00', '2026-10-15 00:24:45'),
(5, 'TEST', 'TEST 1', 'Counselors Only', 'General', 'Head Guidance Counselor', 'Archived', '2026-08-31 03:57:09', '2026-08-31 04:11:27'),
(6, 'STRESS MANAGEMENT AND SELF-CARE SEMINAR', 'he Guidance and Counseling Services and Career Development Unit (GCSCAU) invites all KLD students to participate in our upcoming Stress Management and Self-Care Seminar.\n\nThis activity aims to help students understand how to manage academic pressure, maintain healthy habits, and balance their personal and academic responsibilities.\n\nTopics include:\n\nManaging academic stress\n\nDeveloping healthy study habits\n\nPracticing self-care\n\nMaintaining a healthy school-life balance\n\nFurther details regarding the schedule and venue will be announced soon.\n\nYour well-being matters!', 'All Students', 'General', 'Head Guidance Counselor', 'Archived', '2026-10-15 00:24:23', '2026-10-15 00:24:37'),
(7, 'STRESS MANAGEMENT AND SELF-CARE SEMINAR', 'he Guidance and Counseling Services and Career Development Unit (GCSCAU) invites all KLD students to participate in our upcoming Stress Management and Self-Care Seminar.\n\nThis activity aims to help students understand how to manage academic pressure, maintain healthy habits, and balance their personal and academic responsibilities.\n\nTopics include:\n\nManaging academic stress\n\nDeveloping healthy study habits\n\nPracticing self-care\n\nMaintaining a healthy school-life balance\n\nFurther details regarding the schedule and venue will be announced soon.\n\nYour well-being matters!', 'All Students', 'General', 'Head Guidance Counselor', 'Published', '2026-10-15 00:24:30', '2026-10-15 00:24:30'),
(8, 'CAREER DEVELOPMENT WEEK 2026', 'The GCSCAU Office is pleased to announce the upcoming Career Development Week 2026.\n\nThis program aims to prepare students for future employment opportunities by providing practical knowledge and career preparation activities.\n\nActivities include:\n\nResume Writing Workshop\n\nJob Interview Preparation\n\nProfessional Etiquette Seminar\n\nCareer Planning and Exploration\n\nAll interested students are encouraged to participate.\n\nThe official schedule and registration details will be posted soon.', 'All Students', 'General', 'Head Guidance Counselor', 'Published', '2026-10-15 00:25:12', '2026-10-15 00:25:12');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `actor_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `actor_name` varchar(120) NOT NULL DEFAULT '',
  `role` varchar(40) NOT NULL DEFAULT 'system',
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `actor_id`, `actor_name`, `role`, `action`, `ip_address`, `created_at`) VALUES
(1, 1, 'Maria Reyes', 'counselor', 'Session record created for Jazrell Gerero [Ongoing]', '::1', '2026-08-31 04:31:25'),
(2, 22, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-09-30 19:21:46'),
(3, 23, 'Estrella Santos', 'counselor', 'Counselor logged out', '::1', '2026-09-30 19:23:31'),
(4, 1, 'Maria Reyes', 'counselor', 'Counselor logged out', '::1', '2026-09-30 19:51:26'),
(5, 23, 'Estrella Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '0.0.0.0', '2026-09-30 20:04:58'),
(6, 23, 'Estrella Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-09-30 20:05:35'),
(7, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-09-30 20:05:45'),
(8, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-09-30 20:10:00'),
(9, 23, 'Hannah Santos', 'counselor', 'Counselor logged out', '::1', '2026-09-30 20:10:04'),
(10, 22, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-02 14:53:24'),
(11, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-02 15:11:48'),
(12, 1, 'Maria Reyes', 'counselor', 'Counselor logged out', '::1', '2026-10-02 15:13:14'),
(13, 23, '', 'counselor', 'Student profile rejected: Jazrell Gerero', '::1', '2026-10-02 16:53:34'),
(14, 23, 'Hannah Santos', 'counselor', 'Counselor logged out', '::1', '2026-10-02 16:53:46'),
(15, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-02 17:15:07'),
(16, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-02 17:43:12'),
(17, 1, 'Maria Reyes', 'counselor', 'Counselor logged out', '::1', '2026-10-02 17:49:48'),
(18, 23, 'Hannah Santos', 'counselor', 'Request form management authority revoked for Maria Reyes', '::1', '2026-10-02 18:43:56'),
(19, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-02 18:44:08'),
(20, 1, 'Maria Reyes', 'counselor', 'Counselor logged out', '::1', '2026-10-02 18:44:33'),
(21, 23, 'Hannah Santos', 'counselor', 'Request form management authority granted for Maria Reyes', '::1', '2026-10-02 18:47:36'),
(22, 23, 'Hannah Santos', 'counselor', 'Counselor logged out', '::1', '2026-10-04 06:49:31'),
(23, 23, 'Hannah Santos', 'counselor', 'Counselor record updated for counselor ID 12 — Guidance Counselor, BS Information Systems [Request Authority: Authorized]', '::1', '2026-10-04 08:42:35'),
(24, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-04 09:22:48'),
(25, 1, 'Maria Reyes', 'counselor', 'Counselor logged out', '::1', '2026-10-04 09:38:43'),
(26, 46, 'Mary Claire Domingo', 'student', 'Student logged out', '::1', '2026-10-04 09:57:16'),
(27, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:12:17'),
(28, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:12:18'),
(29, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:12:31'),
(30, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:12:32'),
(31, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:12:35'),
(32, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:12:39'),
(33, 23, 'Hannah Santos', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:12:46'),
(34, 23, 'Hannah Quiambao', 'counselor', 'Head Guidance Counselor updated their personal profile details.', '::1', '2026-10-04 10:13:24'),
(35, 1, 'Maria Reyes', 'counselor', 'Counselor logged out', '::1', '2026-10-04 10:29:04'),
(36, 23, 'Hannah Quiambao', 'counselor', 'Counselor account created for Jay Galoyo (jlpgalayo@kld.edu.ph)', '::1', '2026-10-04 10:30:35'),
(37, 142, 'Jay Galoyo', 'counselor', 'Counselor logged out', '::1', '2026-10-04 10:39:41'),
(38, 142, 'Jay Galoyo', 'counselor', 'Counselor logged out', '::1', '2026-10-04 12:29:11'),
(39, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #3: Career Pathways Expo & Industry Transition Forum', '::1', '2026-10-04 12:56:38'),
(40, 23, 'Hannah Quiambao', 'counselor', 'Created guidance information service: TEST', '::1', '2026-10-04 12:56:52'),
(41, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #4: Stress Management & Academic Resilience Workshop', '::1', '2026-10-04 13:04:33'),
(42, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #1: Freshman Orientation & Guidance Walkthrough', '::1', '2026-10-04 13:04:38'),
(43, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #5: Peer Facilitator & Student Leadership Training', '::1', '2026-10-04 13:04:44'),
(44, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #6: TEST', '::1', '2026-10-04 13:04:48'),
(45, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #2: Mental Health Awareness Campaign & Wellness Week', '::1', '2026-10-04 13:04:53'),
(46, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #3: Career Pathways Expo & Industry Transition Forum', '::1', '2026-10-04 13:04:58'),
(47, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #6: Mental Health Awareness', '::1', '2026-10-04 13:05:15'),
(48, 68, 'Vincent Marco Aguilar', 'student', 'Student logged out', '::1', '2026-10-04 13:40:56'),
(49, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-04 13:41:55'),
(50, 143, 'admin@kld.edu.ph', 'superadmin', 'Created database backup snapshot: backup_digital_guidance_2026-10-04_074607_manual.sql (532.09 KB)', '::1', '2026-10-04 13:46:07'),
(51, 143, 'admin@kld.edu.ph', 'superadmin', 'Restored counseling request #33 from system archive', '::1', '2026-10-04 14:03:41'),
(52, 143, 'admin@kld.edu.ph', 'superadmin', 'Restored counseling request #34 from system archive', '::1', '2026-10-04 14:04:19'),
(53, 143, 'admin@kld.edu.ph', 'superadmin', 'Updated counselor #6 details (Jerome Lepardo) - Programs: BS Nursing, Handled: 1st Year', '::1', '2026-10-04 14:04:38'),
(54, 143, 'admin@kld.edu.ph', 'superadmin', 'Restored session record #19 from archive', '::1', '2026-10-04 14:05:03'),
(55, 143, 'admin@kld.edu.ph', 'superadmin', 'Reset credentials for counselor Juan Cruz (User #2)', '::1', '2026-10-04 14:05:20'),
(56, 143, 'admin@kld.edu.ph', 'superadmin', 'Super Admin logged out', '::1', '2026-10-04 14:14:33'),
(57, 143, 'admin@kld.edu.ph', 'superadmin', 'Super Admin logged out', '::1', '2026-10-04 15:37:58'),
(58, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-05 15:06:19'),
(59, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-05 15:06:56'),
(60, 109, 'Megan Louise Arceo', 'student', 'Student logged out', '::1', '2026-10-05 16:27:06'),
(61, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-07 17:04:48'),
(62, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-07 18:06:02'),
(63, 134, 'Hanna Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-09 15:13:21'),
(64, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-09 15:16:51'),
(65, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-09 15:17:52'),
(66, 134, 'Hanna Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-09 15:19:19'),
(67, 144, 'jlpgaloyo@kld.edu.ph', 'student', 'Student logged out', '::1', '2026-10-09 15:31:15'),
(68, 146, 'jaygaloyo@kld.edu.ph', 'student', 'Student logged out', '::1', '2026-10-09 15:38:24'),
(69, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-09 15:39:58'),
(70, 144, 'jlpgaloyo@kld.edu.ph', 'student', 'Student logged out', '::1', '2026-10-09 15:52:32'),
(71, 134, 'Hanna Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-09 16:00:19'),
(72, 135, 'Michael Mendoza', 'counselor', 'Counselor logged out', '::1', '2026-10-09 16:00:38'),
(73, 136, '', 'counselor', 'Student profile rejected: Megan Louise Arceo', '::1', '2026-10-09 16:02:38'),
(74, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-09 16:05:22'),
(75, 109, 'Megan Louise Arceo', 'student', 'Student logged out', '::1', '2026-10-09 16:08:03'),
(76, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request approved for Charlene Joy Montano [Request #136]', '::1', '2026-10-09 16:09:38'),
(77, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Session record created for Kyle Nathaniel Co [Referred]', '::1', '2026-10-09 16:13:59'),
(78, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-09 16:27:29'),
(79, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-09 17:31:31'),
(80, 153, 'Mario Bros', 'student', 'Student account registered and verified via OTP (regtest_1791539032@kld.edu.ph)', '::1', '2026-10-09 17:43:58'),
(81, 154, 'Mario Bros', 'student', 'Student account registered and verified via OTP (regtest_1791539039@kld.edu.ph)', '::1', '2026-10-09 17:44:05'),
(82, 155, 'TestF TestL', 'student', 'Student account registered and verified via OTP (trace_1791539066@kld.edu.ph)', '::1', '2026-10-09 17:44:26'),
(83, 156, 'TestF TestL', 'student', 'Student account registered and verified via OTP (trace_1791539066@kld.edu.ph)', '::1', '2026-10-09 17:44:26'),
(84, 157, 'Mario Bros', 'student', 'Student account registered and verified via OTP (mario_79cfabe6_1791539339@kld.edu.ph)', '::1', '2026-10-09 17:49:04'),
(85, 158, 'Mario Bros', 'student', 'Student account registered and verified via OTP (mario_2180ff2d_1791539344@kld.edu.ph)', '::1', '2026-10-09 17:49:10'),
(86, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-11 10:39:37'),
(87, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-11 10:44:07'),
(88, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-11 15:58:34'),
(89, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-11 15:59:01'),
(90, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-11 16:58:40'),
(91, 134, 'Hanna Quiambao', 'counselor', 'Counseling request approved for Jazrell Gerero [Request #33]', '::1', '2026-10-11 17:05:01'),
(92, 134, 'Hanna Quiambao', 'counselor', 'Counseling request marked Done for Jazrell Gerero [Request #33]', '::1', '2026-10-11 17:05:09'),
(93, 134, 'Hanna Quiambao', 'counselor', 'Record updated: session #194 for Nathaniel James Rivera → status: Ongoing', '::1', '2026-10-11 17:23:14'),
(94, 23, 'Hannah Quiambao', 'head_counselor', 'Added referral for student Kenneth Paul Alonzo (2024-0037) → test [Pending]', '::1', '2026-10-11 17:26:42'),
(95, 23, 'Hannah Quiambao', 'head_counselor', 'Updated referral #3 status for student Kenneth Paul Alonzo (2024-0037) to [Completed]', '::1', '2026-10-11 18:25:31'),
(96, 23, 'Hannah Quiambao', 'head_counselor', 'Updated referral #3 status for student Kenneth Paul Alonzo (2024-0037) to [Referred]', '::1', '2026-10-11 18:25:39'),
(97, 23, 'Hannah Quiambao', 'head_counselor', 'Updated referral #2 status for student Patricia Anne Reyes (2024-0002) to [Referred]', '::1', '2026-10-11 18:25:43'),
(98, 23, 'Hannah Quiambao', 'head_counselor', 'Updated referral #3 status for student Kenneth Paul Alonzo (2024-0037) to [Completed]', '127.0.0.1', '2026-10-11 18:25:46'),
(99, 23, 'Hannah Quiambao', 'counselor', 'Counselor record updated for counselor ID 1 — Guidance Counselor,  [Request Authority: Authorized]', '::1', '2026-10-11 18:28:06'),
(100, 134, 'Hanna Quiambao', 'counselor', 'Record updated: session #194 for Nathaniel James Rivera → status: Referred', '::1', '2026-10-11 19:20:39'),
(101, 23, 'Hannah Quiambao', 'counselor', 'Counseling request approved for Kenneth Paul Alonzo [Request #138]', '::1', '2026-10-11 20:03:41'),
(102, 23, '', 'counselor', 'Student profile verified: Justin Cedric Aguilar', '::1', '2026-10-11 20:08:08'),
(103, 23, '', 'counselor', 'Student profile rejected: Joshua Rafael Dizon', '::1', '2026-10-11 20:08:37'),
(104, 134, 'Hanna Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-11 20:14:41'),
(105, 136, '', 'counselor', 'Student profile verified: Angelica Louise Cruz', '::1', '2026-10-11 20:26:13'),
(106, 136, '', 'counselor', 'Student profile rejected: Samantha Faye Castro', '::1', '2026-10-11 20:26:36'),
(107, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-13 01:39:52'),
(108, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request approved for Alyssa Marie Castillo [Request #145]', '::1', '2026-10-14 20:05:54'),
(109, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Session record created for Alyssa Marie Castillo [For Follow-up]', '::1', '2026-10-14 20:23:54'),
(110, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Follow-up appointment scheduled for Alyssa Marie Castillo on Oct 29, 2026 9:00 AM', '::1', '2026-10-14 20:23:54'),
(111, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Session record created for Alyssa Marie Castillo [Ongoing]', '::1', '2026-10-14 20:24:02'),
(112, 29, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-14 20:34:56'),
(113, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-14 21:49:47'),
(114, 134, 'Hanna Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-14 22:10:31'),
(115, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-14 22:11:39'),
(116, 1, 'Maria Reyes', 'counselor', 'Counselor logged out', '::1', '2026-10-14 22:43:25'),
(117, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-14 22:45:59'),
(118, 159, 'Jazrell Gerero', 'student', 'Student account registered and verified via OTP (jlsgerero@kld.edu.ph)', '::1', '2026-10-14 22:52:04'),
(119, 159, 'Jazrell Gerero', 'student', 'Submitted profile for counselor review', '::1', '2026-10-14 22:54:06'),
(120, 37, 'Alyssa Marie Castillo', 'student', 'Student logged out', '::1', '2026-10-14 22:54:17'),
(121, 136, '', 'counselor', 'Student profile verified: Jazrell Gerero', '::1', '2026-10-14 22:55:11'),
(122, 159, 'Jazrell Gerero', 'student', 'Submitted counseling request [Student have multiple failed subjects] via Face-to-Face', '::1', '2026-10-14 22:59:16'),
(123, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-14 23:33:16'),
(124, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-14 23:41:15'),
(125, 143, 'admin@kld.edu.ph', 'superadmin', 'Super Admin logged out', '::1', '2026-10-14 23:49:30'),
(126, 136, '', 'counselor', 'Student profile verified: Bea Nicole Villanueva', '::1', '2026-10-14 23:54:00'),
(127, 159, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-14 23:55:07'),
(128, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #4: Stress Management & Academic Resilience Workshop', '::1', '2026-10-15 00:19:32'),
(129, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #5: Peer Facilitator & Student Leadership Training', '::1', '2026-10-15 00:19:47'),
(130, 23, 'Hannah Quiambao', 'counselor', 'Updated guidance information service #1: Freshman Orientation & Guidance Walkthrough', '::1', '2026-10-15 00:19:59'),
(131, 23, 'Hannah Quiambao', 'counselor', 'Created guidance information service: MENTAL HEALTH AWARENESS PROGRAM 2026', '::1', '2026-10-15 00:30:42'),
(132, 23, 'Hannah Quiambao', 'counselor', 'Deleted guidance information service #6 (Mental Health Awareness)', '::1', '2026-10-15 00:30:51'),
(133, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-15 00:58:17'),
(134, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-15 00:59:15'),
(135, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request rejected for Jazrell Gerero [Request #150]', '::1', '2026-10-20 16:53:10'),
(136, 159, 'Jazrell Gerero', 'student', 'Submitted counseling request [Depressed mood] via Online', '::1', '2026-10-20 16:54:40'),
(137, 159, 'Jazrell Gerero', 'student', 'Submitted DASS-21 wellness assessment #1', '::1', '2026-10-20 16:54:40'),
(138, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Opened wellness assessment #1 for review', '::1', '2026-10-20 16:55:00'),
(139, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Saved wellness review for assessment #1 [Schedule Counseling]', '::1', '2026-10-20 16:55:24'),
(140, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request approved for Jazrell Gerero [Request #151]', '::1', '2026-10-20 16:56:32'),
(141, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request marked Done for Jazrell Gerero [Request #151]', '::1', '2026-10-21 16:01:03'),
(142, 159, 'Jazrell Gerero', 'student', 'Submitted counseling request [Relationship issue/Conflict] with completed DASS-21 wellness assessment #2', '::1', '2026-10-21 16:26:05'),
(143, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Opened wellness assessment #2 for review', '::1', '2026-10-21 16:26:16'),
(144, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Saved wellness review for assessment #2 [Schedule Counseling]', '::1', '2026-10-21 16:27:30'),
(145, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request approved for Jazrell Gerero [Request #152]', '::1', '2026-10-21 16:28:19'),
(146, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request marked Done for Jazrell Gerero [Request #152]', '::1', '2026-10-21 17:38:20'),
(147, 159, 'Jazrell Gerero', 'student', 'Submitted counseling request [Others (Social/Personal)] with completed DASS-21 wellness assessment #3', '::1', '2026-10-21 17:47:30'),
(148, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Opened wellness assessment #3 for review', '::1', '2026-10-21 17:49:58'),
(149, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Saved wellness review for assessment #3 [Schedule Counseling]', '::1', '2026-10-21 17:51:07'),
(150, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request approved for Jazrell Gerero [Request #153]', '::1', '2026-10-21 17:52:05'),
(151, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request marked Done for Jazrell Gerero [Request #153]', '::1', '2026-10-21 17:52:46'),
(152, 159, 'Jazrell Gerero', 'student', 'Submitted counseling request [Overwhelming Stress] with completed DASS-21 wellness assessment #4', '::1', '2026-10-21 17:53:13'),
(153, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Opened wellness assessment #4 for review', '::1', '2026-10-21 17:53:19'),
(154, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Saved wellness review for assessment #4 [Schedule Counseling]', '::1', '2026-10-21 17:53:31'),
(155, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counseling request approved for Jazrell Gerero [Request #154]', '::1', '2026-10-21 17:53:43'),
(156, 159, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-21 18:04:23'),
(157, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Updated session #197 outcome to: Completed for Patricia Anne Reyes', '::1', '2026-10-21 18:17:29'),
(158, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Updated session #203 outcome to: Completed for Alyssa Marie Castillo', '::1', '2026-10-21 18:17:40'),
(159, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-21 18:43:27'),
(160, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-21 18:45:01'),
(161, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-21 19:04:08'),
(162, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-21 19:07:47'),
(163, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-21 19:22:37'),
(164, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-21 19:22:46'),
(165, 159, 'Jazrell Gerero', 'student', 'Student logged out', '::1', '2026-10-21 19:23:02'),
(166, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Updated session #202 outcome to: Completed for Alyssa Marie Castillo', '::1', '2026-10-21 19:23:29'),
(167, 23, 'Hannah Quiambao', 'counselor', 'Counselor logged out', '::1', '2026-10-21 19:26:53'),
(168, 136, 'Rose Anne Kristalene Canaria', 'counselor', 'Counselor logged out', '::1', '2026-10-21 19:28:26');

-- --------------------------------------------------------

--
-- Table structure for table `concerns`
--

CREATE TABLE `concerns` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `concern_name` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `concerns`
--

INSERT INTO `concerns` (`id`, `category_id`, `concern_name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Student have multiple failed subjects', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(2, 1, 'Student has never attended his/her class', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(3, 1, 'Student have incurred multiple absences', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(4, 1, 'Student has learning difficulty', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(5, 1, 'Others (Please describe your worries below)', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(6, 2, 'Anxious/Agitated', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(7, 2, 'Emotional Distress', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(8, 2, 'Depressed mood', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(9, 2, 'Grieving from the loss of a loved one', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(10, 2, 'Low level of energy/lack of motivation', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(11, 2, 'Overwhelming Stress', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(12, 2, 'Relationship issue/Conflict', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(13, 2, 'Others (Please describe your worries below)', 1, '2026-10-21 10:58:51', '2026-10-21 10:58:51');

-- --------------------------------------------------------

--
-- Table structure for table `concern_categories`
--

CREATE TABLE `concern_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `concern_categories`
--

INSERT INTO `concern_categories` (`id`, `name`, `is_active`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Academic', 1, NULL, NULL, '2026-10-21 10:24:49', '2026-10-21 10:24:49'),
(2, 'Social/Personal', 1, NULL, NULL, '2026-10-21 10:24:49', '2026-10-21 10:24:49');

-- --------------------------------------------------------

--
-- Table structure for table `concern_subcategories`
--

CREATE TABLE `concern_subcategories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `concern_subcategories`
--

INSERT INTO `concern_subcategories` (`id`, `category_id`, `name`, `is_active`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'Student have multiple failed subjects', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(2, 1, 'Student has never attended his/her class', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(3, 1, 'Student have incurred multiple absences', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(4, 1, 'Student has learning difficulty', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(5, 1, 'Others (Please describe your worries below)', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(6, 2, 'Anxious/Agitated', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(7, 2, 'Emotional Distress', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(8, 2, 'Depressed mood', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(9, 2, 'Grieving from the loss of a loved one', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(10, 2, 'Low level of energy/lack of motivation', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(11, 2, 'Overwhelming Stress', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(12, 2, 'Relationship issue/Conflict', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51'),
(13, 2, 'Others (Please describe your worries below)', 1, NULL, NULL, '2026-10-21 10:58:51', '2026-10-21 10:58:51');

-- --------------------------------------------------------

--
-- Table structure for table `counseling_requests`
--

CREATE TABLE `counseling_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `counselor_id` int(10) UNSIGNED DEFAULT NULL,
  `concern_category` varchar(100) NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `concern_id` int(10) UNSIGNED DEFAULT NULL,
  `subcategory_id` int(10) UNSIGNED DEFAULT NULL,
  `concern_detail` text DEFAULT NULL,
  `preferred_date` date DEFAULT NULL,
  `preferred_time` varchar(20) DEFAULT NULL,
  `mode_of_session` enum('Face-to-Face','Online') NOT NULL DEFAULT 'Face-to-Face',
  `urgency` varchar(30) NOT NULL DEFAULT 'Normal',
  `status` enum('Pending','Approved','Rejected','Done','Cancelled') NOT NULL DEFAULT 'Pending',
  `counselor_remarks` text DEFAULT NULL,
  `scheduled_date` datetime DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `done_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `counseling_requests`
--

INSERT INTO `counseling_requests` (`id`, `student_id`, `counselor_id`, `concern_category`, `category_id`, `concern_id`, `subcategory_id`, `concern_detail`, `preferred_date`, `preferred_time`, `mode_of_session`, `urgency`, `status`, `counselor_remarks`, `scheduled_date`, `submitted_at`, `updated_at`, `is_archived`, `archived_at`, `done_at`) VALUES
(22, 100, 12, 'Academic Difficulty', 1, NULL, 5, 'Struggling with time management and adjustment to college programming subjects.', '2026-05-28', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Completed all structured counseling sessions on study strategies.', NULL, '2026-05-23 03:00:00', '2026-10-21 10:24:50', 1, '2026-10-11 02:39:47', '2026-10-04 00:13:09'),
(23, 101, NULL, 'Other', NULL, NULL, NULL, 'Instructor Referral: Referred by Prof. J. Cruz due to noticeable fatigue, missing morning submissions, and signs of burnout.', '2026-06-25', '02:00 PM', 'Face-to-Face', 'Normal', 'Done', 'Faculty referral accepted. Scheduled for lifestyle and wellness coaching.', NULL, '2026-06-20 06:00:00', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50', '2026-06-24 16:00:00'),
(24, 15, 16, 'Personal/Family', 3, NULL, 21, 'Transition difficulties to university routine, self-doubt regarding college course choice.', '2026-07-15', '01:00 PM', 'Face-to-Face', 'Normal', 'Done', 'Completed guidance sessions. Student is well-adjusted and confident.', NULL, '2026-07-09 05:00:00', '2026-10-21 10:24:50', 1, '2026-10-11 02:39:47', '2026-10-03 23:33:40'),
(25, 102, NULL, 'Academic Difficulty', 1, NULL, 5, 'Experiencing severe qualifying exam stress and fear of failing retention grade in BSA.', '2026-09-18', '11:00 AM', 'Face-to-Face', 'Urgent', 'Done', 'Intake completed. Ongoing follow-up scheduled for qualifying exam preparation.', NULL, '2026-09-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-09-17 16:00:00'),
(26, 103, NULL, 'Mental Health', 2, NULL, 19, 'Friend Referral (encouraged by classmate Angela Santos): Seeking guidance regarding grief processing and emotional isolation.', '2026-09-05', '03:00 PM', 'Face-to-Face', 'Normal', 'Done', 'Referred to student grief support network after initial session.', NULL, '2026-09-01 02:00:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-09-04 16:00:00'),
(27, 107, NULL, 'Academic Difficulty', 1, NULL, 5, 'Seeking counseling for subject adjustment and study schedule planning.', '2026-10-06', '09:00 AM', 'Face-to-Face', 'Normal', 'Done', NULL, NULL, '2026-09-27 02:00:00', '2026-10-21 10:24:50', 1, '2026-10-12 17:34:08', '2026-10-05 16:00:00'),
(28, 108, NULL, 'Mental Health', 2, NULL, 19, 'High stress levels and panic before quizzes.', '2026-10-07', '01:30 PM', 'Face-to-Face', 'Normal', 'Done', NULL, NULL, '2026-09-28 03:30:00', '2026-10-21 10:24:50', 1, '2026-10-14 11:45:21', '2026-10-06 16:00:00'),
(29, 110, NULL, 'Personal/Family', 3, NULL, 21, 'Overcoming social anxiety during speech and group recitations.', '2026-10-08', '10:30 AM', 'Face-to-Face', 'Normal', 'Done', NULL, NULL, '2026-09-29 02:15:00', '2026-10-21 10:24:50', 1, '2026-10-14 16:05:33', '2026-10-07 16:00:00'),
(30, 112, NULL, 'Financial Concern', 5, NULL, 30, 'Inquiry on university scholarship opportunities and student assistantship programs.', '2026-10-09', '02:00 PM', 'Face-to-Face', 'Normal', 'Done', NULL, NULL, '2026-09-30 03:20:00', '2026-10-21 10:24:50', 1, '2026-10-20 08:53:05', '2026-10-08 16:00:00'),
(31, 114, NULL, 'Career Guidance', 4, NULL, 25, 'Clarification on specialization pathways in BS Information System.', '2026-10-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', NULL, NULL, '2026-10-01 02:00:00', '2026-10-21 10:24:50', 1, '2026-10-20 08:53:05', '2026-10-08 16:00:00'),
(32, 116, NULL, 'Academic Difficulty', 1, NULL, 5, 'Guidance on balancing internship hours and major kitchen laboratory requirements.', '2026-10-10', '03:00 PM', 'Face-to-Face', 'Normal', 'Done', NULL, NULL, '2026-10-02 03:00:00', '2026-10-21 10:24:50', 1, '2026-10-20 08:53:05', '2026-10-09 16:00:00'),
(34, 16, 12, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-06-02', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-06-16 06:00:00'),
(35, 17, 16, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-06-11', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-25 06:00:00'),
(36, 18, 12, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-06-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-08 06:00:00'),
(37, 19, 16, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-07-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-02 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-23 06:00:00'),
(38, 20, 12, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-07-21', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-04 06:00:00'),
(39, 21, 16, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-08-03', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-17 06:00:00'),
(40, 22, 12, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-08-12', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-26 06:00:00'),
(41, 23, 16, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-08-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-07 06:00:00'),
(42, 24, 12, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-09-08', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-01 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-22 06:00:00'),
(43, 25, 16, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-09-15', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-10 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-07 09:04:22', '2026-09-29 06:00:00'),
(44, 26, 12, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-05-26', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-20 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-08 06:00:00'),
(45, 27, 16, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-06-02', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-16 06:00:00'),
(46, 28, 10, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-06-11', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-25 06:00:00'),
(47, 29, 10, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-06-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-08 06:00:00'),
(48, 30, 13, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-07-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-02 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-23 06:00:00'),
(49, 31, 10, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-07-21', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-04 06:00:00'),
(50, 32, 13, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-08-03', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-17 06:00:00'),
(51, 33, 13, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-08-12', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-26 06:00:00'),
(52, 34, 13, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-08-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-07 06:00:00'),
(53, 35, 10, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-09-08', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-01 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-22 06:00:00'),
(54, 36, 13, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-09-15', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-10 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-07 09:04:22', '2026-09-29 06:00:00'),
(55, 37, 13, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-05-26', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-20 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-08 06:00:00'),
(56, 38, 13, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-06-02', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-16 06:00:00'),
(57, 39, 10, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-06-11', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-25 06:00:00'),
(58, 40, 13, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-06-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-08 06:00:00'),
(59, 41, 13, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-07-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-02 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-23 06:00:00'),
(60, 42, 13, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-07-21', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-04 06:00:00'),
(61, 43, 10, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-08-03', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-17 06:00:00'),
(62, 44, 13, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-08-12', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-26 06:00:00'),
(63, 45, 10, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-08-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-07 06:00:00'),
(64, 46, 10, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-09-08', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-01 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-22 06:00:00'),
(65, 47, 10, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-09-15', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-10 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-07 09:04:22', '2026-09-29 06:00:00'),
(66, 48, 16, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-05-26', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-20 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-08 06:00:00'),
(67, 49, 16, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-06-02', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-16 06:00:00'),
(68, 50, 14, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-06-11', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-25 06:00:00'),
(69, 51, 14, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-06-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-08 06:00:00'),
(70, 52, 14, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-07-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-02 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-23 06:00:00'),
(71, 53, 14, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-07-21', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-04 06:00:00'),
(72, 54, 14, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-08-03', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-17 06:00:00'),
(73, 55, 14, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-08-12', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-26 06:00:00'),
(74, 56, 14, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-08-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-07 06:00:00'),
(75, 57, 14, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-09-08', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-01 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-22 06:00:00'),
(76, 58, 14, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-09-15', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-10 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-07 09:04:22', '2026-09-29 06:00:00'),
(77, 59, 14, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-05-26', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-20 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-08 06:00:00'),
(78, 60, 14, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-06-02', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-16 06:00:00'),
(79, 61, 14, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-06-11', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-25 06:00:00'),
(80, 62, 14, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-06-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-08 06:00:00'),
(81, 63, 14, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-07-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-02 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-23 06:00:00'),
(82, 64, 14, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-07-21', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-04 06:00:00'),
(83, 65, 14, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-08-03', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-17 06:00:00'),
(84, 66, 14, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-08-12', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-26 06:00:00'),
(85, 67, 14, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-08-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-07 06:00:00'),
(86, 68, 14, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-09-08', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-01 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-22 06:00:00'),
(87, 69, 11, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-09-15', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-10 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-07 09:04:22', '2026-09-29 06:00:00'),
(88, 70, 11, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-05-26', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-20 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-08 06:00:00'),
(89, 71, 11, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-06-02', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-16 06:00:00'),
(90, 72, 11, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-06-11', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-25 06:00:00'),
(91, 73, 11, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-06-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-08 06:00:00'),
(92, 74, 11, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-07-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-02 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-23 06:00:00'),
(93, 75, 11, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-07-21', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-04 06:00:00'),
(94, 76, 11, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-08-03', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-17 06:00:00'),
(95, 77, 11, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-08-12', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-26 06:00:00'),
(96, 78, 11, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-08-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-07 06:00:00'),
(97, 79, 11, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-09-08', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-01 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-22 06:00:00'),
(98, 80, 11, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-09-15', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-10 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-07 09:04:22', '2026-09-29 06:00:00'),
(99, 81, 11, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-05-26', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-20 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-08 06:00:00'),
(100, 82, 12, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-06-02', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-05-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-16 06:00:00'),
(101, 83, 11, 'Mental Health', 2, NULL, 19, 'Sleep routine disruption and burnout from exam preparation.', '2026-06-11', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-06-25 06:00:00'),
(102, 84, 12, 'Career Guidance', 4, NULL, 25, 'Clarification of elective tracks and future career opportunities.', '2026-06-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-06-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-08 06:00:00'),
(103, 85, 11, 'Career Guidance', 4, NULL, 25, 'Internship readiness and professional development counseling.', '2026-07-09', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-02 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-07-23 06:00:00'),
(104, 86, 12, 'Financial Concern', 5, NULL, 30, 'Advice on balancing part-time employment with academic subjects.', '2026-07-21', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-15 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-04 06:00:00'),
(105, 87, 11, 'Academic Difficulty', 1, NULL, 5, 'Difficulty in time management and adapting to modular laboratory schedules.', '2026-08-03', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-07-28 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-17 06:00:00'),
(106, 88, 12, 'Academic Difficulty', 1, NULL, 5, 'Struggling with midterm subjects and heavy exam workload.', '2026-08-12', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-05 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-08-26 06:00:00'),
(107, 89, 11, 'Personal/Family', 3, NULL, 21, 'Family communication issues and balancing household responsibilities.', '2026-08-24', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-08-18 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-07 06:00:00'),
(108, 90, 12, 'Personal/Family', 3, NULL, 21, 'Adjustment difficulties in university environment and social circles.', '2026-09-08', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-01 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-03 23:34:53', '2026-09-22 06:00:00'),
(109, 91, 11, 'Mental Health', 2, NULL, 19, 'General stress and anxiety management techniques for daily coursework.', '2026-09-15', '10:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Counseling sessions completed successfully. Goals achieved.', NULL, '2026-09-10 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-07 09:04:22', '2026-09-29 06:00:00'),
(111, 16, 12, 'Mental Health', 2, NULL, 19, 'Experiencing high exam anxiety and sleep difficulties before coding midterms.', '2026-10-01', '10:15 AM', 'Face-to-Face', 'High', 'Done', 'Completed relaxation breathing exercises and test-taking cognitive reframing.', '2026-10-01 10:15:00', '2026-10-01 02:15:00', '2026-10-21 10:24:50', 1, '2026-10-09 07:11:35', '2026-10-01 02:15:00'),
(112, 93, 12, 'Financial Concern', 5, NULL, 30, 'Seeking guidance regarding student assistantship opportunities and delayed tuition assistance.', '2026-10-01', '02:00 PM', 'Face-to-Face', 'Normal', 'Done', 'Scheduled consultation with scholarship unit.', '2026-10-01 14:00:00', '2026-10-01 06:00:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-10-01 06:00:00'),
(113, 71, 11, 'Personal/Family', 3, NULL, 21, 'Homesickness and difficulty adjusting to living in boarding house away from family.', '2026-10-01', '03:45 PM', 'Online', 'Normal', 'Done', NULL, NULL, '2026-10-01 07:45:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-09-30 16:00:00'),
(114, 52, 14, 'Academic Difficulty', 1, NULL, 5, 'Need advice on balancing community healthcare duty hours and theoretical subjects.', '2026-10-02', '09:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Created weekly time-blocking study plan.', '2026-10-02 09:00:00', '2026-10-02 01:00:00', '2026-10-21 10:24:50', 1, '2026-10-09 07:11:35', '2026-10-02 01:00:00'),
(115, 15, 16, 'Career Guidance', 4, NULL, 25, 'Uncertain about nursing career path vs medical technology.', '2026-10-02', '11:30 AM', 'Face-to-Face', 'Normal', 'Done', 'Conducted career interest inventory and values assessment.', '2026-10-02 11:30:00', '2026-10-02 03:30:00', '2026-10-21 10:24:50', 1, '2026-10-09 07:11:35', '2026-10-02 03:30:00'),
(116, 33, 12, 'Career Guidance', 4, NULL, 25, 'Looking for advice on choosing between Database Administration and Systems Analysis capstone tracks.', '2026-10-02', '01:30 PM', 'Face-to-Face', 'Normal', 'Done', 'Consultation scheduled to review industry internship alignment.', '2026-10-02 13:30:00', '2026-10-02 05:30:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-10-02 05:30:00'),
(117, 95, 12, 'Academic Difficulty', 1, NULL, 5, 'Failing integral calculus quizzes and feeling overwhelmed.', '2026-10-02', '04:00 PM', 'Face-to-Face', 'High', 'Done', 'Referred to peer tutoring program and math faculty consultation.', '2026-10-02 16:00:00', '2026-10-02 08:00:00', '2026-10-21 10:24:50', 1, '2026-10-09 08:00:32', '2026-10-02 08:00:00'),
(118, 69, 11, 'Mental Health', 2, NULL, 19, 'Symptoms of burnout and emotional fatigue from academic workload.', '2026-10-03', '09:30 AM', 'Face-to-Face', 'Normal', 'Done', 'Practiced self-care planning and boundary setting with group project demands.', '2026-10-03 09:30:00', '2026-10-03 01:30:00', '2026-10-21 10:24:50', 1, '2026-10-11 02:39:47', '2026-10-03 01:30:00'),
(120, 32, 13, 'Financial Concern', 5, NULL, 30, 'Inability to purchase required laptop for mobile development coursework.', '2026-10-03', '02:15 PM', 'Face-to-Face', 'Normal', 'Done', NULL, NULL, '2026-10-03 06:15:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-10-02 16:00:00'),
(121, 50, 14, 'Personal/Family', 3, NULL, 21, 'Interpersonal conflict with dormitory roommates affecting study focus.', '2026-10-03', '03:30 PM', 'Face-to-Face', 'Normal', 'Done', 'Facilitated conflict resolution communication tips.', '2026-10-03 15:30:00', '2026-10-03 07:30:00', '2026-10-21 10:24:50', 1, '2026-10-11 02:39:47', '2026-10-03 07:30:00'),
(122, 92, 12, 'Academic Difficulty', 1, NULL, 5, 'Difficulty understanding mechanics of deformable bodies concepts.', '2026-10-04', '08:45 AM', 'Face-to-Face', 'Normal', 'Done', 'Assisted in organizing study group sessions.', '2026-10-04 08:45:00', '2026-10-04 00:45:00', '2026-10-21 10:24:50', 1, '2026-10-11 02:39:47', '2026-10-04 00:45:00'),
(123, 72, 11, 'Career Guidance', 4, NULL, 25, 'Inquiring about graduate school prerequisites for clinical psychology license.', '2026-10-04', '10:30 AM', 'Online', 'Normal', 'Done', 'Provided guidance roadmap for CHED/PRC psychologist licensure requirements.', '2026-10-04 10:30:00', '2026-10-04 02:30:00', '2026-10-21 10:24:50', 1, '2026-10-11 02:39:47', '2026-10-04 02:30:00'),
(124, 30, 12, 'Career Guidance', 4, NULL, 25, 'Resume review and interview preparation for upcoming IT internship placements.', '2026-10-04', '01:00 PM', 'Face-to-Face', 'Normal', 'Done', 'Mock interview and portfolio review scheduled.', '2026-10-04 13:00:00', '2026-10-04 05:00:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-10-04 05:00:00'),
(125, 28, 10, 'Mental Health', 2, NULL, 19, 'Frequent panic attacks during hospital ward simulations.', '2026-10-04', '02:45 PM', 'Face-to-Face', 'High', 'Done', 'Grounding techniques and progressive muscle relaxation taught.', '2026-10-04 14:45:00', '2026-10-04 06:45:00', '2026-10-21 10:24:50', 1, '2026-10-11 07:57:29', '2026-10-04 06:45:00'),
(126, 53, 14, 'Academic Difficulty', 1, NULL, 5, 'Concerns regarding completion of required delivery case counts before graduation.', '2026-10-05', '09:15 AM', 'Face-to-Face', 'Normal', 'Done', 'Liaised with clinical coordinator to track student case completions.', '2026-10-05 09:15:00', '2026-10-05 01:15:00', '2026-10-21 10:24:50', 1, '2026-10-12 17:34:08', '2026-10-05 01:15:00'),
(127, 94, 12, 'Career Guidance', 4, NULL, 25, 'Career counseling on site engineering vs structural design firm opportunities.', '2026-10-05', '11:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Explored industry career pathways and board review timetables.', '2026-10-05 11:00:00', '2026-10-05 03:00:00', '2026-10-21 10:24:50', 1, '2026-10-12 17:34:08', '2026-10-05 03:00:00'),
(128, 70, 11, 'Personal/Family', 3, NULL, 21, 'Coping with grief and loss of a close grandparent during final semester thesis defense.', '2026-10-05', '01:30 PM', 'Face-to-Face', 'High', 'Done', 'Provided bereavement support and compassionate academic coordination.', '2026-10-05 13:30:00', '2026-10-05 05:30:00', '2026-10-21 10:24:50', 1, '2026-10-12 17:34:08', '2026-10-05 05:30:00'),
(129, 18, 12, 'Other', NULL, NULL, NULL, 'Requesting general orientation regarding university counseling and testing services.', '2026-10-05', '03:00 PM', 'Face-to-Face', 'Normal', 'Done', 'Student resolved inquiry during freshman orientation seminar.', NULL, '2026-10-05 07:00:00', '2026-10-12 17:34:08', 1, '2026-10-12 17:34:08', '2026-10-04 16:00:00'),
(130, 17, 16, 'Financial Concern', 5, NULL, 30, 'Financial hardship with clinical uniform and medical equipment costs.', '2026-10-06', '09:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Referred to student welfare fund and textbook assistance program.', '2026-10-06 09:00:00', '2026-10-06 01:00:00', '2026-10-21 10:24:50', 1, '2026-10-14 11:45:21', '2026-10-06 01:00:00'),
(131, 99, 12, 'Mental Health', 2, NULL, 19, 'Social anxiety participating in group reports and engineering drawing presentations.', '2026-10-06', '10:30 AM', 'Face-to-Face', 'Normal', 'Done', 'Public speaking confidence exercises and desensitization coaching.', '2026-10-06 10:30:00', '2026-10-06 02:30:00', '2026-10-21 10:24:50', 1, '2026-10-14 11:45:21', '2026-10-06 02:30:00'),
(132, 54, 14, 'Career Guidance', 4, NULL, 25, 'Preparation for rural health unit deployment vs private hospital maternity care.', '2026-10-06', '02:00 PM', 'Face-to-Face', 'Normal', 'Done', 'Discussed DOH deployment programs and community practice opportunities.', '2026-10-06 14:00:00', '2026-10-06 06:00:00', '2026-10-21 10:24:50', 1, '2026-10-14 11:45:21', '2026-10-06 06:00:00'),
(133, 75, 11, 'Academic Difficulty', 1, NULL, 5, 'Trouble taking structured notes in psychological statistics lecture.', '2026-10-06', '03:30 PM', 'Online', 'Normal', 'Done', 'Student requested non-counseling schedule conflict; advised to attend subject consultation hours.', NULL, '2026-10-06 07:30:00', '2026-10-21 10:24:50', 1, '2026-10-12 17:34:08', '2026-10-05 16:00:00'),
(134, 36, 13, 'Academic Difficulty', 1, NULL, 5, 'Struggling with data structures laboratory assignments and submission deadlines.', '2026-10-07', '08:30 AM', 'Face-to-Face', 'Normal', 'Done', 'Created debugging milestones and pomodoro study schedule.', '2026-10-07 08:30:00', '2026-10-07 00:30:00', '2026-10-21 10:24:50', 1, '2026-10-14 11:45:21', '2026-10-07 00:30:00'),
(135, 29, 10, 'Personal/Family', 3, NULL, 21, 'Caregiver strain at home while balancing intensive medical-surgical nursing duties.', '2026-10-07', '10:00 AM', 'Face-to-Face', 'High', 'Done', 'Explored family care support networks and psychological decompression routines.', '2026-10-07 10:00:00', '2026-10-07 02:00:00', '2026-10-21 10:24:50', 1, '2026-10-14 11:45:21', '2026-10-07 02:00:00'),
(136, 96, 12, 'Career Guidance', 4, NULL, 25, 'Inquiring about student chapter membership in PICE and professional development.', '2026-10-07', '11:30 AM', 'Face-to-Face', 'High', 'Done', NULL, '2026-10-09 08:09:00', '2026-10-07 03:30:00', '2026-10-21 10:24:50', 1, '2026-10-20 08:53:05', '2026-10-09 00:09:00'),
(137, 76, 11, 'Mental Health', 2, NULL, 19, 'Persistent low mood and loss of motivation for school activities.', '2026-10-07', '02:00 PM', 'Face-to-Face', 'High', 'Done', 'Behavioral activation schedule initiated; regular follow-up planned.', '2026-10-07 14:00:00', '2026-10-07 06:00:00', '2026-10-21 10:24:50', 1, '2026-10-14 11:45:21', '2026-10-07 06:00:00'),
(138, 51, 4, 'Financial Concern', 5, NULL, 30, 'Transportation allowance constraints commuting daily from distant barangay.', '2026-10-07', '03:30 PM', 'Online', 'Normal', 'Done', 'Assigned by Head Counselor to Maria Reyes (Guidance Counselor)', '2026-07-20 10:00:00', '2026-10-07 07:30:00', '2026-10-21 10:24:50', 1, '2026-10-11 12:13:50', '2026-07-20 02:00:00'),
(139, 16, 12, 'Academic Stress & Workload', 1, NULL, 7, 'Experiencing difficulty keeping up with programming projects and balancing study schedule.', '2026-10-15', '09:00 AM', 'Face-to-Face', 'Normal', 'Done', 'Appointment confirmed at Guidance Office Room 201.', '2026-10-15 09:00:00', '2026-10-11 02:15:00', '2026-10-21 10:24:50', 0, NULL, '2026-10-21 10:17:29'),
(140, 17, 16, 'Career Guidance & Direction', 4, NULL, 25, 'Seeking guidance on nursing clinical duty preparation and career pathways after graduation.', '2026-10-15', '01:30 PM', 'Face-to-Face', 'Normal', 'Approved', 'Face-to-face consultation confirmed at Guidance Suite A.', '2026-10-15 13:30:00', '2026-10-11 03:30:00', '2026-10-21 10:24:50', 0, NULL, NULL),
(141, 18, 12, 'Personal & Emotional Concerns', 2, NULL, 18, 'Feeling overwhelmed with personal circumstances affecting focus during lectures.', '2026-10-16', '10:00 AM', 'Face-to-Face', 'High', 'Pending', NULL, NULL, '2026-10-11 06:00:00', '2026-10-21 10:24:50', 0, NULL, NULL),
(142, 19, 10, 'Time Management & Study Habits', 1, NULL, 8, 'Need assistance organizing study routine for major anatomy examinations.', '2026-10-16', '02:00 PM', 'Online', 'Normal', 'Approved', 'Online Zoom link will be provided prior to meeting.', '2026-10-16 14:00:00', '2026-10-11 07:20:00', '2026-10-21 10:24:50', 0, NULL, NULL),
(143, 20, 13, 'Family & Relationship Matters', 3, NULL, 21, 'Dealing with interpersonal conflicts at home causing concentration issues in school.', '2026-10-19', '11:00 AM', 'Face-to-Face', 'Normal', 'Pending', NULL, NULL, '2026-10-11 08:00:00', '2026-10-21 10:24:50', 0, NULL, NULL),
(144, 21, NULL, 'Academic Adjustment', 1, NULL, 6, 'First year college transition adjustments and anxiety regarding midterm assessments.', '2026-10-19', '03:00 PM', 'Face-to-Face', 'Normal', 'Approved', 'Scheduled at Guidance Counseling Main Office.', '2026-10-19 15:00:00', '2026-10-11 08:45:00', '2026-10-21 10:24:50', 0, NULL, NULL),
(145, 22, 12, 'Peer & Social Concerns', 2, NULL, 17, 'Navigating group dynamics and social anxiety in team collaboration activities.', '2026-10-20', '09:30 AM', 'Face-to-Face', 'Normal', 'Done', NULL, '2026-10-16 12:05:00', '2026-10-11 09:10:00', '2026-10-21 10:24:50', 0, NULL, '2026-10-21 10:17:40'),
(146, 23, 16, 'Career Guidance & Direction', 4, NULL, 25, 'Discussion regarding hospital affiliation options and career guidance.', '2026-10-21', '01:00 PM', 'Face-to-Face', 'Normal', 'Approved', 'Confirmed schedule at Counseling Room 102.', '2026-10-21 13:00:00', '2026-10-11 09:30:00', '2026-10-21 10:24:50', 0, NULL, NULL),
(147, 24, 14, 'Mental Health & Well-being Support', 2, NULL, 19, 'Experiencing sleep disturbances and test-related anxiety symptoms.', '2026-10-22', '10:30 AM', 'Face-to-Face', 'High', 'Pending', NULL, NULL, '2026-10-11 10:00:00', '2026-10-21 10:24:50', 0, NULL, NULL),
(148, 25, 11, 'Motivation & Goal Setting', NULL, NULL, NULL, 'Seeking encouragement and guidance on maintaining academic motivation for finals.', '2026-10-23', '02:30 PM', 'Online', 'Normal', 'Pending', NULL, NULL, '2026-10-11 10:30:00', '2026-10-11 12:12:39', 0, NULL, NULL),
(149, 22, 12, 'Peer & Social Concerns', 2, NULL, 17, 'Follow-up session (scheduled by counselor).', NULL, NULL, 'Face-to-Face', 'Normal', 'Approved', '[Follow-up Appointment]\nMode: Face-to-Face\nRoom/Location: Guidance Office', '2026-10-29 09:00:00', '2026-10-14 12:23:54', '2026-10-21 10:24:50', 0, NULL, NULL),
(150, 131, NULL, 'Student have multiple failed subjects', 1, NULL, 1, 'Failed due to work\n\nAction Taken:\nn/a', NULL, NULL, 'Face-to-Face', 'Normal', 'Rejected', '', NULL, '2026-10-14 14:59:16', '2026-10-21 10:24:50', 0, NULL, NULL),
(151, 131, 12, 'Depressed mood', 2, NULL, 12, 'test\n\nAction Taken:\ntest', NULL, NULL, 'Online', 'High', 'Done', 'opptionm', '2026-10-22 08:56:00', '2026-10-20 08:54:40', '2026-10-21 10:24:50', 0, NULL, '2026-10-21 08:01:03'),
(152, 131, 12, 'Relationship issue/Conflict', 2, NULL, 16, 'TEST\n\nAction Taken:\nTEEST', NULL, NULL, 'Face-to-Face', 'High', 'Done', NULL, '2026-10-24 08:27:00', '2026-10-21 08:26:05', '2026-10-21 10:24:50', 0, NULL, '2026-10-21 09:38:20'),
(153, 131, 12, 'Others (Social/Personal)', 2, NULL, 20, 'DEPRESS\n\nAction Taken:\nDEPRESS', NULL, NULL, 'Face-to-Face', 'Normal', 'Done', NULL, '2026-10-23 09:50:00', '2026-10-21 09:47:30', '2026-10-21 10:24:50', 0, NULL, '2026-10-21 09:52:46'),
(154, 131, 12, 'Overwhelming Stress', 2, NULL, 15, 'des\n\nAction Taken:\ndes', NULL, NULL, 'Face-to-Face', 'High', 'Approved', NULL, '2026-10-24 09:57:00', '2026-10-21 09:53:13', '2026-10-21 10:24:50', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `counselors`
--

CREATE TABLE `counselors` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `middle_name` varchar(80) DEFAULT NULL,
  `suffix` varchar(20) DEFAULT NULL,
  `designation` varchar(120) DEFAULT NULL,
  `specialization` varchar(500) DEFAULT NULL,
  `can_manage_requests` tinyint(1) NOT NULL DEFAULT 1,
  `assigned_program` varchar(500) DEFAULT NULL,
  `license_number` varchar(60) DEFAULT NULL,
  `availability` varchar(120) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `counselors`
--

INSERT INTO `counselors` (`id`, `user_id`, `first_name`, `last_name`, `middle_name`, `suffix`, `designation`, `specialization`, `can_manage_requests`, `assigned_program`, `license_number`, `availability`, `profile_photo`, `created_at`, `updated_at`) VALUES
(4, 23, 'Hannah', 'Quiambao', NULL, NULL, 'Head Guidance Counselor', 'Leadership & Administration', 1, NULL, 'RGC-00123', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-07-16 08:50:53', '2026-10-04 02:13:24'),
(9, 133, 'Ma. Fatima', 'Estacion', 'B.', NULL, 'OIC Vice President for Regal Formation and Student Life', 'MAED, LPT, RGC, RPM', 1, '-', 'RGC-00101', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-03 23:32:52'),
(10, 134, 'Hanna', 'Quiambao', 'O.', NULL, 'Director, Center for Student Life', '2nd Year, 3rd Year, 4th Year', 1, 'BS Nursing', 'RGC-00102', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-04 00:44:12'),
(11, 135, 'Michael', 'Mendoza', 'A.', NULL, 'Guidance Counselor', '1st Year, 2nd Year', 1, 'BS Psychology', 'RGC-00103', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-04 00:44:12'),
(12, 136, 'Rose Anne Kristalene', 'Canaria', 'C.', NULL, 'Guidance Counselor', '1st Year, 3rd Year, 4th Year', 1, 'BS Information Systems, BS Civil Engineering', 'RGC-00104', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-04 00:44:12'),
(13, 137, 'Karen', 'Combo', 'J.', NULL, 'Guidance Counselor', '2nd Year, 3rd Year, 4th Year', 1, 'BS Information Systems', 'RGC-00105', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-04 00:44:12'),
(14, 138, 'Mike Louis', 'Trapani', 'S.', NULL, 'Guidance Counselor', '1st Year, 2nd Year, 3rd Year, 4th Year', 1, 'BS Midwifery', 'RPM-00106', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-04 00:44:12'),
(15, 139, 'Angustia', 'Segubre', 'S.', NULL, 'Guidance Counselor', '1st Year, 2nd Year', 1, 'BS Social Work', 'RGC-00107', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-04 00:44:12'),
(16, 140, 'Garry', 'Galit', 'L.', NULL, 'Guidance Counselor', '1st Year, 2nd Year', 1, 'BS Nursing, BS Legal Studies', 'RGC-00108', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-04 00:44:12'),
(17, 141, 'Pearlyn Joy Alexia', 'Mones', NULL, NULL, 'Psychometrician', 'RPM, LPT', 1, '-', 'RPM-00109', 'Mon–Fri (8:00 AM - 5:00 PM)', NULL, '2026-10-03 23:32:52', '2026-10-03 23:32:52');

-- --------------------------------------------------------

--
-- Table structure for table `counselor_reports`
--

CREATE TABLE `counselor_reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `signature_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `information_services`
--

CREATE TABLE `information_services` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `service_type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `target_date` date NOT NULL,
  `target_time` varchar(60) DEFAULT NULL,
  `venue` varchar(255) DEFAULT 'Guidance Office / Main Hall',
  `target_audience` varchar(150) NOT NULL DEFAULT 'All Students',
  `status` enum('Planned','Open','Ongoing','Completed','Cancelled') NOT NULL DEFAULT 'Planned',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `information_services`
--

INSERT INTO `information_services` (`id`, `title`, `service_type`, `description`, `target_date`, `target_time`, `venue`, `target_audience`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Freshman Orientation & Guidance Walkthrough', 'Orientation', 'Comprehensive orientation to university life, academic adjustments, mental health resources, and guidance counseling services for new collegiate students.', '2026-11-05', '', 'Guidance Room', '1st Year Students', 'Open', NULL, '2026-10-04 04:29:00', '2026-10-14 16:19:59'),
(2, 'Mental Health Awareness Campaign & Wellness Week', 'Orientation', 'A week-long university-wide advocacy featuring interactive mindfulness sessions, expressive arts, and confidential mental wellness check-ins.', '2026-10-12', '', 'Guidance RoomGuidance Room', 'All Students', 'Planned', NULL, '2026-10-04 04:29:00', '2026-10-04 05:04:53'),
(3, 'Career Pathways Expo & Industry Transition Forum', 'Orientation', 'Career coaching, resume polishing workshops, mock interview simulations, and internship linkage forum for senior students.', '2026-11-20', '', 'Guidance Room', '3rd & 4th Year Students', 'Planned', NULL, '2026-10-04 04:29:00', '2026-10-04 05:04:58'),
(4, 'Stress Management & Academic Resilience Workshop', 'Workshops', 'Learn practical coping strategies, time-management techniques, and relaxation methods for overcoming exam anxieties and academic pressure.', '2026-10-25', '10:00', 'Guidance Room', 'All Students', 'Open', NULL, '2026-10-04 04:29:00', '2026-10-14 16:19:32'),
(5, 'Peer Facilitator & Student Leadership Training', 'Guidance Activities', 'Specialized training for student leaders and peer counselors to provide peer-to-peer emotional support and crisis reporting.', '2026-10-30', '', 'Guidance Room', 'All Students', 'Planned', NULL, '2026-10-04 04:29:00', '2026-10-14 16:19:47'),
(7, 'MENTAL HEALTH AWARENESS PROGRAM 2026', 'Mental Health Awareness', 'The Guidance and Counseling Services and Career Development Unit (GCSCAU) of Kolehiyo ng Lungsod ng Dasmariñas invites all students to participate in our upcoming Mental Health Awareness Program 2026.\n\nThis program aims to raise awareness about the importance of mental health, encourage students to seek support when needed, and promote a safe and understanding school environment.\n\nTopics include:\n\nUnderstanding mental health and emotional well-being\n\nRecognizing signs of stress and anxiety\n\nDeveloping healthy coping strategies\n\nBreaking the stigma surrounding mental health\n\nSupporting friends and classmates\n\nKnowing when and where to seek professional help\n\nAll KLD students are encouraged to participate and learn how to take better care of their mental and emotional well-being.\n\nFurther details regarding the schedule, venue, and registration will be announced soon.\n\nRemember: Your mental health matters. Seeking help is a sign of strength.', '2026-10-30', '09:00', 'Guidance Office / Main Hall', 'All Students', 'Planned', 23, '2026-10-14 16:30:42', '2026-10-14 16:30:42');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `sender_id` int(10) UNSIGNED NOT NULL,
  `receiver_id` int(10) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `body`, `is_read`, `sent_at`) VALUES
(4, 1, 2, 'Hello Jazrell! I received your message. How can I help you today?', 0, '2026-04-29 12:52:59'),
(5, 1, 2, 'Hi, Jaz. This is a test message', 0, '2026-04-29 13:16:19'),
(9, 1, 2, 'Hi', 0, '2026-04-29 13:48:47'),
(10, 1, 2, 'Helo', 0, '2026-04-29 14:04:30'),
(36, 46, 134, 'hi', 1, '2026-10-04 01:41:38'),
(43, 134, 134, 'hai', 1, '2026-10-11 07:59:47'),
(49, 134, 46, 'hai', 0, '2026-10-11 08:00:45'),
(51, 37, 136, 'Good Day I want to cancel my appointment', 1, '2026-10-14 12:36:00'),
(52, 136, 37, 'Hello ok', 1, '2026-10-14 12:57:21'),
(53, 136, 132, 'hi', 0, '2026-10-14 12:57:34'),
(54, 37, 136, 'hellllo', 1, '2026-10-14 12:57:39');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(191) NOT NULL,
  `code` char(6) NOT NULL,
  `type` enum('register','reset') NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `email`, `code`, `type`, `expires_at`, `used`, `created_at`) VALUES
(6, 'lrdortega@kld.edu.ph', '116186', 'register', '2026-03-20 11:20:32', 0, '2026-03-20 11:05:32'),
(9, 'tester123@kld.edu.ph', '305331', 'register', '2026-03-20 14:44:08', 1, '2026-03-20 14:36:42'),
(10, 'tester123@kld.edu.ph', '201598', 'register', '2026-03-20 14:59:08', 0, '2026-03-20 14:44:08'),
(15, 'jclepardo@kld.edu.ph', '920600', 'register', '2026-04-07 13:44:24', 1, '2026-04-07 13:41:41'),
(17, 'jclepardo@kld.edu.ph', '099835', 'register', '2026-04-07 13:44:47', 1, '2026-04-07 13:44:24'),
(18, 'jlsgereros@kld.edu.ph', '604627', 'register', '2026-04-18 14:40:47', 1, '2026-04-18 14:30:29'),
(19, 'jlsgereros@kld.edu.ph', '209886', 'register', '2026-04-18 14:55:47', 0, '2026-04-18 14:40:47'),
(21, 'juan.delacruz@kld.edu.ph', '365683', 'register', '2026-04-29 10:31:53', 0, '2026-04-29 10:16:53'),
(22, 'real-student-test-1@kld.edu.ph', '854730', 'register', '2026-04-29 13:01:55', 0, '2026-04-29 12:46:55'),
(24, 'jlpgaloyo@kld.edu.ph', '953446', 'register', '2026-05-02 03:45:47', 1, '2026-05-02 03:45:04'),
(26, 'head@kld.edu.ph', '591806', 'reset', '2026-07-16 14:31:58', 1, '2026-07-16 09:08:24'),
(29, 'reyes@kld.edu.ph', '891841', 'reset', '2026-07-16 13:31:12', 1, '2026-07-16 13:30:39'),
(30, 'jclepardo@kld.edu.ph', '653795', 'reset', '2026-07-16 14:30:42', 1, '2026-07-16 14:29:55'),
(31, 'head@kld.edu.ph', '421222', 'reset', '2026-07-16 14:32:12', 1, '2026-07-16 14:31:58'),
(32, 'jlsgerero@kld.edu.ph', '226796', 'register', '2026-10-02 06:54:20', 1, '2026-10-02 06:54:01'),
(33, 'lrdortega@kld.edu.ph', '219184', 'reset', '2026-10-02 10:46:30', 1, '2026-10-02 10:46:01'),
(34, 'jlpgaloyo@kld.edu.ph', '960068', 'register', '2026-10-09 07:25:06', 1, '2026-10-09 07:24:23'),
(35, 'jlpgaloyo@kld.edu.ph', '956765', 'register', '2026-10-09 07:25:25', 1, '2026-10-09 07:25:18'),
(36, 'jlpgaloyo@kld.edu.ph', '809485', 'register', '2026-10-09 07:25:31', 1, '2026-10-09 07:25:25'),
(37, 'jlpgaloyo@kld.edu.ph', '992892', 'register', '2026-10-09 07:25:38', 1, '2026-10-09 07:25:31'),
(38, 'jlpgaloyo@kld.edu.ph', '650577', 'register', '2026-10-09 07:40:38', 0, '2026-10-09 07:25:38'),
(39, 'jlpgaloyos@kld.edu.ph', '368417', 'register', '2026-10-09 07:29:11', 1, '2026-10-09 07:28:41'),
(40, 'jlpgaloyo@kld.edu.ph', '520519', 'reset', '2026-10-09 07:31:22', 1, '2026-10-09 07:29:58'),
(41, 'jlpgaloyo@kld.edu.ph', '996707', 'reset', '2026-10-09 07:46:22', 0, '2026-10-09 07:31:22'),
(42, 'jaygaloyo@kld.edu.ph', '696218', 'register', '2026-10-09 07:37:12', 1, '2026-10-09 07:36:34'),
(43, 'jaygaloyo@kld.edu.ph', '637482', 'register', '2026-10-09 07:38:02', 1, '2026-10-09 07:37:12'),
(54, 'fresh_c33fd557_1791539221@kld.edu.ph', '680220', 'register', '2026-10-09 10:02:01', 0, '2026-10-09 09:47:01'),
(55, 'fresh_d3d53cff_1791539226@kld.edu.ph', '879236', 'register', '2026-10-09 10:02:06', 0, '2026-10-09 09:47:06'),
(58, 'head@kld.edu.ph', '549282', 'reset', '2026-10-12 17:33:24', 1, '2026-10-11 09:40:01'),
(59, 'head@kld.edu.ph', '979160', 'reset', '2026-10-12 17:33:57', 1, '2026-10-12 17:33:24'),
(60, 'jlsgerero@kld.edu.ph', '848101', 'register', '2026-10-14 14:52:03', 1, '2026-10-14 14:51:42'),
(61, 'jlsgerero@kld.edu.ph', '329017', 'reset', '2026-10-14 14:52:25', 1, '2026-10-14 14:52:10'),
(62, 'admin@kld.edu.ph', '257550', 'reset', '2026-10-14 15:44:12', 1, '2026-10-14 15:42:43'),
(63, 'jlsgerero@kld.edu.ph', '774744', 'reset', '2026-10-20 08:52:25', 1, '2026-10-20 08:51:56');

-- --------------------------------------------------------

--
-- Table structure for table `referrals`
--

CREATE TABLE `referrals` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `student_number` varchar(50) NOT NULL,
  `student_name` varchar(150) NOT NULL,
  `counselor_id` int(11) DEFAULT NULL,
  `counselor_name` varchar(150) DEFAULT NULL,
  `reason` text NOT NULL,
  `referred_to` varchar(255) NOT NULL,
  `status` enum('Pending','Referred','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  `referred_by` varchar(100) DEFAULT 'Head Guidance',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `referrals`
--

INSERT INTO `referrals` (`id`, `student_id`, `student_number`, `student_name`, `counselor_id`, `counselor_name`, `reason`, `referred_to`, `status`, `referred_by`, `created_at`, `updated_at`) VALUES
(1, 15, '2026-00125', 'Angela Marie Santos', 10, 'Hanna Quiambao', 'Student exhibiting acute anxiety and panic symptoms during exams. Needs psychological assessment.', 'Clinical Psychologist (KLD Wellness Clinic)', 'Referred', 'Head Guidance', '2026-10-07 17:23:30', '2026-10-07 17:23:30'),
(2, 16, '2024-0002', 'Patricia Anne Reyes', 12, 'Rose Anne Kristalene Canaria', 'Chronic insomnia and depressive mood affecting academic attendance. Medical evaluation recommended.', 'Psychiatrist / Neuro-Psych Specialist', 'Referred', 'Head Guidance', '2026-10-07 17:23:30', '2026-10-11 18:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `request_id` int(10) UNSIGNED DEFAULT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `counselor_id` int(10) UNSIGNED NOT NULL,
  `session_date` datetime NOT NULL,
  `duration_minutes` smallint(5) UNSIGNED DEFAULT 60,
  `concern_category` varchar(80) DEFAULT NULL,
  `session_notes` text DEFAULT NULL,
  `status` enum('Ongoing','Completed','For Follow-up','Referred') NOT NULL DEFAULT 'Ongoing',
  `counselor_remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `request_id`, `student_id`, `counselor_id`, `session_date`, `duration_minutes`, `concern_category`, `session_notes`, `status`, `counselor_remarks`, `created_at`, `updated_at`, `is_archived`, `archived_at`) VALUES
(11, 22, 100, 12, '2026-05-28 10:00:00', 60, 'Academic Difficulty', 'Intake session. Assessed academic challenges and daily routines.', 'Completed', 'Student showed high willingness to adopt a study schedule.', '2026-05-28 02:00:00', '2026-10-21 10:16:32', 1, '2026-10-11 02:39:47'),
(12, 22, 100, 12, '2026-06-12 10:00:00', 50, 'Academic Difficulty', 'Reviewed Pomodoro technique and stress coping mechanisms.', 'Completed', 'Significant progress in time management.', '2026-06-12 02:00:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(13, 22, 100, 12, '2026-07-10 10:00:00', 45, 'Academic Difficulty', 'Concluding evaluation. Prelim exam scores improved.', 'Completed', 'Goals met. Case successfully closed.', '2026-07-10 02:00:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(14, 23, 101, 12, '2026-06-25 14:00:00', 60, 'Personal/Family', 'Faculty Referral intake session. Student discussed balancing night shift BPO work with 8 AM classes.', 'Completed', 'Assisted with sleep schedule adjustment and study load prioritization.', '2026-06-25 06:00:00', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50'),
(15, 24, 15, 16, '2026-07-15 13:00:00', 60, 'Personal/Family', 'Explored career expectations and personal goals in BS Information System.', 'Completed', 'Student validated interest in system development.', '2026-07-15 05:00:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(16, 24, 15, 16, '2026-09-08 13:00:00', 45, 'Personal/Family', 'Follow-up check after midterms. High academic satisfaction reported.', 'Completed', 'Session finished successfully. No further follow-up required.', '2026-09-08 05:00:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(17, 25, 102, 13, '2026-09-18 11:00:00', 60, 'Academic Difficulty', 'Exam stress intake. Practiced cognitive reframing and deep breathing for tension headaches.', 'Completed', 'Follow-up scheduled on October 10 to review mock exam stress levels.', '2026-09-18 03:00:00', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50'),
(18, 26, 103, 12, '2026-09-05 15:00:00', 60, 'Mental Health', 'Friend referral intake. Explored grief stages and safe emotional outlets.', 'Completed', 'Referred to KLD Peer Facilitators and external grief counseling resources.', '2026-09-05 07:00:00', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50'),
(21, 34, 16, 12, '2026-06-02 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-02 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(22, 34, 16, 12, '2026-06-16 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-16 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(23, 35, 17, 16, '2026-06-11 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-11 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(24, 35, 17, 16, '2026-06-25 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-25 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(25, 36, 18, 12, '2026-06-24 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-24 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(26, 36, 18, 12, '2026-07-08 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-08 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(27, 37, 19, 16, '2026-07-09 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-09 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(28, 37, 19, 16, '2026-07-23 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-23 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(29, 38, 20, 12, '2026-07-21 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-21 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(30, 38, 20, 12, '2026-08-04 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-04 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(31, 39, 21, 16, '2026-08-03 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-03 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(32, 39, 21, 16, '2026-08-17 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-17 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(33, 40, 22, 12, '2026-08-12 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-12 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(34, 40, 22, 12, '2026-08-26 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-26 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(35, 41, 23, 16, '2026-08-24 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-24 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(36, 41, 23, 16, '2026-09-07 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-07 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(37, 42, 24, 12, '2026-09-08 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-08 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(38, 42, 24, 12, '2026-09-22 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-22 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(39, 43, 25, 16, '2026-09-15 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-15 02:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(40, 43, 25, 16, '2026-09-29 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-29 06:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(41, 44, 26, 12, '2026-05-26 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-05-26 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(42, 44, 26, 12, '2026-06-08 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-08 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(43, 45, 27, 16, '2026-06-02 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-02 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(44, 45, 27, 16, '2026-06-16 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-16 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(45, 46, 28, 10, '2026-06-11 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-11 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(46, 46, 28, 10, '2026-06-25 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-25 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(47, 47, 29, 10, '2026-06-24 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-24 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(48, 47, 29, 10, '2026-07-08 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-08 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(49, 48, 30, 13, '2026-07-09 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-09 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(50, 48, 30, 13, '2026-07-23 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-23 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(51, 49, 31, 10, '2026-07-21 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-21 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(52, 49, 31, 10, '2026-08-04 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-04 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(53, 50, 32, 13, '2026-08-03 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-03 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(54, 50, 32, 13, '2026-08-17 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-17 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(55, 51, 33, 13, '2026-08-12 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-12 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(56, 51, 33, 13, '2026-08-26 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-26 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(57, 52, 34, 13, '2026-08-24 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-24 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(58, 52, 34, 13, '2026-09-07 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-07 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(59, 53, 35, 10, '2026-09-08 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-08 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(60, 53, 35, 10, '2026-09-22 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-22 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(61, 54, 36, 13, '2026-09-15 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-15 02:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(62, 54, 36, 13, '2026-09-29 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-29 06:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(63, 55, 37, 13, '2026-05-26 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-05-26 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(64, 55, 37, 13, '2026-06-08 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-08 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(65, 56, 38, 13, '2026-06-02 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-02 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(66, 56, 38, 13, '2026-06-16 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-16 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(67, 57, 39, 10, '2026-06-11 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-11 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(68, 57, 39, 10, '2026-06-25 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-25 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(69, 58, 40, 13, '2026-06-24 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-24 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(70, 58, 40, 13, '2026-07-08 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-08 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(71, 59, 41, 13, '2026-07-09 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-09 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(72, 59, 41, 13, '2026-07-23 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-23 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(73, 60, 42, 13, '2026-07-21 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-21 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(74, 60, 42, 13, '2026-08-04 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-04 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(75, 61, 43, 10, '2026-08-03 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-03 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(76, 61, 43, 10, '2026-08-17 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-17 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(77, 62, 44, 13, '2026-08-12 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-12 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(78, 62, 44, 13, '2026-08-26 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-26 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(79, 63, 45, 10, '2026-08-24 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-24 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(80, 63, 45, 10, '2026-09-07 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-07 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(81, 64, 46, 10, '2026-09-08 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-08 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(82, 64, 46, 10, '2026-09-22 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-22 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(83, 65, 47, 10, '2026-09-15 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-15 02:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(84, 65, 47, 10, '2026-09-29 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-29 06:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(85, 66, 48, 16, '2026-05-26 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-05-26 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(86, 66, 48, 16, '2026-06-08 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-08 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(87, 67, 49, 16, '2026-06-02 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-02 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(88, 67, 49, 16, '2026-06-16 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-16 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(89, 68, 50, 14, '2026-06-11 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-11 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(90, 68, 50, 14, '2026-06-25 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-25 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(91, 69, 51, 14, '2026-06-24 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-24 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(92, 69, 51, 14, '2026-07-08 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-08 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(93, 70, 52, 14, '2026-07-09 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-09 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(94, 70, 52, 14, '2026-07-23 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-23 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(95, 71, 53, 14, '2026-07-21 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-21 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(96, 71, 53, 14, '2026-08-04 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-04 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(97, 72, 54, 14, '2026-08-03 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-03 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(98, 72, 54, 14, '2026-08-17 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-17 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(99, 73, 55, 14, '2026-08-12 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-12 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(100, 73, 55, 14, '2026-08-26 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-26 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(101, 74, 56, 14, '2026-08-24 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-24 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(102, 74, 56, 14, '2026-09-07 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-07 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(103, 75, 57, 14, '2026-09-08 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-08 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(104, 75, 57, 14, '2026-09-22 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-22 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(105, 76, 58, 14, '2026-09-15 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-15 02:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(106, 76, 58, 14, '2026-09-29 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-29 06:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(107, 77, 59, 14, '2026-05-26 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-05-26 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(108, 77, 59, 14, '2026-06-08 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-08 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(109, 78, 60, 14, '2026-06-02 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-02 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(110, 78, 60, 14, '2026-06-16 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-16 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(111, 79, 61, 14, '2026-06-11 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-11 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(112, 79, 61, 14, '2026-06-25 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-25 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(113, 80, 62, 14, '2026-06-24 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-24 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(114, 80, 62, 14, '2026-07-08 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-08 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(115, 81, 63, 14, '2026-07-09 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-09 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(116, 81, 63, 14, '2026-07-23 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-23 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(117, 82, 64, 14, '2026-07-21 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-21 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(118, 82, 64, 14, '2026-08-04 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-04 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(119, 83, 65, 14, '2026-08-03 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-03 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(120, 83, 65, 14, '2026-08-17 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-17 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(121, 84, 66, 14, '2026-08-12 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-12 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(122, 84, 66, 14, '2026-08-26 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-26 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(123, 85, 67, 14, '2026-08-24 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-24 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(124, 85, 67, 14, '2026-09-07 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-07 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(125, 86, 68, 14, '2026-09-08 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-08 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(126, 86, 68, 14, '2026-09-22 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-22 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(127, 87, 69, 11, '2026-09-15 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-15 02:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(128, 87, 69, 11, '2026-09-29 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-29 06:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(129, 88, 70, 11, '2026-05-26 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-05-26 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(130, 88, 70, 11, '2026-06-08 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-08 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(131, 89, 71, 11, '2026-06-02 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-02 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(132, 89, 71, 11, '2026-06-16 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-16 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(133, 90, 72, 11, '2026-06-11 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-11 02:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(134, 90, 72, 11, '2026-06-25 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-25 06:00:00', '2026-10-03 23:34:53', 1, '2026-10-03 23:34:53'),
(135, 91, 73, 11, '2026-06-24 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-24 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(136, 91, 73, 11, '2026-07-08 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-08 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(137, 92, 74, 11, '2026-07-09 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-09 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(138, 92, 74, 11, '2026-07-23 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-23 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(139, 93, 75, 11, '2026-07-21 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-21 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(140, 93, 75, 11, '2026-08-04 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-04 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(141, 94, 76, 11, '2026-08-03 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-03 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(142, 94, 76, 11, '2026-08-17 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-17 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(143, 95, 77, 11, '2026-08-12 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-12 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(144, 95, 77, 11, '2026-08-26 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-26 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(145, 96, 78, 11, '2026-08-24 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-24 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(146, 96, 78, 11, '2026-09-07 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-07 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(147, 97, 79, 11, '2026-09-08 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-08 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(148, 97, 79, 11, '2026-09-22 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-22 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(149, 98, 80, 11, '2026-09-15 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-15 02:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(150, 98, 80, 11, '2026-09-29 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-29 06:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(151, 99, 81, 11, '2026-05-26 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-05-26 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(152, 99, 81, 11, '2026-06-08 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-08 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(153, 100, 82, 12, '2026-06-02 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-02 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(154, 100, 82, 12, '2026-06-16 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-16 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(155, 101, 83, 11, '2026-06-11 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-11 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(156, 101, 83, 11, '2026-06-25 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-06-25 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(157, 102, 84, 12, '2026-06-24 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-06-24 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(158, 102, 84, 12, '2026-07-08 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-08 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(159, 103, 85, 11, '2026-07-09 10:00:00', 60, 'Career Guidance', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-09 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(160, 103, 85, 11, '2026-07-23 14:00:00', 45, 'Career Guidance', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-07-23 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(161, 104, 86, 12, '2026-07-21 10:00:00', 60, 'Financial Concern', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-07-21 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(162, 104, 86, 12, '2026-08-04 14:00:00', 45, 'Financial Concern', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-04 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(163, 105, 87, 11, '2026-08-03 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-03 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(164, 105, 87, 11, '2026-08-17 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-17 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(165, 106, 88, 12, '2026-08-12 10:00:00', 60, 'Academic Difficulty', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-12 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(166, 106, 88, 12, '2026-08-26 14:00:00', 45, 'Academic Difficulty', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-08-26 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(167, 107, 89, 11, '2026-08-24 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-08-24 02:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(168, 107, 89, 11, '2026-09-07 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-07 06:00:00', '2026-10-04 00:12:44', 1, '2026-10-03 23:34:53'),
(169, 108, 90, 12, '2026-09-08 10:00:00', 60, 'Personal/Family', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-08 02:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(170, 108, 90, 12, '2026-09-22 14:00:00', 45, 'Personal/Family', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-22 06:00:00', '2026-10-04 00:13:09', 1, '2026-10-03 23:34:53'),
(171, 109, 91, 11, '2026-09-15 10:00:00', 60, 'Mental Health', 'Intake evaluation and goal identification.', 'Completed', 'Student engaged actively in discussions.', '2026-09-15 02:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(172, 109, 91, 11, '2026-09-29 14:00:00', 45, 'Mental Health', 'Follow-up progress check and action plan review.', 'Completed', 'Counseling objectives accomplished. Case closed.', '2026-09-29 06:00:00', '2026-10-07 09:04:22', 1, '2026-10-07 09:04:22'),
(174, 111, 16, 12, '2026-10-01 10:15:00', 60, 'Mental Health', 'Experiencing high exam anxiety and sleep difficulties before coding midterms.', 'Completed', 'Completed relaxation breathing exercises and test-taking cognitive reframing.', '2026-10-01 02:15:00', '2026-10-09 07:11:35', 1, '2026-10-09 07:11:35'),
(175, 112, 93, 12, '2026-10-01 14:00:00', 60, 'Financial Concern', 'Seeking guidance regarding student assistantship opportunities and delayed tuition assistance.', 'Completed', 'Scheduled consultation with scholarship unit.', '2026-10-01 06:00:00', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50'),
(176, 114, 52, 14, '2026-10-02 09:00:00', 60, 'Academic Difficulty', 'Need advice on balancing community healthcare duty hours and theoretical subjects.', 'Completed', 'Created weekly time-blocking study plan.', '2026-10-02 01:00:00', '2026-10-09 07:11:35', 1, '2026-10-09 07:11:35'),
(177, 115, 15, 16, '2026-10-02 11:30:00', 60, 'Career Guidance', 'Uncertain about nursing career path vs medical technology.', 'Completed', 'Conducted career interest inventory and values assessment.', '2026-10-02 03:30:00', '2026-10-09 07:11:35', 1, '2026-10-09 07:11:35'),
(178, 116, 33, 12, '2026-10-02 13:30:00', 60, 'Career Guidance', 'Looking for advice on choosing between Database Administration and Systems Analysis capstone tracks.', 'Completed', 'Consultation scheduled to review industry internship alignment.', '2026-10-02 05:30:00', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50'),
(179, 117, 95, 12, '2026-10-02 16:00:00', 60, 'Academic Difficulty', 'Failing integral calculus quizzes and feeling overwhelmed.', 'Completed', 'Referred to peer tutoring program and math faculty consultation.', '2026-10-02 08:00:00', '2026-10-09 08:00:32', 1, '2026-10-09 08:00:32'),
(180, 118, 69, 11, '2026-10-03 09:30:00', 60, 'Mental Health', 'Symptoms of burnout and emotional fatigue from academic workload.', 'Completed', 'Practiced self-care planning and boundary setting with group project demands.', '2026-10-03 01:30:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(182, 121, 50, 14, '2026-10-03 15:30:00', 60, 'Personal/Family', 'Interpersonal conflict with dormitory roommates affecting study focus.', 'Completed', 'Facilitated conflict resolution communication tips.', '2026-10-03 07:30:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(183, 122, 92, 12, '2026-10-04 08:45:00', 60, 'Academic Difficulty', 'Difficulty understanding mechanics of deformable bodies concepts.', 'Completed', 'Assisted in organizing study group sessions.', '2026-10-04 00:45:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(184, 123, 72, 11, '2026-10-04 10:30:00', 60, 'Career Guidance', 'Inquiring about graduate school prerequisites for clinical psychology license.', 'Completed', 'Provided guidance roadmap for CHED/PRC psychologist licensure requirements.', '2026-10-04 02:30:00', '2026-10-11 02:39:47', 1, '2026-10-11 02:39:47'),
(185, 124, 30, 12, '2026-10-04 13:00:00', 60, 'Career Guidance', 'Resume review and interview preparation for upcoming IT internship placements.', 'Completed', 'Mock interview and portfolio review scheduled.', '2026-10-04 05:00:00', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50'),
(186, 125, 28, 10, '2026-10-04 14:45:00', 60, 'Mental Health', 'Frequent panic attacks during hospital ward simulations.', 'Completed', 'Grounding techniques and progressive muscle relaxation taught.', '2026-10-04 06:45:00', '2026-10-11 07:57:29', 1, '2026-10-11 07:57:29'),
(187, 126, 53, 14, '2026-10-05 09:15:00', 60, 'Academic Difficulty', 'Concerns regarding completion of required delivery case counts before graduation.', 'Completed', 'Liaised with clinical coordinator to track student case completions.', '2026-10-05 01:15:00', '2026-10-12 17:34:08', 1, '2026-10-12 17:34:08'),
(188, 127, 94, 12, '2026-10-05 11:00:00', 60, 'Career Guidance', 'Career counseling on site engineering vs structural design firm opportunities.', 'Completed', 'Explored industry career pathways and board review timetables.', '2026-10-05 03:00:00', '2026-10-12 17:34:08', 1, '2026-10-12 17:34:08'),
(189, 128, 70, 11, '2026-10-05 13:30:00', 60, 'Personal/Family', 'Coping with grief and loss of a close grandparent during final semester thesis defense.', 'Completed', 'Provided bereavement support and compassionate academic coordination.', '2026-10-05 05:30:00', '2026-10-12 17:34:08', 1, '2026-10-12 17:34:08'),
(190, 130, 17, 16, '2026-10-06 09:00:00', 60, 'Financial Concern', 'Financial hardship with clinical uniform and medical equipment costs.', 'Completed', 'Referred to student welfare fund and textbook assistance program.', '2026-10-06 01:00:00', '2026-10-14 11:45:21', 1, '2026-10-14 11:45:21'),
(191, 131, 99, 12, '2026-10-06 10:30:00', 60, 'Mental Health', 'Social anxiety participating in group reports and engineering drawing presentations.', 'Completed', 'Public speaking confidence exercises and desensitization coaching.', '2026-10-06 02:30:00', '2026-10-14 11:45:21', 1, '2026-10-14 11:45:21'),
(192, 132, 54, 14, '2026-10-06 14:00:00', 60, 'Career Guidance', 'Preparation for rural health unit deployment vs private hospital maternity care.', 'Completed', 'Discussed DOH deployment programs and community practice opportunities.', '2026-10-06 06:00:00', '2026-10-14 11:45:21', 1, '2026-10-14 11:45:21'),
(193, 134, 36, 13, '2026-10-07 08:30:00', 60, 'Academic Difficulty', 'Struggling with data structures laboratory assignments and submission deadlines.', 'Completed', 'Created debugging milestones and pomodoro study schedule.', '2026-10-07 00:30:00', '2026-10-14 11:45:21', 1, '2026-10-14 11:45:21'),
(194, 135, 29, 10, '2026-10-07 10:00:00', 60, 'Personal/Family', 'Caregiver strain at home while balancing intensive medical-surgical nursing duties.', 'Completed', 'Explored family care support networks and psychological decompression routines.', '2026-10-07 02:00:00', '2026-10-14 11:45:21', 1, '2026-10-14 11:45:21'),
(195, 137, 76, 11, '2026-10-07 14:00:00', 60, 'Mental Health', 'Persistent low mood and loss of motivation for school activities.', 'Completed', 'Behavioral activation schedule initiated; regular follow-up planned.', '2026-10-07 06:00:00', '2026-10-14 11:45:21', 1, '2026-10-14 11:45:21'),
(196, 112, 93, 12, '2026-10-09 16:13:59', 30, 'Financial Concern', '', 'Completed', '', '2026-10-09 08:13:59', '2026-10-11 12:13:50', 1, '2026-10-11 12:13:50'),
(197, 139, 16, 12, '2026-10-15 09:00:00', 60, 'Academic Stress & Workload', 'Initial appointment scheduled based on student request.', 'Completed', 'Appointment confirmed at Guidance Office Room 201.', '2026-10-11 02:15:00', '2026-10-21 10:17:29', 0, NULL),
(198, 140, 17, 16, '2026-10-15 13:30:00', 60, 'Career Guidance & Direction', 'Initial appointment scheduled based on student request.', 'Ongoing', 'Face-to-face consultation confirmed at Guidance Suite A.', '2026-10-11 03:30:00', '2026-10-11 03:30:00', 0, NULL),
(199, 142, 19, 10, '2026-10-16 14:00:00', 60, 'Time Management & Study Habits', 'Initial appointment scheduled based on student request.', 'Ongoing', 'Online Zoom link will be provided prior to meeting.', '2026-10-11 07:20:00', '2026-10-11 07:20:00', 0, NULL),
(201, 146, 23, 16, '2026-10-21 13:00:00', 60, 'Career Guidance & Direction', 'Initial appointment scheduled based on student request.', 'Ongoing', 'Confirmed schedule at Counseling Room 102.', '2026-10-11 09:30:00', '2026-10-11 09:30:00', 0, NULL),
(202, 145, 22, 12, '2026-10-14 20:23:54', 60, 'Peer & Social Concerns', '', 'Completed', '', '2026-10-14 12:23:54', '2026-10-21 11:23:29', 0, NULL),
(203, 145, 22, 12, '2026-10-14 20:24:02', 60, 'Peer & Social Concerns', '', 'Completed', '', '2026-10-14 12:24:02', '2026-10-21 10:17:40', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `session_notes_history`
--

CREATE TABLE `session_notes_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `counselor_id` int(10) UNSIGNED NOT NULL,
  `note_type` enum('Session Note','Counselor''s Remark') NOT NULL DEFAULT 'Session Note',
  `note_content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `student_number` varchar(30) DEFAULT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `middle_name` varchar(80) DEFAULT NULL,
  `suffix` varchar(20) DEFAULT NULL,
  `course` varchar(120) DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `section` varchar(30) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_profile_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_profile_submitted` tinyint(1) NOT NULL DEFAULT 0,
  `profile_rejection_reason` varchar(255) DEFAULT NULL,
  `profile_rejection_remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `student_number`, `first_name`, `last_name`, `middle_name`, `suffix`, `course`, `year_level`, `section`, `profile_photo`, `created_at`, `updated_at`, `is_profile_verified`, `is_profile_submitted`, `profile_rejection_reason`, `profile_rejection_remarks`) VALUES
(15, 30, '2026-00125', 'Angela Marie', 'Santos', 'Dela Cruz', NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-07-08 02:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(16, 31, '2024-0002', 'Patricia Anne', 'Reyes', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-05-28 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(17, 32, '2024-0003', 'Joshua Miguel', 'Garcia', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-06-05 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(18, 33, '2024-0004', 'Nicole Andrea', 'Mendoza', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-06-18 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(19, 34, '2024-0005', 'Mark Anthony', 'Flores', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-07-02 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(20, 35, '2024-0006', 'Samantha Joy', 'Ramos', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-07-15 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(21, 36, '2024-0007', 'Christian Paul', 'Navarro', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-07-28 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(22, 37, '2024-0008', 'Alyssa Marie', 'Castillo', 'Luis', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-08-05 00:30:00', '2026-10-14 13:38:19', 1, 1, NULL, NULL),
(23, 38, '2024-0009', 'John Patrick', 'Aquino', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-08-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(24, 39, '2024-0010', 'Camille Rose', 'Bautista', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-09-01 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(25, 40, '2024-0011', 'Daniel Joseph', 'Cruz', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-09-10 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(26, 41, '2024-0012', 'Hannah Grace', 'Villanueva', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-05-20 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(27, 42, '2024-0013', 'Jericho Luis', 'Mercado', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52', 1, 1, NULL, NULL),
(28, 43, '2024-0014', 'Bianca Sofia', 'Torres', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52', 1, 1, NULL, NULL),
(29, 44, '2024-0015', 'Nathaniel James', 'Rivera', NULL, NULL, 'BS Nursing', '3rd Year', NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52', 1, 1, NULL, NULL),
(30, 45, '2024-0016', 'Kevin John', 'Dela Cruz', NULL, NULL, 'BS Information Systems', '4th Year', NULL, NULL, '2026-07-02 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(31, 46, '2024-0017', 'Mary Claire', 'Domingo', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:33:56', 1, 1, NULL, NULL),
(32, 47, '2024-0018', 'Adrian Paul', 'Fernandez', NULL, NULL, 'BS Information Systems', '2nd Year', NULL, NULL, '2026-07-28 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(33, 48, '2024-0019', 'Jessa Mae', 'Manalo', NULL, NULL, 'BS Information Systems', '3rd Year', NULL, NULL, '2026-08-05 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(34, 49, '2024-0020', 'Carl Vincent', 'Herrera', NULL, NULL, 'BS Information Systems', '4th Year', NULL, NULL, '2026-08-18 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(35, 50, '2024-0021', 'Trisha Nicole', 'Salazar', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:33:56', 1, 1, NULL, NULL),
(36, 51, '2024-0022', 'Ryan Matthew', 'Lopez', NULL, NULL, 'BS Information Systems', '2nd Year', NULL, NULL, '2026-09-10 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(37, 52, '2024-0023', 'Kristine Joy', 'Morales', NULL, NULL, 'BS Information Systems', '3rd Year', NULL, NULL, '2026-05-20 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(38, 53, '2024-0024', 'Vince Gabriel', 'Santiago', NULL, NULL, 'BS Information Systems', '4th Year', NULL, NULL, '2026-05-28 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(39, 54, '2024-0025', 'Erika Mae', 'Gonzales', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:33:56', 1, 1, NULL, NULL),
(40, 55, '2024-0026', 'Jerome Kyle', 'Valdez', NULL, NULL, 'BS Information Systems', '2nd Year', NULL, NULL, '2026-06-18 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(41, 56, '2024-0027', 'Angelica Faith', 'Perez', NULL, NULL, 'BS Information Systems', '3rd Year', NULL, NULL, '2026-07-02 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(42, 57, '2024-0028', 'Ralph Christian', 'Soriano', NULL, NULL, 'BS Information Systems', '4th Year', NULL, NULL, '2026-07-15 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(43, 58, '2024-0029', 'Bea Louise', 'Padilla', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:33:56', 1, 1, NULL, NULL),
(44, 59, '2024-0030', 'Francis Miguel', 'Cabrera', NULL, NULL, 'BS Information Systems', '2nd Year', NULL, NULL, '2026-08-05 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(45, 60, '2024-0031', 'Carlo Angelo', 'Lim', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:33:56', 1, 1, NULL, NULL),
(46, 61, '2024-0032', 'Jasmine Marie', 'Robles', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:33:56', 1, 1, NULL, NULL),
(47, 62, '2024-0033', 'Miguel Antonio', 'Castro', NULL, NULL, 'BS Nursing', '2nd Year', NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:33:56', 1, 1, NULL, NULL),
(48, 63, '2024-0034', 'Denise Anne', 'Guevarra', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-05-20 00:30:00', '2026-10-04 00:02:20', 1, 1, NULL, NULL),
(49, 64, '2024-0035', 'Patrick James', 'Mendoza', NULL, NULL, 'BS Nursing', '1st Year', NULL, NULL, '2026-05-28 00:30:00', '2026-10-04 00:02:20', 1, 1, NULL, NULL),
(50, 65, '2024-0036', 'Lara Nicole', 'Espino', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-06-05 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(51, 66, '2024-0037', 'Kenneth Paul', 'Alonzo', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-06-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(52, 67, '2024-0038', 'Sophia Grace', 'David', NULL, NULL, 'BS Midwifery', '2nd Year', NULL, NULL, '2026-07-02 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(53, 68, '2024-0039', 'Vincent Marco', 'Aguilar', NULL, NULL, 'BS Midwifery', '3rd Year', NULL, NULL, '2026-07-15 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(54, 69, '2024-0040', 'Christine Mae', 'Ocampo', NULL, NULL, 'BS Midwifery', '4th Year', NULL, NULL, '2026-07-28 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(55, 70, '2024-0041', 'Gabriel John', 'Velasco', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-08-05 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(56, 71, '2024-0042', 'Andrea Louise', 'Miranda', NULL, NULL, 'BS Midwifery', '2nd Year', NULL, NULL, '2026-08-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(57, 72, '2024-0043', 'Rafael Luis', 'Pascual', NULL, NULL, 'BS Midwifery', '3rd Year', NULL, NULL, '2026-09-01 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(58, 73, '2024-0044', 'Kimberly Anne', 'Javier', NULL, NULL, 'BS Midwifery', '4th Year', NULL, NULL, '2026-09-10 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(59, 74, '2024-0045', 'Marco Joseph', 'Evangelista', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-05-20 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(60, 75, '2024-0046', 'Princess Mae', 'Alcantara', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-05-28 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(61, 76, '2024-0047', 'John Carlo', 'Samson', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-06-05 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(62, 77, '2024-0048', 'Rachelle Anne', 'Macaraeg', NULL, NULL, 'BS Midwifery', '4th Year', NULL, NULL, '2026-06-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(63, 78, '2024-0049', 'Aaron Matthew', 'De Leon', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-07-02 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(64, 79, '2024-0050', 'Clarisse Joy', 'Marquez', NULL, NULL, 'BS Midwifery', '2nd Year', NULL, NULL, '2026-07-15 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(65, 80, '2024-0051', 'Elijah Paul', 'Fajardo', NULL, NULL, 'BS Midwifery', '3rd Year', NULL, NULL, '2026-07-28 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(66, 81, '2024-0052', 'Mikaela Rose', 'Serrano', NULL, NULL, 'BS Midwifery', '4th Year', NULL, NULL, '2026-08-05 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(67, 82, '2024-0053', 'Lawrence Gabriel', 'Tan', NULL, NULL, 'BS Midwifery', '1st Year', NULL, NULL, '2026-08-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(68, 83, '2024-0054', 'Janine Marie', 'Cortez', NULL, NULL, 'BS Midwifery', '2nd Year', NULL, NULL, '2026-09-01 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(69, 84, '2024-0055', 'Dominic Kyle', 'Rosales', NULL, NULL, 'BS Psychology', '3rd Year', NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53', 1, 1, NULL, NULL),
(70, 85, '2024-0056', 'Faith Andrea', 'Villamor', NULL, NULL, 'BS Psychology', '4th Year', NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53', 1, 1, NULL, NULL),
(71, 86, '2024-0057', 'Sean Patrick', 'Estrella', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53', 1, 1, NULL, NULL),
(72, 87, '2024-0058', 'Chloe Mae', 'Bernardo', NULL, NULL, 'BS Psychology', '2nd Year', NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53', 1, 1, NULL, NULL),
(73, 88, '2024-0059', 'Melissa Joy', 'Francisco', NULL, NULL, 'BS Psychology', '3rd Year', NULL, NULL, '2026-06-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(74, 89, '2024-0060', 'Joanna Marie', 'Abad', NULL, NULL, 'BS Psychology', '4th Year', NULL, NULL, '2026-07-02 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(75, 90, '2024-0061', 'Katrina Anne', 'Natividad', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-07-15 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(76, 91, '2024-0062', 'Roselyn Mae', 'Pineda', NULL, NULL, 'BS Psychology', '2nd Year', NULL, NULL, '2026-07-28 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(77, 92, '2024-0063', 'Maria Angelica', 'Tolentino', NULL, NULL, 'BS Psychology', '3rd Year', NULL, NULL, '2026-08-05 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(78, 93, '2024-0064', 'Shaina Grace', 'Del Rosario', NULL, NULL, 'BS Psychology', '4th Year', NULL, NULL, '2026-08-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(79, 94, '2024-0065', 'Lovely Anne', 'Magbanua', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-09-01 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(80, 95, '2024-0066', 'Christine Joy', 'Mallari', NULL, NULL, 'BS Psychology', '2nd Year', NULL, NULL, '2026-09-10 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(81, 96, '2024-0067', 'April Mae', 'Casimiro', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-05-20 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(82, 97, '2024-0068', 'Jean Patricia', 'Arellano', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-05-28 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(83, 98, '2024-0069', 'Mary Rose', 'Lacsamana', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-06-05 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(84, 99, '2024-0070', 'Kyla Nicole', 'Bonifacio', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-06-18 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(85, 100, '2024-0071', 'John Michael', 'Sy', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-07-02 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(86, 101, '2024-0072', 'Renzo Gabriel', 'Chua', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-07-15 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(87, 102, '2024-0073', 'Danielle Mae', 'Valencia', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-07-28 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(88, 103, '2024-0074', 'Luis Antonio', 'Go', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-08-05 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(89, 104, '2024-0075', 'Cedric James', 'Ong', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-08-18 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(90, 105, '2024-0076', 'Alexa Nicole', 'Medina', NULL, NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-09-01 00:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(91, 106, '2024-0077', 'Tristan Paul', 'Yap', NULL, NULL, 'BS Psychology', '1st Year', NULL, NULL, '2026-09-10 00:30:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(92, 107, '2024-0078', 'Francesca Mae', 'Sevilla', NULL, NULL, 'BS Civil Engineering', '2nd Year', NULL, NULL, '2026-10-02 07:29:16', '2026-10-04 00:12:44', 0, 0, NULL, NULL),
(93, 108, '2024-0079', 'Kyle Nathaniel', 'Co', NULL, NULL, 'BS Civil Engineering', '3rd Year', NULL, NULL, '2026-10-02 07:29:16', '2026-10-04 00:12:44', 0, 0, NULL, NULL),
(94, 109, '2024-0080', 'Megan Louise', 'Arceo', NULL, NULL, 'BS Civil Engineering', '4th Year', NULL, '/digital_guidance/uploads/photos/student_94_1791184031.jpg', '2026-10-02 07:29:16', '2026-10-09 08:02:38', -1, 0, 'Incomplete personal information', 'Pls fill up and resubmit ur student profile'),
(95, 110, '2024-0081', 'Ivan Miguel', 'Recto', NULL, NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-10-02 07:29:16', '2026-10-04 00:12:44', 0, 0, NULL, NULL),
(96, 111, '2024-0082', 'Charlene Joy', 'Montano', NULL, NULL, 'BS Civil Engineering', '2nd Year', NULL, NULL, '2026-10-02 07:29:16', '2026-10-04 00:12:44', 0, 0, NULL, NULL),
(97, 112, '2024-0083', 'Jacob Andre', 'Lorenzo', NULL, NULL, 'BS Civil Engineering', '3rd Year', NULL, NULL, '2026-10-02 07:29:16', '2026-10-04 00:12:44', 0, 0, NULL, NULL),
(98, 113, '2024-0084', 'Denise Camille', 'Solis', NULL, NULL, 'BS Civil Engineering', '4th Year', NULL, NULL, '2026-10-02 07:29:16', '2026-10-04 00:12:44', 0, 0, NULL, NULL),
(99, 114, '2024-0085', 'Ethan Rafael', 'Villarin', NULL, NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-10-02 07:29:16', '2026-10-04 00:12:44', 0, 0, NULL, NULL),
(100, 115, '2026-00104', 'Mark Kevin', 'Bautista', 'Cruz', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-05-22 01:30:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(101, 116, '2026-00118', 'Patricia May', 'Del Rosario', 'Santos', NULL, 'BS Civil Engineering', '2nd Year', NULL, NULL, '2026-06-15 01:00:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(102, 117, '2026-00142', 'John Carlos', 'Mendoza', 'Alcantara', NULL, 'BS Information Systems', '2nd Year', NULL, NULL, '2026-08-12 06:20:00', '2026-10-04 03:30:32', 1, 1, NULL, NULL),
(103, 118, '2026-00159', 'Janine Chloe', 'Ramirez', 'Flores', NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-08-29 03:45:00', '2026-10-04 00:12:44', 1, 1, NULL, NULL),
(104, 119, '2026-00173', 'Christian Paul', 'Alcantara', 'Navarro', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-09-14 01:30:00', '2026-10-04 03:30:32', -1, 1, 'Incomplete/Invalid Submission', 'Please re-upload a clear copy of your Certificate of Registration (COR) or Student ID and provide a valid e-signature in the personal information section.'),
(105, 120, '2026-00188', 'Bea Nicole', 'Villanueva', 'Ocampo', NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-09-26 06:00:00', '2026-10-14 15:54:00', 1, 1, NULL, NULL),
(106, 121, '2026-00201', 'Ethan Dave', 'Salazar', 'Gomez', NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-10-02 08:30:00', '2026-10-03 22:56:41', 0, 0, NULL, NULL),
(107, 122, '2026-00190', 'Joshua Rafael', 'Dizon', 'Aquino', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-09-27 00:30:00', '2026-10-11 12:08:37', -1, 0, 'Missing or invalid student number', ''),
(108, 123, '2026-00191', 'Samantha Faye', 'Castro', 'Valdez', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-09-28 01:15:00', '2026-10-11 12:26:36', -1, 0, 'Missing or invalid student number', ''),
(109, 124, '2026-00192', 'Gabriel James', 'Ocampo', 'Reyes', NULL, 'BS Civil Engineering', '2nd Year', NULL, NULL, '2026-09-28 06:00:00', '2026-10-04 00:12:44', 0, 1, NULL, NULL),
(110, 125, '2026-00193', 'Hannah Marie', 'Navarro', 'Gomez', NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-09-29 00:40:00', '2026-10-04 00:12:44', 0, 1, NULL, NULL),
(111, 126, '2026-00194', 'Miguel Antonio', 'Ramos', 'Santos', NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-09-29 07:30:00', '2026-10-03 23:21:09', 0, 1, NULL, NULL),
(112, 127, '2026-00195', 'Princess Joy', 'Legaspi', 'Morales', NULL, 'BS Civil Engineering', '2nd Year', NULL, NULL, '2026-09-30 01:10:00', '2026-10-04 00:12:44', 0, 1, NULL, NULL),
(113, 128, '2026-00196', 'Daniel Luis', 'Mercado', 'Tan', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-09-30 06:15:00', '2026-10-04 03:30:32', 0, 1, NULL, NULL),
(114, 129, '2026-00197', 'Angelica Louise', 'Cruz', 'Bautista', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-10-01 00:20:00', '2026-10-11 12:26:13', 1, 1, NULL, NULL),
(115, 130, '2026-00198', 'Christian Dave', 'Pascual', 'Soriano', NULL, 'BS Civil Engineering', '1st Year', NULL, NULL, '2026-10-01 05:45:00', '2026-10-04 00:12:44', 0, 1, NULL, NULL),
(116, 131, '2026-00199', 'Mary Joyline', 'Espiritu', 'Lim', NULL, 'BS Civil Engineering', '2nd Year', NULL, NULL, '2026-10-02 01:30:00', '2026-10-04 00:12:44', 0, 1, NULL, NULL),
(117, 132, '2026-00200', 'Justin Cedric', 'Aguilar', 'Perez', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-10-02 06:00:00', '2026-10-11 12:08:08', 1, 1, NULL, NULL),
(131, 159, '2023-2-005063', 'Jazrell', 'Gerero', 'Luis', NULL, 'BS Information Systems', '1st Year', NULL, NULL, '2026-10-14 14:52:04', '2026-10-14 14:55:11', 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_educational_history`
--

CREATE TABLE `student_educational_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `educational_background` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`educational_background`)),
  `extra_curricular` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_educational_history`
--

INSERT INTO `student_educational_history` (`id`, `student_id`, `educational_background`, `extra_curricular`, `created_at`, `updated_at`) VALUES
(45, 100, '[{\"level\":\"Elementary\",\"school\":\"Imus Pilot Elementary School\",\"year\":\"2019\"},{\"level\":\"Secondary\",\"school\":\"General Emilio Aguinaldo National High School\",\"year\":\"2023\"},{\"level\":\"Senior High\",\"school\":\"Imus National High School\",\"year\":\"2025\"}]', 'KLD IT Society, Badminton Club', '2026-05-22 01:30:00', '2026-10-03 22:56:41'),
(46, 101, '[{\"level\":\"Elementary\",\"school\":\"Molino Elementary School\",\"year\":\"2018\"},{\"level\":\"Secondary\",\"school\":\"Bacoor National High School\",\"year\":\"2022\"},{\"level\":\"Senior High\",\"school\":\"University of Perpetual Help Molino\",\"year\":\"2024\"}]', 'Psychology Guild, KLD Choir', '2026-06-15 01:00:00', '2026-10-03 22:56:41'),
(47, 15, '[{\"level\":\"Elementary\",\"school\":\"Salawag Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Dasmari\\u00f1as Integrated High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Dasmari\\u00f1as Integrated High School\",\"year\":\"2026\"}]', 'Volleyball, Red Cross Youth', '2026-07-08 02:30:00', '2026-10-03 22:56:41'),
(48, 102, '[{\"level\":\"Elementary\",\"school\":\"Trece Martires Elementary School\",\"year\":\"2019\"},{\"level\":\"Secondary\",\"school\":\"Trece Martires National High School\",\"year\":\"2023\"},{\"level\":\"Senior High\",\"school\":\"Cavite State University SHS\",\"year\":\"2025\"}]', 'Junior Philippine Institute of Accountants (JPIA), Chess Club', '2026-08-12 06:20:00', '2026-10-03 22:56:41'),
(49, 103, '[{\"level\":\"Elementary\",\"school\":\"Silang Central School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"General Vito Belarmino National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Silang National High School\",\"year\":\"2026\"}]', 'Art & Digital Media Club', '2026-08-29 03:45:00', '2026-10-03 22:56:41'),
(50, 104, '[{\"level\":\"Elementary\",\"school\":\"Manggahan Elementary School\",\"year\":\"2019\"},{\"level\":\"Secondary\",\"school\":\"Governor Ferrer Memorial National High School\",\"year\":\"2023\"},{\"level\":\"Senior High\",\"school\":\"Gen. Trias Senior High\",\"year\":\"2025\"}]', 'Esports Club, Basketball Club', '2026-09-14 01:30:00', '2026-10-03 22:56:41'),
(51, 105, '[{\"level\":\"Elementary\",\"school\":\"Kawit Central School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Emiliano Tria Tirona Memorial National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Kawit Senior High School\",\"year\":\"2026\"}]', 'Red Cross Youth, Nursing & Midwifery Society', '2026-09-26 06:00:00', '2026-10-03 22:56:41'),
(52, 106, '[{\"level\":\"Elementary\",\"school\":\"Dasmari\\u00f1as Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Dasmari\\u00f1as National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"KLD SHS Department\",\"year\":\"2026\"}]', 'Basketball, Gaming Club', '2026-10-02 08:30:00', '2026-10-03 22:56:41'),
(53, 107, '[{\"level\":\"Elementary\",\"school\":\"Dasmari\\u00f1as Bagong Bayan Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Dasmari\\u00f1as East Integrated High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Dasmari\\u00f1as East Integrated High School\",\"year\":\"2026\"}]', 'Robotics Club, Esports Guild', '2026-09-27 00:30:00', '2026-10-03 23:21:09'),
(54, 108, '[{\"level\":\"Elementary\",\"school\":\"Anabu II Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Imus National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Imus National High School\",\"year\":\"2026\"}]', 'Junior Accountants Guild, Debate Society', '2026-09-28 01:15:00', '2026-10-03 23:21:09'),
(55, 109, '[{\"level\":\"Elementary\",\"school\":\"Bacoor Elementary School\",\"year\":\"2019\"},{\"level\":\"Secondary\",\"school\":\"Bacoor National High School\",\"year\":\"2023\"},{\"level\":\"Senior High\",\"school\":\"St. Dominic College SHS\",\"year\":\"2025\"}]', 'CS Code Guild, Math Society', '2026-09-28 06:00:00', '2026-10-03 23:21:09'),
(56, 110, '[{\"level\":\"Elementary\",\"school\":\"General Trias Central School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Gov. Ferrer Memorial National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Gov. Ferrer Memorial SHS\",\"year\":\"2026\"}]', 'Psychology Society, Peer Counselor Trainee', '2026-09-29 00:40:00', '2026-10-03 23:21:09'),
(57, 111, '[{\"level\":\"Elementary\",\"school\":\"San Jose Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Dasmari\\u00f1as National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Dasmari\\u00f1as Integrated High School\",\"year\":\"2026\"}]', 'Civil Engineering Student Guild, Basketball Varsity', '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(58, 112, '[{\"level\":\"Elementary\",\"school\":\"Lalaan Elementary School\",\"year\":\"2019\"},{\"level\":\"Secondary\",\"school\":\"Silang National High School\",\"year\":\"2023\"},{\"level\":\"Senior High\",\"school\":\"Silang National High School\",\"year\":\"2025\"}]', 'Future Educators Guild, Girl Scouts of the Philippines', '2026-09-30 01:10:00', '2026-10-03 23:21:09'),
(59, 113, '[{\"level\":\"Elementary\",\"school\":\"Trece Martires Central School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Trece Martires National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Trece Martires National High School\",\"year\":\"2026\"}]', 'Junior Marketers Guild, Table Tennis Club', '2026-09-30 06:15:00', '2026-10-03 23:21:09'),
(60, 114, '[{\"level\":\"Elementary\",\"school\":\"Paliparan Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Paliparan National High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Paliparan National High School\",\"year\":\"2026\"}]', 'IT Society, Red Cross Youth', '2026-10-01 00:20:00', '2026-10-03 23:21:09'),
(61, 115, '[{\"level\":\"Elementary\",\"school\":\"Kawit Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Emiliano Tria Tirona Memorial High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Emiliano Tria Tirona Memorial SHS\",\"year\":\"2026\"}]', 'Criminology Student Association, Martial Arts / Karatedo', '2026-10-01 05:45:00', '2026-10-03 23:21:09'),
(62, 116, '[{\"level\":\"Elementary\",\"school\":\"Tanzang Luma Elementary School\",\"year\":\"2019\"},{\"level\":\"Secondary\",\"school\":\"Imus National High School\",\"year\":\"2023\"},{\"level\":\"Senior High\",\"school\":\"Imus National High School\",\"year\":\"2025\"}]', 'HM Culinary Guild, Hotel & Tourism Society', '2026-10-02 01:30:00', '2026-10-03 23:21:09'),
(63, 117, '[{\"level\":\"Elementary\",\"school\":\"Dasmari\\u00f1as Central Elementary School\",\"year\":\"2020\"},{\"level\":\"Secondary\",\"school\":\"Dasmari\\u00f1as Integrated High School\",\"year\":\"2024\"},{\"level\":\"Senior High\",\"school\":\"Dasmari\\u00f1as Integrated High School\",\"year\":\"2026\"}]', 'KLD Cyber Security Club, Badminton Team', '2026-10-02 06:00:00', '2026-10-03 23:21:09'),
(65, 16, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(66, 17, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(67, 18, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(68, 19, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(69, 20, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(70, 21, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(71, 22, '[{\"level\":\"Elementary\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\",\"achievements\":\"\"},{\"level\":\"Senior HS\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Other\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"}]', 'Student Guild Member', '2026-08-05 00:30:00', '2026-10-14 13:38:19'),
(72, 23, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(73, 24, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(74, 25, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(75, 26, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(76, 27, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(77, 28, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(78, 29, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(79, 30, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(80, 31, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(81, 32, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(82, 33, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(83, 34, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(84, 35, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(85, 36, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(86, 37, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(87, 38, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(88, 39, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(89, 40, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(90, 41, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(91, 42, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(92, 43, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(93, 44, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(94, 45, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(95, 46, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(96, 47, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(97, 48, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(98, 49, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(99, 50, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(100, 51, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(101, 52, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(102, 53, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(103, 54, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(104, 55, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(105, 56, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(106, 57, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(107, 58, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(108, 59, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(109, 60, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(110, 61, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(111, 62, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(112, 63, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(113, 64, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(114, 65, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(115, 66, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(116, 67, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(117, 68, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(118, 69, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(119, 70, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(120, 71, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(121, 72, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(122, 73, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(123, 74, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(124, 75, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(125, 76, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(126, 77, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(127, 78, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(128, 79, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(129, 80, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(130, 81, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(131, 82, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(132, 83, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(133, 84, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(134, 85, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(135, 86, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(136, 87, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(137, 88, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(138, 89, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(139, 90, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(140, 91, '[{\"level\":\"Secondary\",\"school\":\"Cavite National High School\",\"year\":\"2024\"}]', 'Student Guild Member', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(141, 94, '[{\"level\":\"Elementary\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Secondary\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Senior HS\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Other\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"}]', NULL, '2026-10-05 07:07:12', '2026-10-05 07:07:12'),
(144, 131, '[{\"level\":\"Elementary\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Secondary\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Senior HS\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"},{\"level\":\"Other\",\"school\":\"\",\"year\":\"\",\"achievements\":\"\"}]', NULL, '2026-10-14 14:54:03', '2026-10-14 14:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `student_emergency_contacts`
--

CREATE TABLE `student_emergency_contacts` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `ec_name` varchar(160) DEFAULT NULL,
  `ec_relationship` varchar(60) DEFAULT NULL,
  `ec_contact_number` varchar(30) DEFAULT NULL,
  `guardian_name` varchar(160) DEFAULT NULL,
  `guardian_tel` varchar(30) DEFAULT NULL,
  `guardian_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_emergency_contacts`
--

INSERT INTO `student_emergency_contacts` (`id`, `student_id`, `ec_name`, `ec_relationship`, `ec_contact_number`, `guardian_name`, `guardian_tel`, `guardian_address`, `created_at`, `updated_at`) VALUES
(43, 100, 'Elena Bautista', 'Mother', '0918-442-9901', 'Danilo Bautista', '0918-442-9902', 'Blk 12 Lot 4, Bucandala III, Imus City, Cavite', '2026-05-22 01:30:00', '2026-10-03 22:56:41'),
(44, 101, 'Arthur Del Rosario', 'Father', '0927-310-1122', 'Arthur Del Rosario', '0927-310-1122', 'Molino III, Bacoor City, Cavite', '2026-06-15 01:00:00', '2026-10-03 22:56:41'),
(45, 15, 'Maria Santos', 'Mother', '0917-555-1101', 'Roberto Santos', '0917-555-1102', 'Salawag, Dasmariñas City, Cavite', '2026-07-08 02:30:00', '2026-10-03 22:56:41'),
(46, 102, 'Teresa Mendoza', 'Mother', '0919-883-7744', 'Teresa Mendoza', '0919-883-7744', 'Brgy. San Agustin, Trece Martires City, Cavite', '2026-08-12 06:20:00', '2026-10-03 22:56:41'),
(47, 103, 'Remedios Ramirez', 'Grandmother', '0995-123-0011', 'Ferdinand Ramirez', '0995-123-4455', 'Biga I, Silang, Cavite', '2026-08-29 03:45:00', '2026-10-03 22:56:41'),
(48, 104, 'Gary Alcantara', 'Father', '0908-765-8899', 'Gary Alcantara', '0908-765-8899', 'Brgy. Manggahan, General Trias City, Cavite', '2026-09-14 01:30:00', '2026-10-03 22:56:41'),
(49, 105, 'Rebecca Villanueva', 'Mother', '0945-890-5678', 'Manuel Villanueva', '0945-890-9900', 'Binakayan, Kawit, Cavite', '2026-09-26 06:00:00', '2026-10-03 22:56:41'),
(50, 106, 'Dennis Salazar', 'Father', '0966-234-1122', 'Dennis Salazar', '0966-234-1122', 'Brgy. Sampaloc 1, Dasmariñas City, Cavite', '2026-10-02 08:30:00', '2026-10-03 22:56:41'),
(51, 107, 'Rolando Dizon', 'Father', '0917-111-9988', 'Rolando Dizon', '0917-111-9988', 'Blk 5 Lot 12, Area C, Dasmariñas City, Cavite', '2026-09-27 00:30:00', '2026-10-03 23:21:09'),
(52, 108, 'Lourdes Castro', 'Mother', '0928-222-8877', 'Ferdinand Castro', '0928-222-6655', 'Phase 2, Anabu II-D, Imus City, Cavite', '2026-09-28 01:15:00', '2026-10-03 23:21:09'),
(53, 109, 'Theresa Ocampo', 'Mother', '0939-333-9900', 'Theresa Ocampo', '0939-333-9900', 'Habay II, Bacoor City, Cavite', '2026-09-28 06:00:00', '2026-10-03 23:21:09'),
(54, 110, 'Eduardo Navarro', 'Father', '0947-444-9911', 'Eduardo Navarro', '0947-444-9911', 'San Francisco, General Trias City, Cavite', '2026-09-29 00:40:00', '2026-10-03 23:21:09'),
(55, 111, 'Antonio Ramos', 'Father', '0956-555-1122', 'Antonio Ramos', '0956-555-1122', 'Brgy. San Jose, Dasmariñas City, Cavite', '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(56, 112, 'Gloria Legaspi', 'Mother', '0967-666-9900', 'Gloria Legaspi', '0967-666-9900', 'Brgy. Lalaan I, Silang, Cavite', '2026-09-30 01:10:00', '2026-10-03 23:21:09'),
(57, 113, 'Luis Mercado', 'Father', '0978-777-1100', 'Luis Mercado', '0978-777-1100', 'De Ocampo, Trece Martires City, Cavite', '2026-09-30 06:15:00', '2026-10-03 23:21:09'),
(58, 114, 'Carmela Cruz', 'Mother', '0989-888-4422', 'Carmela Cruz', '0989-888-4422', 'Paliparan III, Dasmariñas City, Cavite', '2026-10-01 00:20:00', '2026-10-03 23:21:09'),
(59, 115, 'Danilo Pascual', 'Father', '0999-999-7788', 'Danilo Pascual', '0999-999-7788', 'Gahak, Kawit, Cavite', '2026-10-01 05:45:00', '2026-10-03 23:21:09'),
(60, 116, 'Corazon Espiritu', 'Mother', '0917-888-9922', 'Corazon Espiritu', '0917-888-9922', 'Tanzang Luma IV, Imus City, Cavite', '2026-10-02 01:30:00', '2026-10-03 23:21:09'),
(61, 117, 'Cedric Aguilar Sr.', 'Father', '0929-111-8899', 'Cedric Aguilar Sr.', '0929-111-8899', 'San Agustin 2, Dasmariñas City, Cavite', '2026-10-02 06:00:00', '2026-10-03 23:21:09'),
(63, 16, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(64, 17, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(65, 18, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(66, 19, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(67, 20, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(68, 21, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(69, 22, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(70, 23, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(71, 24, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(72, 25, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(73, 26, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(74, 27, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(75, 28, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(76, 29, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(77, 30, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(78, 31, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(79, 32, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(80, 33, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(81, 34, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(82, 35, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(83, 36, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(84, 37, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(85, 38, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(86, 39, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(87, 40, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(88, 41, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(89, 42, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(90, 43, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(91, 44, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(92, 45, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(93, 46, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(94, 47, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(95, 48, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(96, 49, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(97, 50, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(98, 51, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(99, 52, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(100, 53, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(101, 54, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(102, 55, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(103, 56, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(104, 57, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(105, 58, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(106, 59, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(107, 60, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(108, 61, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(109, 62, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(110, 63, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(111, 64, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(112, 65, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(113, 66, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(114, 67, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(115, 68, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(116, 69, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(117, 70, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(118, 71, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(119, 72, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(120, 73, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(121, 74, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(122, 75, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(123, 76, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(124, 77, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(125, 78, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(126, 79, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(127, 80, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(128, 81, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(129, 82, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(130, 83, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(131, 84, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(132, 85, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(133, 86, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(134, 87, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(135, 88, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(136, 89, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(137, 90, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(138, 91, 'Parent Contact', 'Parent', '0917-111-2222', 'Parent Guardian', '0917-111-2222', 'Cavite', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(140, 131, 'Sabitero', 'Father', '09212658634', NULL, NULL, 'Blk 23 Lot 4 Beverly Homes', '2026-10-14 14:54:03', '2026-10-14 14:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `student_family_bg`
--

CREATE TABLE `student_family_bg` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `relationship` enum('father','mother','spouse','sibling') NOT NULL,
  `name` varchar(160) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `education` varchar(80) DEFAULT NULL,
  `mobile` varchar(30) DEFAULT NULL,
  `occupation` varchar(120) DEFAULT NULL,
  `nationality` varchar(60) DEFAULT NULL,
  `employer` varchar(60) DEFAULT NULL,
  `business` varchar(120) DEFAULT NULL,
  `is_ofw` tinyint(1) DEFAULT 0,
  `income` varchar(40) DEFAULT NULL,
  `sex` varchar(20) DEFAULT NULL,
  `civil_status` varchar(30) DEFAULT NULL,
  `school_or_company` varchar(160) DEFAULT NULL,
  `grade_or_year` varchar(60) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_family_bg`
--

INSERT INTO `student_family_bg` (`id`, `student_id`, `relationship`, `name`, `dob`, `education`, `mobile`, `occupation`, `nationality`, `employer`, `business`, `is_ofw`, `income`, `sex`, `civil_status`, `school_or_company`, `grade_or_year`, `created_at`, `updated_at`) VALUES
(56, 100, 'father', 'Danilo Bautista', '1975-04-10', 'High School Graduate', '0918-442-9902', 'Tricycle Driver', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-22 01:30:00', '2026-10-03 22:56:41'),
(57, 100, 'mother', 'Elena Bautista', '1978-08-22', 'College Undergraduate', '0918-442-9901', 'Homemaker', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-22 01:30:00', '2026-10-03 22:56:41'),
(58, 100, 'sibling', 'Renz Bautista', '2010-09-12', 'High School', '0918-442-1111', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, 'Grade 10', '2026-05-22 01:30:00', '2026-10-03 22:56:41'),
(59, 101, 'father', 'Arthur Del Rosario', '1976-05-14', 'College Graduate', '0927-310-1122', 'Sales Supervisor', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-15 01:00:00', '2026-10-03 22:56:41'),
(60, 101, 'mother', 'Corazon Del Rosario', '1977-10-02', 'College Graduate', '0927-310-3344', 'Accounting Clerk', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-15 01:00:00', '2026-10-03 22:56:41'),
(61, 15, 'father', 'Roberto Santos', '1979-02-10', 'College Graduate', '0917-555-1102', 'Electrician', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-08 02:30:00', '2026-10-03 22:56:41'),
(62, 15, 'mother', 'Maria Santos', '1982-05-18', 'College Graduate', '0917-555-1101', 'Teacher', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-08 02:30:00', '2026-10-03 22:56:41'),
(63, 15, 'sibling', 'Joshua Santos', '2012-07-04', 'Student, Grade 9', '0917-555-3322', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, 'Grade 9', '2026-07-08 02:30:00', '2026-10-03 22:56:41'),
(64, 102, 'father', 'Carlos Mendoza', '1974-03-12', 'College Graduate', '0919-883-0001', 'Civil Engineer (OFW)', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, '2026-08-12 06:20:00', '2026-10-03 22:56:41'),
(65, 102, 'mother', 'Teresa Mendoza', '1978-06-19', 'College Graduate', '0919-883-7744', 'Store Owner', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-12 06:20:00', '2026-10-03 22:56:41'),
(66, 102, 'sibling', 'Carmina Mendoza', '2004-11-09', 'College Graduate', '0919-883-2211', 'Junior Accountant', NULL, NULL, NULL, 0, NULL, 'Female', NULL, NULL, NULL, '2026-08-12 06:20:00', '2026-10-03 22:56:41'),
(67, 103, 'father', 'Ferdinand Ramirez', '1980-04-05', 'High School', '0995-123-4455', 'Farmer', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-29 03:45:00', '2026-10-03 22:56:41'),
(68, 103, 'mother', 'Jocelyn Ramirez (Deceased)', '1982-01-12', 'High School', 'N/A', 'N/A', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-29 03:45:00', '2026-10-03 22:56:41'),
(69, 103, 'sibling', 'Kevin Ramirez', '2014-06-18', 'Grade 7', 'N/A', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-08-29 03:45:00', '2026-10-03 22:56:41'),
(70, 104, 'father', 'Gary Alcantara', '1981-08-11', 'Vocational', '0908-765-8899', 'Auto Mechanic', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-14 01:30:00', '2026-10-03 22:56:41'),
(71, 104, 'mother', 'Cynthia Alcantara', '1983-03-24', 'High School', '0908-765-1122', 'Caregiver', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-14 01:30:00', '2026-10-03 22:56:41'),
(72, 104, 'sibling', 'Kyle Alcantara', '2011-12-05', 'High School', '0908-765-3344', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-09-14 01:30:00', '2026-10-03 22:56:41'),
(73, 105, 'father', 'Manuel Villanueva', '1977-09-02', 'College Graduate', '0945-890-9900', 'Seaman', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, '2026-09-26 06:00:00', '2026-10-03 22:56:41'),
(74, 105, 'mother', 'Rebecca Villanueva', '1979-11-20', 'College Graduate', '0945-890-5678', 'Nurse', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-26 06:00:00', '2026-10-03 22:56:41'),
(75, 105, 'sibling', 'Chloe Villanueva', '2010-04-14', 'Grade 11', '0945-890-2211', 'Student', NULL, NULL, NULL, 0, NULL, 'Female', NULL, NULL, NULL, '2026-09-26 06:00:00', '2026-10-03 22:56:41'),
(76, 106, 'father', 'Dennis Salazar', '1978-02-14', 'College Graduate', '0966-234-1122', 'Contractor', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-02 08:30:00', '2026-10-03 22:56:41'),
(77, 106, 'mother', 'Marivic Salazar', '1980-06-25', 'College Graduate', '0966-234-3344', 'Office Administrator', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-02 08:30:00', '2026-10-03 22:56:41'),
(78, 107, 'father', 'Rolando Dizon', '1976-03-21', 'College Graduate', '0917-111-9988', 'Technician', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-27 00:30:00', '2026-10-03 23:21:09'),
(79, 107, 'mother', 'Rowena Dizon', '1978-11-05', 'College Graduate', '0917-111-4455', 'Admin Assistant', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-27 00:30:00', '2026-10-03 23:21:09'),
(80, 107, 'sibling', 'Lance Dizon', '2011-09-14', 'High School', '0917-111-7788', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-09-27 00:30:00', '2026-10-03 23:21:09'),
(81, 108, 'father', 'Ferdinand Castro', '1975-06-12', 'College Graduate', '0928-222-6655', 'Accountant', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-28 01:15:00', '2026-10-03 23:21:09'),
(82, 108, 'mother', 'Lourdes Castro', '1977-09-30', 'College Graduate', '0928-222-8877', 'Bank Officer', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-28 01:15:00', '2026-10-03 23:21:09'),
(83, 108, 'sibling', 'Hannah Castro', '2010-04-02', 'High School', '0928-222-1100', 'Student', NULL, NULL, NULL, 0, NULL, 'Female', NULL, NULL, NULL, '2026-09-28 01:15:00', '2026-10-03 23:21:09'),
(84, 109, 'father', 'Nestor Ocampo (Deceased)', '1973-05-18', 'College Graduate', 'N/A', 'N/A', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-28 06:00:00', '2026-10-03 23:21:09'),
(85, 109, 'mother', 'Theresa Ocampo', '1976-12-04', 'College Graduate', '0939-333-9900', 'Nurse', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-28 06:00:00', '2026-10-03 23:21:09'),
(86, 109, 'sibling', 'Beatrice Ocampo', '2009-02-28', 'High School', '0939-333-1122', 'Student', NULL, NULL, NULL, 0, NULL, 'Female', NULL, NULL, NULL, '2026-09-28 06:00:00', '2026-10-03 23:21:09'),
(87, 110, 'father', 'Eduardo Navarro', '1977-01-15', 'College Graduate', '0947-444-9911', 'Logistics Officer', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-29 00:40:00', '2026-10-03 23:21:09'),
(88, 110, 'mother', 'Cynthia Navarro', '1980-07-22', 'College Graduate', '0947-444-8822', 'Public School Teacher', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-29 00:40:00', '2026-10-03 23:21:09'),
(89, 110, 'sibling', 'David Navarro', '2012-10-18', 'Grade 8', '0947-444-3311', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-09-29 00:40:00', '2026-10-03 23:21:09'),
(90, 111, 'father', 'Antonio Ramos', '1974-08-09', 'College Graduate', '0956-555-1122', 'Site Engineer', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(91, 111, 'mother', 'Maricel Ramos', '1976-02-14', 'College Graduate', '0956-555-3344', 'Businesswoman', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(92, 111, 'sibling', 'Patricia Ramos', '2005-03-21', 'College Student', '0956-555-4433', 'Student', NULL, NULL, NULL, 0, NULL, 'Female', NULL, NULL, NULL, '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(93, 111, 'sibling', 'Lucas Ramos', '2013-11-10', 'Grade 7', 'N/A', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(94, 112, 'father', 'Manuel Legaspi', '1972-10-18', 'High School Graduate', '0967-666-3322', 'Agriculturalist', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-30 01:10:00', '2026-10-03 23:21:09'),
(95, 112, 'mother', 'Gloria Legaspi', '1975-04-12', 'College Graduate', '0967-666-9900', 'Barangay Health Worker', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-30 01:10:00', '2026-10-03 23:21:09'),
(96, 112, 'sibling', 'Mark Legaspi', '2009-08-30', 'High School', '0967-666-4411', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-09-30 01:10:00', '2026-10-03 23:21:09'),
(97, 113, 'father', 'Luis Mercado', '1976-06-20', 'College Graduate', '0978-777-1100', 'Store Manager', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-30 06:15:00', '2026-10-03 23:21:09'),
(98, 113, 'mother', 'Evelyn Mercado', '1979-09-15', 'College Graduate', '0978-777-2233', 'HR Staff', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-30 06:15:00', '2026-10-03 23:21:09'),
(99, 113, 'sibling', 'Andrea Mercado', '2011-01-25', 'High School', '0978-777-4411', 'Student', NULL, NULL, NULL, 0, NULL, 'Female', NULL, NULL, NULL, '2026-09-30 06:15:00', '2026-10-03 23:21:09'),
(100, 114, 'father', 'Ramon Cruz (OFW)', '1975-01-08', 'College Graduate', '0989-888-1122', 'Heavy Equipment Operator', NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, '2026-10-01 00:20:00', '2026-10-03 23:21:09'),
(101, 114, 'mother', 'Carmela Cruz', '1978-08-19', 'College Graduate', '0989-888-4422', 'Tailor / Store Owner', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-01 00:20:00', '2026-10-03 23:21:09'),
(102, 114, 'sibling', 'Elijah Cruz', '2012-05-10', 'Grade 8', '0989-888-7733', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-10-01 00:20:00', '2026-10-03 23:21:09'),
(103, 115, 'father', 'Danilo Pascual', '1974-12-01', 'College Graduate', '0999-999-7788', 'Barangay Tanod Commander', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-01 05:45:00', '2026-10-03 23:21:09'),
(104, 115, 'mother', 'Grace Pascual', '1977-03-14', 'College Graduate', '0999-999-5566', 'Store Owner', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-01 05:45:00', '2026-10-03 23:21:09'),
(105, 115, 'sibling', 'Alden Pascual', '2010-10-15', 'High School', '0999-999-3322', 'Student', NULL, NULL, NULL, 0, NULL, 'Male', NULL, NULL, NULL, '2026-10-01 05:45:00', '2026-10-03 23:21:09'),
(106, 116, 'father', 'Renato Espiritu', '1973-04-18', 'College Graduate', '0917-888-5544', 'Chef', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-02 01:30:00', '2026-10-03 23:21:09'),
(107, 116, 'mother', 'Corazon Espiritu', '1976-08-25', 'College Graduate', '0917-888-9922', 'Caterer', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-02 01:30:00', '2026-10-03 23:21:09'),
(108, 117, 'father', 'Cedric Aguilar Sr.', '1975-09-11', 'College Graduate', '0929-111-8899', 'Network Administrator', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-02 06:00:00', '2026-10-03 23:21:09'),
(109, 117, 'mother', 'Lorena Aguilar', '1978-01-29', 'College Graduate', '0929-111-6677', 'Executive Assistant', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-02 06:00:00', '2026-10-03 23:21:09'),
(110, 117, 'sibling', 'Hannah Aguilar', '2011-08-07', 'High School', '0929-111-3322', 'Student', NULL, NULL, NULL, 0, NULL, 'Female', NULL, NULL, NULL, '2026-10-02 06:00:00', '2026-10-03 23:21:09'),
(113, 16, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(114, 16, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(115, 17, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(116, 17, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(117, 18, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(118, 18, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(119, 19, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(120, 19, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(121, 20, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(122, 20, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(123, 21, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(124, 21, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(127, 23, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(128, 23, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(129, 24, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(130, 24, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(131, 25, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(132, 25, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(133, 26, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(134, 26, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(135, 27, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(136, 27, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(137, 28, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(138, 28, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(139, 29, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(140, 29, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(141, 30, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(142, 30, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(143, 31, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(144, 31, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(145, 32, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(146, 32, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(147, 33, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(148, 33, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(149, 34, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(150, 34, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(151, 35, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(152, 35, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(153, 36, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(154, 36, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(155, 37, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(156, 37, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(157, 38, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(158, 38, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(159, 39, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(160, 39, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(161, 40, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(162, 40, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(163, 41, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(164, 41, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(165, 42, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(166, 42, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(167, 43, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(168, 43, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(169, 44, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(170, 44, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(171, 45, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(172, 45, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(173, 46, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(174, 46, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(175, 47, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(176, 47, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(177, 48, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(178, 48, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(179, 49, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(180, 49, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(181, 50, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(182, 50, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(183, 51, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(184, 51, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(185, 52, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(186, 52, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(187, 53, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(188, 53, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(189, 54, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(190, 54, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(191, 55, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(192, 55, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(193, 56, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(194, 56, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(195, 57, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(196, 57, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(197, 58, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(198, 58, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(199, 59, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(200, 59, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(201, 60, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(202, 60, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(203, 61, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(204, 61, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(205, 62, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(206, 62, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(207, 63, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(208, 63, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(209, 64, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(210, 64, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(211, 65, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(212, 65, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(213, 66, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(214, 66, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(215, 67, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(216, 67, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(217, 68, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(218, 68, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(219, 69, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(220, 69, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(221, 70, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(222, 70, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(223, 71, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(224, 71, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(225, 72, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(226, 72, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(227, 73, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(228, 73, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(229, 74, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(230, 74, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(231, 75, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(232, 75, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(233, 76, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(234, 76, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(235, 77, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(236, 77, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(237, 78, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(238, 78, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(239, 79, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(240, 79, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(241, 80, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(242, 80, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(243, 81, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(244, 81, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(245, 82, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(246, 82, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(247, 83, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(248, 83, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(249, 84, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(250, 84, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(251, 85, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(252, 85, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(253, 86, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(254, 86, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(255, 87, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(256, 87, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(257, 88, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(258, 88, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(259, 89, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(260, 89, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(261, 90, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(262, 90, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(263, 91, 'father', 'Parent Father', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(264, 91, 'mother', 'Parent Mother', NULL, 'College Graduate', NULL, 'Employed', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(265, 22, 'father', 'Parent Father', '0000-00-00', '', '', 'Employed', '', '', '', 0, '', NULL, NULL, NULL, NULL, '2026-10-14 13:38:19', '2026-10-14 13:38:19'),
(266, 22, 'mother', 'Parent Mother', '0000-00-00', '', '', 'Employed', '', '', '', 0, '', NULL, NULL, NULL, NULL, '2026-10-14 13:38:19', '2026-10-14 13:38:19');

-- --------------------------------------------------------

--
-- Table structure for table `student_medical_history`
--

CREATE TABLE `student_medical_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `sought_counseling` tinyint(1) DEFAULT 0,
  `received_therapy` tinyint(1) DEFAULT 0,
  `medical_description` text DEFAULT NULL,
  `taking_medications` tinyint(1) DEFAULT 0,
  `medication_name` varchar(120) DEFAULT NULL,
  `medication_dosage` varchar(60) DEFAULT NULL,
  `medication_frequency` varchar(60) DEFAULT NULL,
  `medication_duration` varchar(60) DEFAULT NULL,
  `childhood_experiences` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_medical_history`
--

INSERT INTO `student_medical_history` (`id`, `student_id`, `sought_counseling`, `received_therapy`, `medical_description`, `taking_medications`, `medication_name`, `medication_dosage`, `medication_frequency`, `medication_duration`, `childhood_experiences`, `created_at`, `updated_at`) VALUES
(45, 100, 0, 0, 'No major illness', 0, NULL, NULL, NULL, NULL, 'Academic adjustment and test anxiety', '2026-05-22 01:30:00', '2026-10-03 22:56:41'),
(46, 101, 1, 0, 'Sleep deprivation and fatigue due to graveyard work shifts', 0, NULL, NULL, NULL, NULL, 'High personal standards, pressure as only child', '2026-06-15 01:00:00', '2026-10-03 22:56:41'),
(47, 15, 0, 0, 'Good health', 0, NULL, NULL, NULL, NULL, 'School Problems / Peer adjustment in new environment', '2026-07-08 02:30:00', '2026-10-03 22:56:41'),
(48, 102, 0, 0, 'Recurrent tension headaches during exam weeks', 0, NULL, NULL, NULL, NULL, 'High pressure to meet family expectations in accounting', '2026-08-12 06:20:00', '2026-10-03 22:56:41'),
(49, 103, 0, 0, 'Grief and occasional emotional numbness', 0, NULL, NULL, NULL, NULL, 'Loss of mother during pandemic; coping with family adjustments', '2026-08-29 03:45:00', '2026-10-03 22:56:41'),
(50, 104, 0, 0, 'Asthma (controlled)', 0, NULL, NULL, NULL, NULL, 'Sibling rivalry and stress over tech equipment needs', '2026-09-14 01:30:00', '2026-10-03 22:56:41'),
(51, 105, 0, 0, 'Normal health', 0, NULL, NULL, NULL, NULL, 'Anxiety regarding first clinical patient interaction', '2026-09-26 06:00:00', '2026-10-03 22:56:41'),
(52, 106, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-02 08:30:00', '2026-10-03 22:56:41'),
(53, 107, 0, 0, 'Good health', 0, NULL, NULL, NULL, NULL, 'Anxiety regarding programming coursework', '2026-09-27 00:30:00', '2026-10-03 23:21:09'),
(54, 108, 0, 0, 'None', 0, NULL, NULL, NULL, NULL, 'Parental pressure for high academic marks', '2026-09-28 01:15:00', '2026-10-03 23:21:09'),
(55, 109, 0, 0, 'Migraine episodes', 0, NULL, NULL, NULL, NULL, 'Loss of father during high school', '2026-09-28 06:00:00', '2026-10-03 23:21:09'),
(56, 110, 0, 0, 'Good health', 0, NULL, NULL, NULL, NULL, 'Social anxiety in large classroom presentations', '2026-09-29 00:40:00', '2026-10-03 23:21:09'),
(57, 111, 0, 0, 'None', 0, NULL, NULL, NULL, NULL, 'None reported', '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(58, 112, 0, 0, 'Good health', 0, NULL, NULL, NULL, NULL, 'Financial anxiety regarding school supplies and commute costs', '2026-09-30 01:10:00', '2026-10-03 23:21:09'),
(59, 113, 0, 0, 'Good health', 0, NULL, NULL, NULL, NULL, 'None reported', '2026-09-30 06:15:00', '2026-10-03 23:21:09'),
(60, 114, 0, 0, 'Asthma (controlled with inhaler)', 0, NULL, NULL, NULL, NULL, 'Separation anxiety when father leaves for overseas work contracts', '2026-10-01 00:20:00', '2026-10-03 23:21:09'),
(61, 115, 0, 0, 'Good physical condition', 0, NULL, NULL, NULL, NULL, 'Disciplinary adjustments', '2026-10-01 05:45:00', '2026-10-03 23:21:09'),
(62, 116, 0, 0, 'Good health', 0, NULL, NULL, NULL, NULL, 'Fatigue from balancing laboratory classes and barista shifts', '2026-10-02 01:30:00', '2026-10-03 23:21:09'),
(63, 117, 0, 0, 'Good health', 0, NULL, NULL, NULL, NULL, 'None reported', '2026-10-02 06:00:00', '2026-10-03 23:21:09'),
(65, 16, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(66, 17, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(67, 18, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(68, 19, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(69, 20, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(70, 21, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(71, 22, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(72, 23, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(73, 24, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(74, 25, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(75, 26, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(76, 27, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(77, 28, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(78, 29, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(79, 30, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(80, 31, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(81, 32, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(82, 33, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(83, 34, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(84, 35, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(85, 36, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(86, 37, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(87, 38, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(88, 39, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(89, 40, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(90, 41, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(91, 42, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(92, 43, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(93, 44, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(94, 45, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(95, 46, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(96, 47, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(97, 48, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(98, 49, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(99, 50, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(100, 51, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(101, 52, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(102, 53, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(103, 54, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(104, 55, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(105, 56, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(106, 57, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(107, 58, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(108, 59, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(109, 60, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(110, 61, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(111, 62, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(112, 63, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(113, 64, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(114, 65, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(115, 66, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(116, 67, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(117, 68, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(118, 69, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(119, 70, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(120, 71, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(121, 72, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(122, 73, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(123, 74, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(124, 75, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(125, 76, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(126, 77, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(127, 78, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(128, 79, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(129, 80, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(130, 81, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(131, 82, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(132, 83, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(133, 84, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(134, 85, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(135, 86, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(136, 87, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(137, 88, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(138, 89, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(139, 90, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(140, 91, 0, 0, 'Good physical health', 0, NULL, NULL, NULL, NULL, NULL, '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(141, 94, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-05 07:07:12', '2026-10-05 07:07:12'),
(144, 131, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, NULL, '2026-10-14 14:54:03', '2026-10-14 14:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `student_personal_info`
--

CREATE TABLE `student_personal_info` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `place_of_birth` varchar(191) DEFAULT NULL,
  `gender` varchar(30) DEFAULT NULL,
  `civil_status` varchar(30) DEFAULT NULL,
  `blood_type` varchar(10) DEFAULT NULL,
  `nationality` varchar(60) DEFAULT NULL,
  `religion` varchar(80) DEFAULT NULL,
  `language_spoken` varchar(120) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `number_of_children` tinyint(3) UNSIGNED DEFAULT 0,
  `employment_status` varchar(60) DEFAULT NULL,
  `company_name` varchar(120) DEFAULT NULL,
  `living_arrangement` varchar(255) DEFAULT NULL,
  `hh_persons` tinyint(3) UNSIGNED DEFAULT NULL,
  `hh_family_members` tinyint(3) UNSIGNED DEFAULT NULL,
  `hh_others` tinyint(3) UNSIGNED DEFAULT NULL,
  `student_signature` varchar(255) DEFAULT NULL,
  `signature_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_personal_info`
--

INSERT INTO `student_personal_info` (`id`, `student_id`, `date_of_birth`, `place_of_birth`, `gender`, `civil_status`, `blood_type`, `nationality`, `religion`, `language_spoken`, `address`, `phone`, `number_of_children`, `employment_status`, `company_name`, `living_arrangement`, `hh_persons`, `hh_family_members`, `hh_others`, `student_signature`, `signature_date`, `created_at`, `updated_at`) VALUES
(45, 100, '2007-02-18', 'Imus, Cavite', 'Male', 'Single', 'A+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Blk 12 Lot 4, Bucandala III, Imus City, Cavite', '0918-442-1209', 0, 'Unemployed', NULL, 'Living with Parents, Own House', 4, 4, 0, NULL, '2026-05-22', '2026-05-22 01:30:00', '2026-10-03 22:56:41'),
(46, 101, '2005-11-04', 'Bacoor, Cavite', 'Female', 'Single', 'B+', 'Filipino', 'Born Again Christian', 'Filipino, English', 'Molino III, Bacoor City, Cavite', '0927-310-8842', 0, 'Employed (Part-time BPO Agent)', 'TaskUs Imus', 'Living with Parents, Rented Apartment', 3, 3, 0, NULL, '2026-06-15', '2026-06-15 01:00:00', '2026-10-03 22:56:41'),
(47, 15, '2008-03-14', 'Dasmariñas, Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Salawag, Dasmariñas City, Cavite', '0917-555-0101', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-08', '2026-07-08 02:30:00', '2026-10-03 22:56:41'),
(48, 102, '2007-08-22', 'Trece Martires, Cavite', 'Male', 'Single', 'O-', 'Filipino', 'Iglesia ni Cristo', 'Filipino, English', 'Brgy. San Agustin, Trece Martires City, Cavite', '0919-883-4512', 0, 'No', NULL, 'Living with Mother and Sibling', 3, 3, 0, NULL, '2026-08-12', '2026-08-12 06:20:00', '2026-10-03 22:56:41'),
(49, 103, '2007-12-19', 'Silang, Cavite', 'Female', 'Single', 'AB+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Biga I, Silang, Cavite', '0995-123-7789', 0, 'No', NULL, 'Living with Extended Family', 4, 4, 0, NULL, '2026-08-29', '2026-08-29 03:45:00', '2026-10-03 22:56:41'),
(50, 104, '2007-01-05', 'General Trias, Cavite', 'Male', 'Single', 'B-', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Brgy. Manggahan, General Trias City, Cavite', '0908-765-4321', 0, 'No', NULL, 'Living Together, Own House', 5, 5, 0, NULL, '2026-09-14', '2026-09-14 01:30:00', '2026-10-03 22:56:41'),
(51, 105, '2008-05-30', 'Kawit, Cavite', 'Female', 'Single', 'A-', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Binakayan, Kawit, Cavite', '0945-890-1234', 0, 'No', NULL, 'Living Together, Own House', 3, 3, 0, NULL, '2026-09-26', '2026-09-26 06:00:00', '2026-10-03 22:56:41'),
(52, 106, '2007-10-10', 'Dasmariñas, Cavite', 'Male', 'Single', 'O+', 'Filipino', 'Christian', 'Filipino, English', 'Brgy. Sampaloc 1, Dasmariñas City, Cavite', '0966-234-9876', 0, NULL, NULL, 'Living Together', 3, 3, 0, NULL, NULL, '2026-10-02 08:30:00', '2026-10-03 22:56:41'),
(53, 107, '2007-07-15', 'Dasmariñas, Cavite', 'Male', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Blk 5 Lot 12, Area C, Dasmariñas City, Cavite', '0917-111-2233', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-27', '2026-09-27 00:30:00', '2026-10-03 23:21:09'),
(54, 108, '2008-01-20', 'Imus, Cavite', 'Female', 'Single', 'A+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Phase 2, Anabu II-D, Imus City, Cavite', '0928-222-3344', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-28', '2026-09-28 01:15:00', '2026-10-03 23:21:09'),
(55, 109, '2006-09-08', 'Bacoor, Cavite', 'Male', 'Single', 'B+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Habay II, Bacoor City, Cavite', '0939-333-4455', 0, 'Part-time Freelance', 'Self-Employed', 'Living Together, Own House', 3, 3, 0, NULL, '2026-09-28', '2026-09-28 06:00:00', '2026-10-03 23:21:09'),
(56, 110, '2008-04-11', 'General Trias, Cavite', 'Female', 'Single', 'AB+', 'Filipino', 'Christian', 'Filipino, English', 'San Francisco, General Trias City, Cavite', '0947-444-5566', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-29', '2026-09-29 00:40:00', '2026-10-03 23:21:09'),
(57, 111, '2007-05-19', 'Dasmariñas, Cavite', 'Male', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Brgy. San Jose, Dasmariñas City, Cavite', '0956-555-6677', 0, 'No', NULL, 'Living Together, Own House', 5, 5, 0, NULL, '2026-09-29', '2026-09-29 07:30:00', '2026-10-03 23:21:09'),
(58, 112, '2006-03-25', 'Silang, Cavite', 'Female', 'Single', 'A+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Brgy. Lalaan I, Silang, Cavite', '0967-666-7788', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-30', '2026-09-30 01:10:00', '2026-10-03 23:21:09'),
(59, 113, '2007-11-03', 'Trece Martires, Cavite', 'Male', 'Single', 'B+', 'Filipino', 'Christian', 'Filipino, English', 'De Ocampo, Trece Martires City, Cavite', '0978-777-8899', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-30', '2026-09-30 06:15:00', '2026-10-03 23:21:09'),
(60, 114, '2008-02-14', 'Dasmariñas, Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Paliparan III, Dasmariñas City, Cavite', '0989-888-9900', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-10-01', '2026-10-01 00:20:00', '2026-10-03 23:21:09'),
(61, 115, '2007-06-28', 'Kawit, Cavite', 'Male', 'Single', 'O-', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Gahak, Kawit, Cavite', '0999-999-1122', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-10-01', '2026-10-01 05:45:00', '2026-10-03 23:21:09'),
(62, 116, '2006-10-12', 'Imus, Cavite', 'Female', 'Single', 'A+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Tanzang Luma IV, Imus City, Cavite', '0917-888-0011', 0, 'Employed (Part-time Barista)', 'Local Cafe Imus', 'Living Together, Own House', 3, 3, 0, NULL, '2026-10-02', '2026-10-02 01:30:00', '2026-10-03 23:21:09'),
(63, 117, '2008-05-02', 'Dasmariñas, Cavite', 'Male', 'Single', 'B+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'San Agustin 2, Dasmariñas City, Cavite', '0929-111-2244', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-10-02', '2026-10-02 06:00:00', '2026-10-03 23:21:09'),
(65, 16, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-28', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(66, 17, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-05', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(67, 18, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-18', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(68, 19, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-02', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(69, 20, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-15', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(70, 21, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-28', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(71, 22, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together,Own House', 4, 4, 0, NULL, '2026-08-05', '2026-08-05 00:30:00', '2026-10-14 13:38:19'),
(72, 23, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-18', '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(73, 24, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-01', '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(74, 25, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-10', '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(75, 26, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-20', '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(76, 27, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-28', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(77, 28, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-05', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(78, 29, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-18', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(79, 30, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-02', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(80, 31, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-15', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(81, 32, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-28', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(82, 33, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-05', '2026-08-05 00:30:00', '2026-10-03 23:32:52'),
(83, 34, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-18', '2026-08-18 00:30:00', '2026-10-03 23:32:52'),
(84, 35, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-01', '2026-09-01 00:30:00', '2026-10-03 23:32:52'),
(85, 36, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-10', '2026-09-10 00:30:00', '2026-10-03 23:32:52'),
(86, 37, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-20', '2026-05-20 00:30:00', '2026-10-03 23:32:52'),
(87, 38, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-28', '2026-05-28 00:30:00', '2026-10-03 23:32:52'),
(88, 39, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-05', '2026-06-05 00:30:00', '2026-10-03 23:32:52'),
(89, 40, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-18', '2026-06-18 00:30:00', '2026-10-03 23:32:52'),
(90, 41, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-02', '2026-07-02 00:30:00', '2026-10-03 23:32:52'),
(91, 42, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-15', '2026-07-15 00:30:00', '2026-10-03 23:32:52'),
(92, 43, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-28', '2026-07-28 00:30:00', '2026-10-03 23:32:52'),
(93, 44, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-05', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(94, 45, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-18', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(95, 46, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-01', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(96, 47, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-10', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(97, 48, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-20', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(98, 49, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-28', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(99, 50, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-05', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(100, 51, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-18', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(101, 52, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-02', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(102, 53, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-15', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(103, 54, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-28', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(104, 55, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-05', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(105, 56, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-18', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(106, 57, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-01', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(107, 58, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-10', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(108, 59, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-20', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(109, 60, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-28', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(110, 61, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-05', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(111, 62, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-18', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(112, 63, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-02', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(113, 64, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-15', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(114, 65, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-28', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(115, 66, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-05', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(116, 67, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-18', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(117, 68, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-01', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(118, 69, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-10', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(119, 70, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-20', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(120, 71, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-28', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(121, 72, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-05', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(122, 73, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-18', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(123, 74, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-02', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(124, 75, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-15', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(125, 76, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-28', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(126, 77, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-05', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(127, 78, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-18', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(128, 79, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-01', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(129, 80, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-10', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(130, 81, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-20', '2026-05-20 00:30:00', '2026-10-03 23:32:53'),
(131, 82, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-05-28', '2026-05-28 00:30:00', '2026-10-03 23:32:53'),
(132, 83, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-05', '2026-06-05 00:30:00', '2026-10-03 23:32:53'),
(133, 84, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-06-18', '2026-06-18 00:30:00', '2026-10-03 23:32:53'),
(134, 85, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-02', '2026-07-02 00:30:00', '2026-10-03 23:32:53'),
(135, 86, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-15', '2026-07-15 00:30:00', '2026-10-03 23:32:53'),
(136, 87, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-07-28', '2026-07-28 00:30:00', '2026-10-03 23:32:53'),
(137, 88, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-05', '2026-08-05 00:30:00', '2026-10-03 23:32:53'),
(138, 89, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-08-18', '2026-08-18 00:30:00', '2026-10-03 23:32:53'),
(139, 90, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-01', '2026-09-01 00:30:00', '2026-10-03 23:32:53'),
(140, 91, '2006-05-15', 'Cavite', 'Female', 'Single', 'O+', 'Filipino', 'Roman Catholic', 'Filipino, English', 'Cavite City, Cavite', '0917-000-0000', 0, 'No', NULL, 'Living Together, Own House', 4, 4, 0, NULL, '2026-09-10', '2026-09-10 00:30:00', '2026-10-03 23:32:53'),
(141, 94, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 07:07:12', '2026-10-05 07:07:12'),
(144, 131, '2003-02-12', 'Cavite', 'Male', 'Single', 'A+', 'Filipino', 'Catholic', NULL, 'Blk 23 Lot 4 Beverly Homes', '09212658634', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-14 14:54:03', '2026-10-14 14:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','counselor','superadmin','admin') NOT NULL DEFAULT 'student',
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `force_password_change` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `role`, `is_verified`, `is_active`, `force_password_change`, `created_at`, `updated_at`) VALUES
(1, 'reyes@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-03-20 09:09:55', '2026-10-20 08:52:48'),
(2, 'cruz@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-03-20 09:09:55', '2026-10-20 08:52:48'),
(23, 'head@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-07-16 08:50:53', '2026-10-20 08:52:48'),
(30, 'angela.santos@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-07-08 02:15:00', '2026-10-20 08:52:48'),
(31, 'patricia.reyes@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(32, 'joshua.garcia@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(33, 'nicole.mendoza@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(34, 'mark.flores@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(35, 'samantha.ramos@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(36, 'christian.navarro@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(37, 'alyssa.castillo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(38, 'john.aquino@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(39, 'camille.bautista@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(40, 'daniel.cruz@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(41, 'hannah.villanueva@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(42, 'jericho.mercado@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(43, 'bianca.torres@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(44, 'nathaniel.rivera@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(45, 'kevin.delacruz@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(46, 'mary.domingo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(47, 'adrian.fernandez@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(48, 'jessa.manalo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(49, 'carl.herrera@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(50, 'trisha.salazar@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(51, 'ryan.lopez@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(52, 'kristine.morales@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(53, 'vince.santiago@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(54, 'erika.gonzales@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(55, 'jerome.valdez@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(56, 'angelica.perez@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(57, 'ralph.soriano@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(58, 'bea.padilla@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(59, 'francis.cabrera@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(60, 'carlo.lim@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(61, 'jasmine.robles@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(62, 'miguel.castro@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(63, 'denise.guevarra@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(64, 'patrick.mendoza@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(65, 'lara.espino@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(66, 'kenneth.alonzo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(67, 'sophia.david@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(68, 'vincent.aguilar@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(69, 'christine.ocampo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(70, 'gabriel.velasco@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(71, 'andrea.miranda@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(72, 'rafael.pascual@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(73, 'kimberly.javier@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(74, 'marco.evangelista@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(75, 'princess.alcantara@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(76, 'john.samson@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(77, 'rachelle.macaraeg@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(78, 'aaron.deleon@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(79, 'clarisse.marquez@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(80, 'elijah.fajardo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(81, 'mikaela.serrano@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(82, 'lawrence.tan@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(83, 'janine.cortez@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(84, 'dominic.rosales@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(85, 'faith.villamor@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(86, 'sean.estrella@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(87, 'chloe.bernardo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(88, 'melissa.francisco@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(89, 'joanna.abad@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(90, 'katrina.natividad@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(91, 'roselyn.pineda@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(92, 'maria.tolentino@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(93, 'shaina.delrosario@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(94, 'lovely.magbanua@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(95, 'christine.mallari@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(96, 'april.casimiro@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(97, 'jean.arellano@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(98, 'mary.lacsamana@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(99, 'kyla.bonifacio@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(100, 'john.sy@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(101, 'renzo.chua@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(102, 'danielle.valencia@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(103, 'luis.go@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(104, 'cedric.ong@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(105, 'alexa.medina@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(106, 'tristan.yap@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(107, 'francesca.sevilla@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(108, 'kyle.co@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(109, 'megan.arceo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(110, 'ivan.recto@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(111, 'charlene.montano@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(112, 'jacob.lorenzo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(113, 'denise.solis@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(114, 'ethan.villarin@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 07:29:16', '2026-10-20 08:52:48'),
(115, 'mark.bautista@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-05-22 01:15:00', '2026-10-20 08:52:48'),
(116, 'patricia.delrosario@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-06-15 00:30:00', '2026-10-20 08:52:48'),
(117, 'jc.mendoza@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-08-12 06:00:00', '2026-10-20 08:52:48'),
(118, 'janine.ramirez@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-08-29 03:20:00', '2026-10-20 08:52:48'),
(119, 'christian.alcantara@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-14 01:10:00', '2026-10-20 08:52:48'),
(120, 'bea.villanueva@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-26 05:40:00', '2026-10-20 08:52:48'),
(121, 'ethan.salazar@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 08:20:00', '2026-10-20 08:52:48'),
(122, 'joshua.dizon@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-27 00:30:00', '2026-10-20 08:52:48'),
(123, 'samantha.castro@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-28 01:15:00', '2026-10-20 08:52:48'),
(124, 'gabriel.ocampo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-28 06:00:00', '2026-10-20 08:52:48'),
(125, 'hannah.navarro@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-29 00:40:00', '2026-10-20 08:52:48'),
(126, 'miguel.ramos@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-29 07:30:00', '2026-10-20 08:52:48'),
(127, 'princess.legaspi@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-30 01:10:00', '2026-10-20 08:52:48'),
(128, 'daniel.mercado@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-09-30 06:15:00', '2026-10-20 08:52:48'),
(129, 'angelica.cruz@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-01 00:20:00', '2026-10-20 08:52:48'),
(130, 'christian.pascual@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-01 05:45:00', '2026-10-20 08:52:48'),
(131, 'maryjoy.espiritu@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 01:30:00', '2026-10-20 08:52:48'),
(132, 'justin.aguilar@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-02 06:00:00', '2026-10-20 08:52:48'),
(133, 'mfestacion@kld.edu.ph', '$2y$10$8Hbd/8fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FhQa...', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-21 09:05:38'),
(134, 'hoquiambao@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(135, 'mmendoza@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(136, 'rakcanaria@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(137, 'kjcombo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(138, 'mltrapani@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(139, 'assegubre@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(140, 'ggalit@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(141, 'pjamones@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'counselor', 1, 1, 0, '2026-10-03 23:32:52', '2026-10-20 08:52:48'),
(143, 'admin@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'superadmin', 1, 1, 0, '2026-10-04 05:31:36', '2026-10-20 08:52:48'),
(144, 'jlpgaloyo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-09 07:25:06', '2026-10-20 08:52:48'),
(145, 'jlpgaloyos@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-09 07:29:11', '2026-10-20 08:52:48'),
(146, 'jaygaloyo@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-09 07:38:02', '2026-10-20 08:52:48'),
(159, 'jlsgerero@kld.edu.ph', '$2y$12$HBd/8Fma8Vrup.706zVKIOPKryKjD17kj02ZtW.FHqASZsaHFHUFy', 'student', 1, 1, 0, '2026-10-14 14:52:04', '2026-10-20 08:52:48');

-- --------------------------------------------------------

--
-- Table structure for table `wellness_assessments`
--

CREATE TABLE `wellness_assessments` (
  `id` int(10) UNSIGNED NOT NULL,
  `request_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `depression_score` tinyint(3) UNSIGNED DEFAULT NULL,
  `anxiety_score` tinyint(3) UNSIGNED DEFAULT NULL,
  `stress_score` tinyint(3) UNSIGNED DEFAULT NULL,
  `assessment_status` enum('Not Taken','Completed','Review Required','Under Review','Reviewed') NOT NULL DEFAULT 'Not Taken',
  `consent_given` tinyint(1) NOT NULL DEFAULT 0,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wellness_assessments`
--

INSERT INTO `wellness_assessments` (`id`, `request_id`, `student_id`, `depression_score`, `anxiety_score`, `stress_score`, `assessment_status`, `consent_given`, `submitted_at`, `created_at`, `updated_at`) VALUES
(1, 151, 131, 42, 32, 46, 'Under Review', 1, '2026-10-20 08:54:40', '2026-10-20 08:54:40', '2026-10-20 08:55:00'),
(2, 152, 131, 42, 42, 42, 'Under Review', 1, '2026-10-21 08:26:05', '2026-10-21 08:26:05', '2026-10-21 08:26:16'),
(3, 153, 131, 32, 32, 30, 'Under Review', 1, '2026-10-21 09:47:30', '2026-10-21 09:47:30', '2026-10-21 09:49:58'),
(4, 154, 131, 42, 42, 42, 'Under Review', 1, '2026-10-21 09:53:13', '2026-10-21 09:53:13', '2026-10-21 09:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `wellness_assessment_answers`
--

CREATE TABLE `wellness_assessment_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `assessment_id` int(10) UNSIGNED NOT NULL,
  `question_no` tinyint(3) UNSIGNED NOT NULL,
  `response_value` tinyint(3) UNSIGNED NOT NULL,
  `subscale` enum('depression','anxiety','stress') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wellness_assessment_answers`
--

INSERT INTO `wellness_assessment_answers` (`id`, `assessment_id`, `question_no`, `response_value`, `subscale`) VALUES
(1, 1, 1, 2, 'stress'),
(2, 1, 2, 1, 'anxiety'),
(3, 1, 3, 3, 'depression'),
(4, 1, 4, 3, 'anxiety'),
(5, 1, 5, 3, 'depression'),
(6, 1, 6, 3, 'stress'),
(7, 1, 7, 3, 'anxiety'),
(8, 1, 8, 3, 'stress'),
(9, 1, 9, 3, 'anxiety'),
(10, 1, 10, 3, 'depression'),
(11, 1, 11, 3, 'stress'),
(12, 1, 12, 3, 'depression'),
(13, 1, 13, 3, 'anxiety'),
(14, 1, 14, 3, 'stress'),
(15, 1, 15, 3, 'depression'),
(16, 1, 16, 3, 'stress'),
(17, 1, 17, 3, 'depression'),
(18, 1, 18, 3, 'stress'),
(19, 1, 19, 3, 'depression'),
(20, 1, 20, 3, 'anxiety'),
(21, 1, 21, 3, 'stress'),
(22, 2, 1, 3, 'stress'),
(23, 2, 2, 3, 'anxiety'),
(24, 2, 3, 3, 'depression'),
(25, 2, 4, 3, 'anxiety'),
(26, 2, 5, 3, 'depression'),
(27, 2, 6, 3, 'stress'),
(28, 2, 7, 3, 'anxiety'),
(29, 2, 8, 3, 'stress'),
(30, 2, 9, 3, 'anxiety'),
(31, 2, 10, 3, 'depression'),
(32, 2, 11, 3, 'stress'),
(33, 2, 12, 3, 'stress'),
(34, 2, 13, 3, 'depression'),
(35, 2, 14, 3, 'stress'),
(36, 2, 15, 3, 'anxiety'),
(37, 2, 16, 3, 'depression'),
(38, 2, 17, 3, 'depression'),
(39, 2, 18, 3, 'stress'),
(40, 2, 19, 3, 'anxiety'),
(41, 2, 20, 3, 'anxiety'),
(42, 2, 21, 3, 'depression'),
(43, 3, 1, 3, 'stress'),
(44, 3, 2, 3, 'anxiety'),
(45, 3, 3, 3, 'depression'),
(46, 3, 4, 3, 'anxiety'),
(47, 3, 5, 3, 'depression'),
(48, 3, 6, 2, 'stress'),
(49, 3, 7, 3, 'anxiety'),
(50, 3, 8, 2, 'stress'),
(51, 3, 9, 1, 'anxiety'),
(52, 3, 10, 2, 'depression'),
(53, 3, 11, 2, 'stress'),
(54, 3, 12, 3, 'stress'),
(55, 3, 13, 1, 'depression'),
(56, 3, 14, 1, 'stress'),
(57, 3, 15, 2, 'anxiety'),
(58, 3, 16, 3, 'depression'),
(59, 3, 17, 2, 'depression'),
(60, 3, 18, 2, 'stress'),
(61, 3, 19, 2, 'anxiety'),
(62, 3, 20, 2, 'anxiety'),
(63, 3, 21, 2, 'depression'),
(64, 4, 1, 3, 'stress'),
(65, 4, 2, 3, 'anxiety'),
(66, 4, 3, 3, 'depression'),
(67, 4, 4, 3, 'anxiety'),
(68, 4, 5, 3, 'depression'),
(69, 4, 6, 3, 'stress'),
(70, 4, 7, 3, 'anxiety'),
(71, 4, 8, 3, 'stress'),
(72, 4, 9, 3, 'anxiety'),
(73, 4, 10, 3, 'depression'),
(74, 4, 11, 3, 'stress'),
(75, 4, 12, 3, 'stress'),
(76, 4, 13, 3, 'depression'),
(77, 4, 14, 3, 'stress'),
(78, 4, 15, 3, 'anxiety'),
(79, 4, 16, 3, 'depression'),
(80, 4, 17, 3, 'depression'),
(81, 4, 18, 3, 'stress'),
(82, 4, 19, 3, 'anxiety'),
(83, 4, 20, 3, 'anxiety'),
(84, 4, 21, 3, 'depression');

-- --------------------------------------------------------

--
-- Table structure for table `wellness_assessment_reviews`
--

CREATE TABLE `wellness_assessment_reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `assessment_id` int(10) UNSIGNED NOT NULL,
  `counselor_id` int(10) UNSIGNED NOT NULL,
  `concern_level` enum('No Concern','Mild','Moderate','Severe','Extremely Severe','Requires Immediate Attention') DEFAULT NULL,
  `counselor_action` enum('Mark as Reviewed','Schedule Counseling','Follow-up','Refer') DEFAULT NULL,
  `confidential_notes` text DEFAULT NULL,
  `reviewed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wellness_assessment_reviews`
--

INSERT INTO `wellness_assessment_reviews` (`id`, `assessment_id`, `counselor_id`, `concern_level`, `counselor_action`, `confidential_notes`, `reviewed_at`, `updated_at`) VALUES
(1, 1, 12, 'Extremely Severe', 'Schedule Counseling', '', '2026-10-20 08:55:24', '2026-10-20 08:55:24'),
(2, 2, 12, 'Extremely Severe', 'Schedule Counseling', 'Need immediate plan due to  high depression', '2026-10-21 08:27:30', '2026-10-21 08:27:30'),
(3, 3, 12, 'Extremely Severe', 'Schedule Counseling', 'IMMEDIATE COUNSELING DUE STUDENT HIGH LEVEL OF CONCERN', '2026-10-21 09:51:07', '2026-10-21 09:51:07'),
(4, 4, 12, 'Extremely Severe', 'Schedule Counseling', 'immediate', '2026-10-21 09:53:31', '2026-10-21 09:53:31');

-- --------------------------------------------------------

--
-- Table structure for table `wellness_assessment_review_notes`
--

CREATE TABLE `wellness_assessment_review_notes` (
  `id` int(10) UNSIGNED NOT NULL,
  `review_id` int(10) UNSIGNED NOT NULL,
  `assessment_id` int(10) UNSIGNED NOT NULL,
  `counselor_id` int(10) UNSIGNED NOT NULL,
  `note_content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wellness_screening_config`
--

CREATE TABLE `wellness_screening_config` (
  `id` int(10) UNSIGNED NOT NULL,
  `subscale` enum('depression','anxiety','stress') NOT NULL,
  `review_threshold` tinyint(3) UNSIGNED NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wellness_screening_config`
--

INSERT INTO `wellness_screening_config` (`id`, `subscale`, `review_threshold`, `updated_at`) VALUES
(1, 'depression', 10, '2026-10-20 08:18:18'),
(2, 'anxiety', 8, '2026-10-20 08:18:18'),
(3, 'stress', 16, '2026-10-20 08:18:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_actor` (`actor_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `concerns`
--
ALTER TABLE `concerns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cat_concern` (`category_id`,`concern_name`),
  ADD KEY `idx_category_id` (`category_id`);

--
-- Indexes for table `concern_categories`
--
ALTER TABLE `concern_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `concern_subcategories`
--
ALTER TABLE `concern_subcategories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cat_name` (`category_id`,`name`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `counseling_requests`
--
ALTER TABLE `counseling_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_req_counselor` (`counselor_id`),
  ADD KEY `idx_req_student` (`student_id`),
  ADD KEY `idx_req_status` (`status`),
  ADD KEY `idx_cr_archived` (`is_archived`),
  ADD KEY `idx_cr_done_at` (`done_at`);

--
-- Indexes for table `counselors`
--
ALTER TABLE `counselors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `counselor_reports`
--
ALTER TABLE `counselor_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `information_services`
--
ALTER TABLE `information_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_svc_status` (`status`),
  ADD KEY `idx_svc_date` (`target_date`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_msg_sender` (`sender_id`),
  ADD KEY `idx_msg_receiver` (`receiver_id`),
  ADD KEY `idx_msg_sent` (`sent_at`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_otp_email` (`email`),
  ADD KEY `idx_otp_expires` (`expires_at`);

--
-- Indexes for table `referrals`
--
ALTER TABLE `referrals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_counselor_id` (`counselor_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sess_request` (`request_id`),
  ADD KEY `idx_sess_student` (`student_id`),
  ADD KEY `idx_sess_counselor` (`counselor_id`),
  ADD KEY `idx_sess_date` (`session_date`),
  ADD KEY `idx_sess_archived` (`is_archived`);

--
-- Indexes for table `session_notes_history`
--
ALTER TABLE `session_notes_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_snh_session` (`session_id`),
  ADD KEY `idx_snh_counselor` (`counselor_id`),
  ADD KEY `idx_snh_created` (`created_at`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `student_number` (`student_number`),
  ADD KEY `idx_student_number` (`student_number`);

--
-- Indexes for table `student_educational_history`
--
ALTER TABLE `student_educational_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `student_emergency_contacts`
--
ALTER TABLE `student_emergency_contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `student_family_bg`
--
ALTER TABLE `student_family_bg`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fm_student` (`student_id`);

--
-- Indexes for table `student_medical_history`
--
ALTER TABLE `student_medical_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `student_personal_info`
--
ALTER TABLE `student_personal_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `wellness_assessments`
--
ALTER TABLE `wellness_assessments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wa_request` (`request_id`),
  ADD KEY `idx_wa_student` (`student_id`),
  ADD KEY `idx_wa_status` (`assessment_status`);

--
-- Indexes for table `wellness_assessment_answers`
--
ALTER TABLE `wellness_assessment_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_waa_question` (`assessment_id`,`question_no`),
  ADD KEY `idx_waa_assessment` (`assessment_id`);

--
-- Indexes for table `wellness_assessment_reviews`
--
ALTER TABLE `wellness_assessment_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_war_assessment` (`assessment_id`),
  ADD KEY `idx_war_counselor` (`counselor_id`);

--
-- Indexes for table `wellness_assessment_review_notes`
--
ALTER TABLE `wellness_assessment_review_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_warn_review` (`review_id`),
  ADD KEY `idx_warn_assessment` (`assessment_id`),
  ADD KEY `idx_warn_counselor` (`counselor_id`),
  ADD KEY `idx_warn_created` (`created_at`);

--
-- Indexes for table `wellness_screening_config`
--
ALTER TABLE `wellness_screening_config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscale` (`subscale`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- AUTO_INCREMENT for table `concerns`
--
ALTER TABLE `concerns`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `concern_categories`
--
ALTER TABLE `concern_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `concern_subcategories`
--
ALTER TABLE `concern_subcategories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `counseling_requests`
--
ALTER TABLE `counseling_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `counselors`
--
ALTER TABLE `counselors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `counselor_reports`
--
ALTER TABLE `counselor_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `information_services`
--
ALTER TABLE `information_services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `referrals`
--
ALTER TABLE `referrals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=204;

--
-- AUTO_INCREMENT for table `session_notes_history`
--
ALTER TABLE `session_notes_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `student_educational_history`
--
ALTER TABLE `student_educational_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT for table `student_emergency_contacts`
--
ALTER TABLE `student_emergency_contacts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT for table `student_family_bg`
--
ALTER TABLE `student_family_bg`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=267;

--
-- AUTO_INCREMENT for table `student_medical_history`
--
ALTER TABLE `student_medical_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT for table `student_personal_info`
--
ALTER TABLE `student_personal_info`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT for table `wellness_assessments`
--
ALTER TABLE `wellness_assessments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wellness_assessment_answers`
--
ALTER TABLE `wellness_assessment_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `wellness_assessment_reviews`
--
ALTER TABLE `wellness_assessment_reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wellness_assessment_review_notes`
--
ALTER TABLE `wellness_assessment_review_notes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wellness_screening_config`
--
ALTER TABLE `wellness_screening_config`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `concern_subcategories`
--
ALTER TABLE `concern_subcategories`
  ADD CONSTRAINT `fk_concern_subcat_category` FOREIGN KEY (`category_id`) REFERENCES `concern_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `counseling_requests`
--
ALTER TABLE `counseling_requests`
  ADD CONSTRAINT `fk_req_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_req_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `counselors`
--
ALTER TABLE `counselors`
  ADD CONSTRAINT `fk_counselor_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `counselor_reports`
--
ALTER TABLE `counselor_reports`
  ADD CONSTRAINT `fk_cr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_msg_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `fk_sess_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sess_request` FOREIGN KEY (`request_id`) REFERENCES `counseling_requests` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_sess_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `session_notes_history`
--
ALTER TABLE `session_notes_history`
  ADD CONSTRAINT `fk_snh_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_snh_session` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_student_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_educational_history`
--
ALTER TABLE `student_educational_history`
  ADD CONSTRAINT `fk_eh_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_emergency_contacts`
--
ALTER TABLE `student_emergency_contacts`
  ADD CONSTRAINT `fk_ec_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_family_bg`
--
ALTER TABLE `student_family_bg`
  ADD CONSTRAINT `fk_fm_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_medical_history`
--
ALTER TABLE `student_medical_history`
  ADD CONSTRAINT `fk_mh_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_personal_info`
--
ALTER TABLE `student_personal_info`
  ADD CONSTRAINT `fk_pi_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wellness_assessments`
--
ALTER TABLE `wellness_assessments`
  ADD CONSTRAINT `fk_wa_request` FOREIGN KEY (`request_id`) REFERENCES `counseling_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wellness_assessment_answers`
--
ALTER TABLE `wellness_assessment_answers`
  ADD CONSTRAINT `fk_waa_assessment` FOREIGN KEY (`assessment_id`) REFERENCES `wellness_assessments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wellness_assessment_reviews`
--
ALTER TABLE `wellness_assessment_reviews`
  ADD CONSTRAINT `fk_war_assessment` FOREIGN KEY (`assessment_id`) REFERENCES `wellness_assessments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_war_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wellness_assessment_review_notes`
--
ALTER TABLE `wellness_assessment_review_notes`
  ADD CONSTRAINT `fk_warn_assessment` FOREIGN KEY (`assessment_id`) REFERENCES `wellness_assessments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_warn_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_warn_review` FOREIGN KEY (`review_id`) REFERENCES `wellness_assessment_reviews` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
