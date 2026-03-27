-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2026 at 08:26 AM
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
-- Database: `maritime_mers`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'FK → users.id',
  `action` varchar(255) NOT NULL,
  `table_name` varchar(60) DEFAULT NULL,
  `record_id` int(10) UNSIGNED DEFAULT NULL,
  `old_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_value`)),
  `new_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_value`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='System audit trail';

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_value`, `new_value`, `ip_address`, `created_at`) VALUES
(1, 1, 'LOGIN', 'users', 1, NULL, NULL, '127.0.0.1', '2024-09-01 08:00:00'),
(2, 1, 'ADD_STUDENT', 'students', 1, NULL, NULL, '127.0.0.1', '2024-09-01 08:05:00'),
(3, 1, 'ADD_STUDENT', 'students', 2, NULL, NULL, '127.0.0.1', '2024-09-01 08:10:00'),
(4, 1, 'ADD_STUDENT', 'students', 3, NULL, NULL, '127.0.0.1', '2024-09-01 08:15:00'),
(5, 1, 'ADD_STUDENT', 'students', 4, NULL, NULL, '127.0.0.1', '2024-09-01 08:20:00'),
(6, 1, 'ADD_STUDENT', 'students', 5, NULL, NULL, '127.0.0.1', '2024-09-01 08:25:00'),
(7, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 1, NULL, NULL, '127.0.0.1', '2024-09-02 09:00:00'),
(8, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 2, NULL, NULL, '127.0.0.1', '2024-09-02 09:05:00'),
(9, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 3, NULL, NULL, '127.0.0.1', '2024-09-02 09:10:00'),
(10, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 4, NULL, NULL, '127.0.0.1', '2024-09-03 09:00:00'),
(11, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 5, NULL, NULL, '127.0.0.1', '2024-09-04 09:00:00'),
(12, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 36, NULL, NULL, '127.0.0.1', '2024-08-28 10:00:00'),
(13, 2, 'LOGIN', 'users', 2, NULL, NULL, '127.0.0.1', '2024-09-10 09:00:00'),
(14, 2, 'REQUEST_CERTIFICATE', 'certificates', 1, NULL, NULL, '127.0.0.1', '2024-09-10 09:01:00'),
(15, 1, 'UPDATE_CERT_STATUS', 'certificates', 1, NULL, NULL, '127.0.0.1', '2024-09-11 14:30:00'),
(16, 7, 'LOGIN', 'users', 7, NULL, NULL, '127.0.0.1', '2024-08-15 10:00:00'),
(17, 7, 'REQUEST_CERTIFICATE', 'certificates', 2, NULL, NULL, '127.0.0.1', '2024-08-15 10:01:00'),
(18, 1, 'UPDATE_CERT_STATUS', 'certificates', 2, NULL, NULL, '127.0.0.1', '2024-08-16 11:00:00'),
(19, 1, 'UPLOAD_CERTIFICATE', 'certificates', 2, NULL, NULL, '127.0.0.1', '2024-08-16 11:05:00'),
(20, 10, 'LOGIN', 'users', 10, NULL, NULL, '127.0.0.1', '2024-07-10 08:44:00'),
(21, 10, 'REQUEST_CERTIFICATE', 'certificates', 3, NULL, NULL, '127.0.0.1', '2024-07-10 08:45:00'),
(22, 1, 'LOGOUT', 'users', 1, NULL, NULL, '127.0.0.1', '2024-09-11 17:00:00'),
(23, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 08:00:18'),
(24, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 08:10:12'),
(25, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 08:10:26'),
(26, 2, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 08:10:50'),
(27, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 08:10:57'),
(28, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 09:23:22'),
(29, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 14:04:40'),
(30, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 14:05:21'),
(31, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 14:18:06'),
(32, 2, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 14:19:04'),
(33, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 14:19:27'),
(34, 1, 'UPDATE_CERT_STATUS', 'certificates', 1, '{\"id\":1,\"student_id\":1,\"status\":\"Approved\",\"file_path\":null,\"receipt_path\":null,\"request_date\":\"2024-09-10 09:00:00\",\"approval_date\":\"2024-09-11 14:30:00\",\"approved_by\":1,\"remarks\":\"Certificate approved. Being prepared by the clinic office.\",\"student_name\":\"dela Cruz, Juan\",\"student_code\":\"2024-00001\",\"course\":\"BS Marine Transportation\",\"year_level\":1,\"contact_no\":\"09171234561\",\"student_email\":\"juan@maritime.edu\"}', '{\"status\":\"Rejected\",\"remarks\":\"Certificate approved. Being prepared by the clinic office.\"}', '::1', '2026-03-19 14:20:47'),
(35, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 14:20:50'),
(36, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 14:20:58'),
(37, 2, 'REQUEST_CERTIFICATE', 'certificates', 4, NULL, NULL, '::1', '2026-03-19 14:56:15'),
(38, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 15:28:48'),
(39, 2, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 15:32:09'),
(40, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 15:32:15'),
(41, 1, 'UPDATE_CERT_STATUS', 'certificates', 4, '{\"id\":4,\"student_id\":1,\"status\":\"Pending\",\"file_path\":null,\"receipt_path\":\"receipt_1_1773903375.png\",\"request_date\":\"2026-03-19 14:56:15\",\"approval_date\":null,\"approved_by\":null,\"remarks\":null,\"student_name\":\"dela Cruz, Juan\",\"student_code\":\"2024-00001\",\"course\":\"BS Marine Transportation\",\"year_level\":1,\"contact_no\":\"09171234561\",\"student_email\":\"juan@maritime.edu\"}', '{\"status\":\"Rejected\",\"remarks\":\"\"}', '::1', '2026-03-19 15:32:39'),
(42, 1, 'DELETE_MEDICAL_RECORD', 'medical_records', 2, NULL, NULL, '::1', '2026-03-19 15:33:08'),
(43, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 15:33:13'),
(44, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 15:33:24'),
(45, 2, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 15:35:38'),
(46, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 15:35:44'),
(47, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 16:00:34'),
(48, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 16:00:43'),
(49, 2, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 16:00:48'),
(50, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-19 16:02:34'),
(51, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 50, NULL, '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Mild Loss\",\"left_ear\":\"Mild Loss\",\"hearing_result\":\"Normal \\u2014 Right Ear\"}}', '::1', '2026-03-19 16:11:57'),
(52, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 51, NULL, '{\"student_id\":1,\"test_type\":\"Chest X-ray\",\"result\":\"Passed\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"lungs_findings\":\"Clear\",\"heart_findings\":\"Normal\",\"bones_findings\":\"Old healed fracture\",\"impression\":\"\"}}', '::1', '2026-03-19 16:12:13'),
(53, 1, 'ADD_MEDICAL_RECORD', 'medical_records', 52, NULL, '{\"student_id\":1,\"test_type\":\"Chest X-ray\",\"result\":\"Passed\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"lungs_findings\":\"Fibrotic changes\",\"heart_findings\":\"Cardiomegaly\",\"bones_findings\":\"Old healed fracture\",\"impression\":\"\"}}', '::1', '2026-03-19 16:12:25'),
(54, 1, 'UPDATE_EXISTING_MEDICAL_RECORD', 'medical_records', 4, '{\"id\":4,\"student_id\":1,\"test_type\":\"Hearing Test\",\"result\":\"Passed\",\"test_date\":\"2024-09-05\",\"remarks\":\"Bilateral hearing within acceptable maritime standard.\",\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\"}', '{\"student_id\":1,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Mild Loss\",\"hearing_result\":\"Normal \\u2014 Right Ear\"}}', '::1', '2026-03-19 16:26:59'),
(55, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}}', '::1', '2026-03-19 16:31:36'),
(56, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}}', '::1', '2026-03-19 16:31:45'),
(57, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}}', '::1', '2026-03-19 16:31:54'),
(58, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}}', '::1', '2026-03-19 16:32:03'),
(59, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":null}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}}', '::1', '2026-03-19 16:33:33'),
(60, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Normal\\\",\\\"hearing_result\\\":\\\"Normal Hearing Bilaterally\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}}', '::1', '2026-03-19 16:33:39'),
(61, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Normal\\\",\\\"hearing_result\\\":\\\"Normal Hearing Bilaterally\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}}', '::1', '2026-03-19 16:33:46'),
(62, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Normal\\\",\\\"hearing_result\\\":\\\"Normal Hearing Bilaterally\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}}', '::1', '2026-03-19 16:34:18'),
(63, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Normal\\\",\\\"hearing_result\\\":\\\"Normal Hearing Bilaterally\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal \\u2014 Right Ear\"}}', '::1', '2026-03-19 16:34:55'),
(64, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Normal\\\",\\\"hearing_result\\\":\\\"Normal \\\\u2014 Right Ear\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Mild Loss\",\"hearing_result\":\"Normal \\u2014 Right Ear\"}}', '::1', '2026-03-19 16:35:03'),
(65, 1, 'UPDATE_EXISTING_MEDICAL_RECORD', 'medical_records', 3, '{\"id\":3,\"student_id\":1,\"test_type\":\"Drug Test\",\"result\":\"Passed\",\"test_date\":\"2024-09-04\",\"remarks\":\"Negative for all regulated substances.\",\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":null}', '{\"student_id\":1,\"test_type\":\"Drug Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"thc_result\":\"Negative\",\"meth_result\":\"Negative\",\"amp_result\":\"Negative\",\"coc_result\":\"Negative\"}}', '::1', '2026-03-19 16:35:29'),
(66, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-19 16:36:02'),
(67, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-21 06:04:53'),
(68, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Mild Loss\\\",\\\"hearing_result\\\":\\\"Normal \\\\u2014 Right Ear\\\"}\",\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Passed\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Mild Loss\",\"hearing_result\":\"Normal \\u2014 Right Ear\"}}', '::1', '2026-03-21 06:07:14'),
(69, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Passed\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Mild Loss\\\",\\\"hearing_result\\\":\\\"Normal \\\\u2014 Right Ear\\\"}\",\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Passed\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}}', '::1', '2026-03-21 06:07:23'),
(70, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 41, '{\"id\":41,\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Passed\",\"test_date\":\"2024-07-02\",\"remarks\":\"All indices within normal limits.\",\"details\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\"}', '{\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Passed\",\"test_date\":\"2024-07-02\",\"remarks\":\"\",\"details\":{\"blood_type\":\"A+\"}}', '::1', '2026-03-21 06:24:43'),
(71, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 46, '{\"id\":46,\"student_id\":10,\"test_type\":\"Blood Test\",\"result\":\"Passed\",\"test_date\":\"2024-07-08\",\"remarks\":\"CBC within normal limits.\",\"details\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\"}', '{\"student_id\":10,\"test_type\":\"Chest X-ray\",\"result\":\"Passed\",\"test_date\":\"2024-07-08\",\"remarks\":\"\",\"details\":{\"lungs_findings\":\"With minimal infiltrates\",\"heart_findings\":\"Widened mediastinum\",\"bones_findings\":\"Old healed fracture\"}}', '::1', '2026-03-21 06:25:44'),
(72, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-21 07:15:59'),
(73, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-21 07:39:34'),
(74, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-21 08:08:13'),
(75, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-22 13:42:37'),
(76, 1, 'UPDATE_CERT_STATUS', 'certificates', 4, '{\"id\":4,\"student_id\":1,\"status\":\"Rejected\",\"file_path\":null,\"receipt_path\":\"receipt_1_1773903375.png\",\"request_date\":\"2026-03-19 14:56:15\",\"approval_date\":null,\"approved_by\":1,\"remarks\":\"\",\"student_name\":\"dela Cruz, Juan\",\"student_code\":\"2024-00001\",\"course\":\"BS Marine Transportation\",\"year_level\":1,\"contact_no\":\"09171234561\",\"student_email\":\"juan@maritime.edu\"}', '{\"status\":\"Pending\",\"remarks\":\"\"}', '::1', '2026-03-22 13:48:51'),
(77, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-22 13:48:56'),
(78, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-22 13:49:10'),
(79, 2, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-22 13:49:23'),
(80, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-22 13:49:38'),
(81, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Passed\",\"test_date\":\"2024-07-01\",\"remarks\":\"Excellent health status. Fit for sea.\",\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":null}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"\",\"hr\":\"\",\"rr\":\"\",\"o2_sat\":\"\",\"temperature\":\"\",\"weight\":\"\",\"height\":\"\",\"bmi\":\"\",\"visual_acuity_od\":\"\",\"visual_acuity_os\":\"\",\"color_vision\":\"\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:30:21'),
(82, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"\\\",\\\"hr\\\":\\\"\\\",\\\"rr\\\":\\\"\\\",\\\"o2_sat\\\":\\\"\\\",\\\"temperature\\\":\\\"\\\",\\\"weight\\\":\\\"\\\",\\\"height\\\":\\\"\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"\\\",\\\"visual_acuity_os\\\":\\\"\\\",\\\"color_vision\\\":\\\"\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"\",\"hr\":\"\",\"rr\":\"\",\"o2_sat\":\"\",\"temperature\":\"\",\"weight\":\"\",\"height\":\"\",\"bmi\":\"\",\"visual_acuity_od\":\"\",\"visual_acuity_os\":\"\",\"color_vision\":\"\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:30:38'),
(83, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 41, '{\"id\":41,\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Passed\",\"test_date\":\"2024-07-02\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"blood_type\\\":\\\"A+\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":\"\",\"details\":{\"blood_type\":\"A+\",\"hemoglobin\":\"\",\"hematocrit\":\"\",\"wbc\":\"\",\"platelet\":\"\",\"rbc\":\"\",\"fbs\":\"\",\"creatinine\":\"\",\"uric_acid\":\"\",\"cholesterol\":\"\",\"sgpt\":\"\",\"sgot\":\"\",\"hbsag\":\"\"}}', '::1', '2026-03-22 14:31:22'),
(84, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 41, '{\"id\":41,\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"blood_type\\\":\\\"A+\\\",\\\"hemoglobin\\\":\\\"\\\",\\\"hematocrit\\\":\\\"\\\",\\\"wbc\\\":\\\"\\\",\\\"platelet\\\":\\\"\\\",\\\"rbc\\\":\\\"\\\",\\\"fbs\\\":\\\"\\\",\\\"creatinine\\\":\\\"\\\",\\\"uric_acid\\\":\\\"\\\",\\\"cholesterol\\\":\\\"\\\",\\\"sgpt\\\":\\\"\\\",\\\"sgot\\\":\\\"\\\",\\\"hbsag\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":\"\",\"details\":{\"blood_type\":\"A+\",\"hemoglobin\":\"\",\"hematocrit\":\"\",\"wbc\":\"\",\"platelet\":\"\",\"rbc\":\"\",\"fbs\":\"\",\"creatinine\":\"\",\"uric_acid\":\"\",\"cholesterol\":\"\",\"sgpt\":\"\",\"sgot\":\"\",\"hbsag\":\"\"}}', '::1', '2026-03-22 14:31:32'),
(85, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"\\\",\\\"hr\\\":\\\"\\\",\\\"rr\\\":\\\"\\\",\\\"o2_sat\\\":\\\"\\\",\\\"temperature\\\":\\\"\\\",\\\"weight\\\":\\\"\\\",\\\"height\\\":\\\"\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"\\\",\\\"visual_acuity_os\\\":\\\"\\\",\\\"color_vision\\\":\\\"\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"\",\"hr\":\"\",\"rr\":\"\",\"o2_sat\":\"\",\"temperature\":\"\",\"weight\":\"\",\"height\":\"\",\"bmi\":\"\",\"visual_acuity_od\":\"\",\"visual_acuity_os\":\"\",\"color_vision\":\"\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:31:42'),
(86, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 41, '{\"id\":41,\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"blood_type\\\":\\\"A+\\\",\\\"hemoglobin\\\":\\\"\\\",\\\"hematocrit\\\":\\\"\\\",\\\"wbc\\\":\\\"\\\",\\\"platelet\\\":\\\"\\\",\\\"rbc\\\":\\\"\\\",\\\"fbs\\\":\\\"\\\",\\\"creatinine\\\":\\\"\\\",\\\"uric_acid\\\":\\\"\\\",\\\"cholesterol\\\":\\\"\\\",\\\"sgpt\\\":\\\"\\\",\\\"sgot\\\":\\\"\\\",\\\"hbsag\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":\"\",\"details\":{\"blood_type\":\"A+\",\"hemoglobin\":\"\",\"hematocrit\":\"\",\"wbc\":\"\",\"platelet\":\"\",\"rbc\":\"\",\"fbs\":\"\",\"creatinine\":\"\",\"uric_acid\":\"\",\"cholesterol\":\"\",\"sgpt\":\"\",\"sgot\":\"\",\"hbsag\":\"\"}}', '::1', '2026-03-22 14:31:50'),
(87, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 43, '{\"id\":43,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Passed\",\"test_date\":\"2024-07-04\",\"remarks\":\"No hearing deficit detected.\",\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":null}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-04\",\"remarks\":\"\",\"details\":{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}}', '::1', '2026-03-22 14:32:00'),
(88, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 42, '{\"id\":42,\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Passed\",\"test_date\":\"2024-07-03\",\"remarks\":\"Negative.\",\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":null}', '{\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-03\",\"remarks\":\"\",\"details\":{\"thc_result\":\"\",\"meth_result\":\"\",\"amp_result\":\"\",\"coc_result\":\"\"}}', '::1', '2026-03-22 14:32:08'),
(89, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Passed\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Normal\\\",\\\"hearing_result\\\":\\\"Normal Hearing Bilaterally\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}}', '::1', '2026-03-22 14:32:14'),
(90, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"\\\",\\\"hr\\\":\\\"\\\",\\\"rr\\\":\\\"\\\",\\\"o2_sat\\\":\\\"\\\",\\\"temperature\\\":\\\"\\\",\\\"weight\\\":\\\"\\\",\\\"height\\\":\\\"\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"\\\",\\\"visual_acuity_os\\\":\\\"\\\",\\\"color_vision\\\":\\\"\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"a\",\"hr\":\"a\",\"rr\":\"a\",\"o2_sat\":\"a\",\"temperature\":\"a\",\"weight\":\"a\",\"height\":\"aa\",\"bmi\":\"\",\"visual_acuity_od\":\"20\\/20\",\"visual_acuity_os\":\"20\\/20\",\"color_vision\":\"Normal\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:32:45'),
(91, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"a\\\",\\\"hr\\\":\\\"a\\\",\\\"rr\\\":\\\"a\\\",\\\"o2_sat\\\":\\\"a\\\",\\\"temperature\\\":\\\"a\\\",\\\"weight\\\":\\\"a\\\",\\\"height\\\":\\\"aa\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"20\\\\\\/20\\\",\\\"visual_acuity_os\\\":\\\"20\\\\\\/20\\\",\\\"color_vision\\\":\\\"Normal\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"a\",\"hr\":\"a\",\"rr\":\"a\",\"o2_sat\":\"a\",\"temperature\":\"a\",\"weight\":\"a\",\"height\":\"aa\",\"bmi\":\"\",\"visual_acuity_od\":\"20\\/20\",\"visual_acuity_os\":\"20\\/20\",\"color_vision\":\"Normal\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:33:23'),
(92, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 41, '{\"id\":41,\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"blood_type\\\":\\\"A+\\\",\\\"hemoglobin\\\":\\\"\\\",\\\"hematocrit\\\":\\\"\\\",\\\"wbc\\\":\\\"\\\",\\\"platelet\\\":\\\"\\\",\\\"rbc\\\":\\\"\\\",\\\"fbs\\\":\\\"\\\",\\\"creatinine\\\":\\\"\\\",\\\"uric_acid\\\":\\\"\\\",\\\"cholesterol\\\":\\\"\\\",\\\"sgpt\\\":\\\"\\\",\\\"sgot\\\":\\\"\\\",\\\"hbsag\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":\"\",\"details\":{\"blood_type\":\"A+\",\"hemoglobin\":\"\",\"hematocrit\":\"\",\"wbc\":\"\",\"platelet\":\"\",\"rbc\":\"\",\"fbs\":\"\",\"creatinine\":\"\",\"uric_acid\":\"\",\"cholesterol\":\"\",\"sgpt\":\"\",\"sgot\":\"\",\"hbsag\":\"\"}}', '::1', '2026-03-22 14:33:33'),
(93, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 42, '{\"id\":42,\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-03\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"thc_result\\\":\\\"\\\",\\\"meth_result\\\":\\\"\\\",\\\"amp_result\\\":\\\"\\\",\\\"coc_result\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-03\",\"remarks\":\"\",\"details\":{\"thc_result\":\"\",\"meth_result\":\"\",\"amp_result\":\"\",\"coc_result\":\"\"}}', '::1', '2026-03-22 14:33:39'),
(94, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 43, '{\"id\":43,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-04\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"right_ear\\\":\\\"\\\",\\\"left_ear\\\":\\\"\\\",\\\"hearing_result\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-04\",\"remarks\":\"\",\"details\":{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}}', '::1', '2026-03-22 14:33:44'),
(95, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 50, '{\"id\":50,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 16:11:57\",\"details\":\"{\\\"right_ear\\\":\\\"Normal\\\",\\\"left_ear\\\":\\\"Normal\\\",\\\"hearing_result\\\":\\\"Normal Hearing Bilaterally\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2026-03-19\",\"remarks\":\"\",\"details\":{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}}', '::1', '2026-03-22 14:33:51'),
(96, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 42, '{\"id\":42,\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-03\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"thc_result\\\":\\\"\\\",\\\"meth_result\\\":\\\"\\\",\\\"amp_result\\\":\\\"\\\",\\\"coc_result\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-03\",\"remarks\":\"\",\"details\":{\"thc_result\":\"\",\"meth_result\":\"\",\"amp_result\":\"\",\"coc_result\":\"Negative\"}}', '::1', '2026-03-22 14:34:05'),
(97, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"a\\\",\\\"hr\\\":\\\"a\\\",\\\"rr\\\":\\\"a\\\",\\\"o2_sat\\\":\\\"a\\\",\\\"temperature\\\":\\\"a\\\",\\\"weight\\\":\\\"a\\\",\\\"height\\\":\\\"aa\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"20\\\\\\/20\\\",\\\"visual_acuity_os\\\":\\\"20\\\\\\/20\\\",\\\"color_vision\\\":\\\"Normal\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"a\",\"hr\":\"a\",\"rr\":\"a\",\"o2_sat\":\"a\",\"temperature\":\"a\",\"weight\":\"a\",\"height\":\"aa\",\"bmi\":\"\",\"visual_acuity_od\":\"20\\/20\",\"visual_acuity_os\":\"20\\/20\",\"color_vision\":\"Normal\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:35:02'),
(98, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"a\\\",\\\"hr\\\":\\\"a\\\",\\\"rr\\\":\\\"a\\\",\\\"o2_sat\\\":\\\"a\\\",\\\"temperature\\\":\\\"a\\\",\\\"weight\\\":\\\"a\\\",\\\"height\\\":\\\"aa\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"20\\\\\\/20\\\",\\\"visual_acuity_os\\\":\\\"20\\\\\\/20\\\",\\\"color_vision\\\":\\\"Normal\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"a\",\"hr\":\"a\",\"rr\":\"a\",\"o2_sat\":\"a\",\"temperature\":\"a\",\"weight\":\"a\",\"height\":\"aa\",\"bmi\":\"\",\"visual_acuity_od\":\"20\\/20\",\"visual_acuity_os\":\"20\\/20\",\"color_vision\":\"Normal\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:35:53'),
(99, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"a\\\",\\\"hr\\\":\\\"a\\\",\\\"rr\\\":\\\"a\\\",\\\"o2_sat\\\":\\\"a\\\",\\\"temperature\\\":\\\"a\\\",\\\"weight\\\":\\\"a\\\",\\\"height\\\":\\\"aa\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"20\\\\\\/20\\\",\\\"visual_acuity_os\\\":\\\"20\\\\\\/20\\\",\\\"color_vision\\\":\\\"Normal\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"a\",\"hr\":\"a\",\"rr\":\"a\",\"o2_sat\":\"a\",\"temperature\":\"a\",\"weight\":\"a\",\"height\":\"aa\",\"bmi\":\"\",\"visual_acuity_od\":\"20\\/20\",\"visual_acuity_os\":\"20\\/20\",\"color_vision\":\"Normal\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:46:54'),
(100, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-22 14:51:17'),
(101, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 40, '{\"id\":40,\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Pending\",\"test_date\":\"2024-07-01\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"bp\\\":\\\"a\\\",\\\"hr\\\":\\\"a\\\",\\\"rr\\\":\\\"a\\\",\\\"o2_sat\\\":\\\"a\\\",\\\"temperature\\\":\\\"a\\\",\\\"weight\\\":\\\"a\\\",\\\"height\\\":\\\"aa\\\",\\\"bmi\\\":\\\"\\\",\\\"visual_acuity_od\\\":\\\"20\\\\\\/20\\\",\\\"visual_acuity_os\\\":\\\"20\\\\\\/20\\\",\\\"color_vision\\\":\\\"Normal\\\",\\\"subjective\\\":\\\"\\\",\\\"past_history\\\":[],\\\"past_history_others\\\":\\\"\\\",\\\"family_history\\\":[],\\\"family_history_others\\\":\\\"\\\",\\\"physical_exam\\\":[],\\\"physical_exam_others\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"General Check-up\",\"result\":\"Passed\",\"test_date\":\"2024-07-01\",\"remarks\":\"\",\"details\":{\"bp\":\"a\",\"hr\":\"a\",\"rr\":\"a\",\"o2_sat\":\"a\",\"temperature\":\"a\",\"weight\":\"a\",\"height\":\"aa\",\"bmi\":\"\",\"visual_acuity_od\":\"20\\/20\",\"visual_acuity_os\":\"20\\/20\",\"color_vision\":\"Normal\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}}', '::1', '2026-03-22 14:51:31'),
(102, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 43, '{\"id\":43,\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-04\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"right_ear\\\":\\\"\\\",\\\"left_ear\\\":\\\"\\\",\\\"hearing_result\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Hearing Test\",\"result\":\"Passed\",\"test_date\":\"2024-07-04\",\"remarks\":\"\",\"details\":{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}}', '::1', '2026-03-22 14:51:37'),
(103, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 42, '{\"id\":42,\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-03\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"thc_result\\\":\\\"\\\",\\\"meth_result\\\":\\\"\\\",\\\"amp_result\\\":\\\"\\\",\\\"coc_result\\\":\\\"Negative\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Drug Test\",\"result\":\"Failed\",\"test_date\":\"2024-07-03\",\"remarks\":\"\",\"details\":{\"thc_result\":\"\",\"meth_result\":\"\",\"amp_result\":\"\",\"coc_result\":\"Negative\"}}', '::1', '2026-03-22 14:51:43'),
(104, 2, 'LOGIN', NULL, NULL, NULL, NULL, '10.118.7.34', '2026-03-22 14:54:37'),
(105, 1, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-22 15:14:41'),
(106, 2, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-22 15:14:58'),
(107, 2, 'LOGOUT', NULL, NULL, NULL, NULL, '::1', '2026-03-22 15:15:50'),
(108, 1, 'LOGIN', NULL, NULL, NULL, NULL, '::1', '2026-03-22 15:21:15'),
(109, 1, 'IMPORT_STUDENTS count=5', 'students', NULL, NULL, NULL, '::1', '2026-03-22 15:21:41'),
(110, 1, 'IMPORT_STUDENTS count=0', 'students', NULL, NULL, NULL, '::1', '2026-03-22 15:23:03'),
(111, 1, 'IMPORT_STUDENTS count=0', 'students', NULL, NULL, NULL, '::1', '2026-03-22 15:23:10'),
(112, 1, 'EDIT_MEDICAL_RECORD', 'medical_records', 41, '{\"id\":41,\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Pending\",\"test_date\":\"2024-07-02\",\"remarks\":null,\"encoded_by\":1,\"created_at\":\"2026-03-19 07:54:24\",\"details\":\"{\\\"blood_type\\\":\\\"A+\\\",\\\"hemoglobin\\\":\\\"\\\",\\\"hematocrit\\\":\\\"\\\",\\\"wbc\\\":\\\"\\\",\\\"platelet\\\":\\\"\\\",\\\"rbc\\\":\\\"\\\",\\\"fbs\\\":\\\"\\\",\\\"creatinine\\\":\\\"\\\",\\\"uric_acid\\\":\\\"\\\",\\\"cholesterol\\\":\\\"\\\",\\\"sgpt\\\":\\\"\\\",\\\"sgot\\\":\\\"\\\",\\\"hbsag\\\":\\\"\\\"}\"}', '{\"student_id\":9,\"test_type\":\"Blood Test\",\"result\":\"Failed\",\"test_date\":\"2024-07-02\",\"remarks\":\"\",\"details\":{\"blood_type\":\"A+\",\"hemoglobin\":\"\",\"hematocrit\":\"\",\"wbc\":\"\",\"platelet\":\"\",\"rbc\":\"\",\"fbs\":\"\",\"creatinine\":\"\",\"uric_acid\":\"\",\"cholesterol\":\"\",\"sgpt\":\"\",\"sgot\":\"\",\"hbsag\":\"\"}}', '::1', '2026-03-22 15:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL COMMENT 'FK → students.id',
  `status` enum('Pending','Approved','Released','Rejected') NOT NULL DEFAULT 'Pending',
  `file_path` varchar(255) DEFAULT NULL COMMENT 'Filename in storage/uploads/certificates/',
  `receipt_path` varchar(255) DEFAULT NULL,
  `request_date` datetime NOT NULL DEFAULT current_timestamp(),
  `approval_date` datetime DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK → users.id (admin who processed)',
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Certificate request and approval workflow';

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `student_id`, `status`, `file_path`, `receipt_path`, `request_date`, `approval_date`, `approved_by`, `remarks`) VALUES
(1, 1, 'Rejected', NULL, NULL, '2024-09-10 09:00:00', NULL, 1, 'Certificate approved. Being prepared by the clinic office.'),
(2, 6, 'Released', 'cert_6_sample.pdf', NULL, '2024-08-15 10:00:00', '2024-08-16 11:00:00', 1, 'Certificate released. Valid for 1 year from date of issue.'),
(3, 9, 'Pending', NULL, NULL, '2024-07-10 08:45:00', NULL, NULL, NULL),
(4, 1, 'Pending', NULL, 'receipt_1_1773903375.png', '2026-03-19 14:56:15', NULL, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL COMMENT 'FK → students.id',
  `test_type` enum('General Check-up','Blood Test','Drug Test','Hearing Test','Chest X-ray') NOT NULL,
  `result` enum('Passed','Failed','Pending','Incomplete') NOT NULL DEFAULT 'Pending',
  `test_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Structured test fields: vitals, findings, drug results, etc.' CHECK (json_valid(`details`)),
  `encoded_by` int(10) UNSIGNED NOT NULL COMMENT 'FK → users.id (admin)',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Medical test results per student';

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`id`, `student_id`, `test_type`, `result`, `test_date`, `remarks`, `details`, `encoded_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'General Check-up', 'Passed', '2024-09-02', 'No abnormalities. BP: 120/80. Fit for sea duty.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(3, 1, 'Drug Test', 'Pending', '2026-03-19', NULL, '{\"thc_result\":\"Negative\",\"meth_result\":\"Negative\",\"amp_result\":\"Negative\",\"coc_result\":\"Negative\"}', 1, '2026-03-19 07:54:24', '2026-03-19 16:35:29'),
(4, 1, 'Hearing Test', 'Pending', '2026-03-19', NULL, NULL, 1, '2026-03-19 07:54:24', '2026-03-19 16:26:59'),
(5, 1, 'Chest X-ray', 'Passed', '2024-09-06', 'No pulmonary findings. Heart size normal.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(6, 2, 'General Check-up', 'Passed', '2024-09-02', 'Normal. Height: 160cm, Weight: 55kg.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(7, 2, 'Blood Test', 'Passed', '2024-09-03', 'Normal. Hemoglobin: 13.5 g/dL.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(8, 2, 'Drug Test', 'Passed', '2024-09-04', 'Negative.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(9, 2, 'Hearing Test', 'Pending', '2024-09-05', 'Awaiting ENT specialist review.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(10, 2, 'Chest X-ray', 'Pending', '2024-09-06', 'Scheduled for re-reading by radiologist.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(11, 3, 'General Check-up', 'Passed', '2024-09-09', 'Good overall health.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(12, 3, 'Blood Test', 'Passed', '2024-09-10', 'Within normal range.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(13, 3, 'Drug Test', 'Failed', '2024-09-11', 'Positive for metabolites. Re-test required in 30 days.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(14, 3, 'Hearing Test', 'Passed', '2024-09-12', 'Hearing acuity: excellent.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(15, 3, 'Chest X-ray', 'Passed', '2024-09-13', 'Clear. No opacity observed.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(16, 4, 'General Check-up', 'Passed', '2024-09-16', 'Normal findings.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(17, 4, 'Blood Test', 'Incomplete', '2024-09-17', 'Sample inadequate — needs re-collection.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(18, 4, 'Drug Test', 'Passed', '2024-09-16', 'Negative for all substances.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(19, 5, 'General Check-up', 'Passed', '2024-09-23', 'Fit for maritime training.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(20, 5, 'Blood Test', 'Pending', '2024-09-23', 'Sample sent to accredited laboratory.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(21, 5, 'Drug Test', 'Pending', '2024-09-23', 'Awaiting result.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(22, 5, 'Hearing Test', 'Pending', '2024-09-23', 'Appointment set next week.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(23, 5, 'Chest X-ray', 'Pending', '2024-09-23', 'Appointment set next week.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(24, 6, 'General Check-up', 'Passed', '2024-08-05', 'No findings. Vital signs stable.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(25, 6, 'Blood Test', 'Passed', '2024-08-06', 'All blood values normal.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(26, 6, 'Drug Test', 'Passed', '2024-08-07', 'Negative.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(27, 6, 'Hearing Test', 'Passed', '2024-08-08', 'Bilateral hearing intact.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(28, 6, 'Chest X-ray', 'Passed', '2024-08-09', 'Lungs clear. Heart size normal.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(29, 7, 'General Check-up', 'Passed', '2024-08-12', 'Normal findings.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(30, 7, 'Blood Test', 'Pending', '2024-08-12', 'Sample processing at lab.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(31, 7, 'Drug Test', 'Passed', '2024-08-13', 'Negative.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(32, 7, 'Hearing Test', 'Passed', '2024-08-13', 'Normal hearing bilaterally.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(33, 7, 'Chest X-ray', 'Pending', '2024-08-14', 'Appointment rescheduled by student.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(34, 8, 'General Check-up', 'Failed', '2024-08-19', 'Elevated BP: 145/95. Referred for treatment.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(35, 8, 'Blood Test', 'Passed', '2024-08-19', 'Normal CBC.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(36, 8, 'Drug Test', 'Passed', '2024-08-20', 'Negative.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(37, 8, 'Hearing Test', 'Pending', '2024-08-20', 'ENT referral issued.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(38, 8, 'Chest X-ray', 'Pending', '2024-08-21', 'Scheduled next week.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(39, 8, 'General Check-up', 'Passed', '2024-08-28', 'Re-check: BP now 122/82. Cleared for duty.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(40, 9, 'General Check-up', 'Passed', '2024-07-01', NULL, '{\"bp\":\"a\",\"hr\":\"a\",\"rr\":\"a\",\"o2_sat\":\"a\",\"temperature\":\"a\",\"weight\":\"a\",\"height\":\"aa\",\"bmi\":\"\",\"visual_acuity_od\":\"20\\/20\",\"visual_acuity_os\":\"20\\/20\",\"color_vision\":\"Normal\",\"subjective\":\"\",\"past_history\":[],\"past_history_others\":\"\",\"family_history\":[],\"family_history_others\":\"\",\"physical_exam\":[],\"physical_exam_others\":\"\"}', 1, '2026-03-19 07:54:24', '2026-03-22 14:51:31'),
(41, 9, 'Blood Test', 'Failed', '2024-07-02', NULL, '{\"blood_type\":\"A+\",\"hemoglobin\":\"\",\"hematocrit\":\"\",\"wbc\":\"\",\"platelet\":\"\",\"rbc\":\"\",\"fbs\":\"\",\"creatinine\":\"\",\"uric_acid\":\"\",\"cholesterol\":\"\",\"sgpt\":\"\",\"sgot\":\"\",\"hbsag\":\"\"}', 1, '2026-03-19 07:54:24', '2026-03-22 15:25:54'),
(42, 9, 'Drug Test', 'Failed', '2024-07-03', NULL, '{\"thc_result\":\"\",\"meth_result\":\"\",\"amp_result\":\"\",\"coc_result\":\"Negative\"}', 1, '2026-03-19 07:54:24', '2026-03-22 14:51:43'),
(43, 9, 'Hearing Test', 'Passed', '2024-07-04', NULL, '{\"right_ear\":\"\",\"left_ear\":\"\",\"hearing_result\":\"\"}', 1, '2026-03-19 07:54:24', '2026-03-22 14:51:37'),
(44, 9, 'Chest X-ray', 'Passed', '2024-07-05', 'Clear bilateral lung fields. No lesions.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(45, 10, 'General Check-up', 'Passed', '2024-07-08', 'Normal. Fit for maritime training.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(46, 10, 'Chest X-ray', 'Passed', '2024-07-08', NULL, '{\"lungs_findings\":\"With minimal infiltrates\",\"heart_findings\":\"Widened mediastinum\",\"bones_findings\":\"Old healed fracture\"}', 1, '2026-03-19 07:54:24', '2026-03-21 06:25:44'),
(47, 10, 'Drug Test', 'Pending', '2024-07-09', 'Awaiting result from accredited laboratory.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(48, 10, 'Hearing Test', 'Pending', '2024-07-09', 'Scheduled for next available slot.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(49, 10, 'Chest X-ray', 'Pending', '2024-07-10', 'Appointment set.', NULL, 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(50, 9, 'Hearing Test', 'Pending', '2026-03-19', NULL, '{\"right_ear\":\"Normal\",\"left_ear\":\"Normal\",\"hearing_result\":\"Normal Hearing Bilaterally\"}', 1, '2026-03-19 16:11:57', '2026-03-22 14:32:14'),
(51, 1, 'Chest X-ray', 'Passed', '2026-03-19', NULL, NULL, 1, '2026-03-19 16:12:13', '2026-03-19 16:12:13'),
(52, 1, 'Chest X-ray', 'Passed', '2026-03-19', NULL, NULL, 1, '2026-03-19 16:12:25', '2026-03-19 16:12:25');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_code` varchar(30) NOT NULL COMMENT 'e.g. 2024-00001',
  `user_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'FK → users.id (login account)',
  `last_name` varchar(80) NOT NULL,
  `first_name` varchar(80) NOT NULL,
  `middle_name` varchar(80) DEFAULT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `birthdate` date NOT NULL,
  `address` text DEFAULT NULL,
  `contact_no` varchar(25) DEFAULT NULL,
  `course` varchar(120) NOT NULL,
  `year_level` tinyint(4) NOT NULL DEFAULT 1,
  `section` varchar(20) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Student personal and academic records';

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_code`, `user_id`, `last_name`, `first_name`, `middle_name`, `gender`, `birthdate`, `address`, `contact_no`, `course`, `year_level`, `section`, `email`, `photo`, `created_at`, `updated_at`) VALUES
(1, '2024-00001', 2, 'dela Cruz', 'Juan', 'Reyes', 'Male', '2002-05-14', '123 Rizal St., Manila', '09171234561', 'BS Marine Transportation', 1, 'A', 'juan@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(2, '2024-00002', 3, 'Santos', 'Maria', 'Luna', 'Female', '2003-08-20', '456 Mabini Ave., Quezon City', '09171234562', 'BS Marine Engineering', 1, 'B', 'maria@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(3, '2024-00003', 4, 'Reyes', 'Pedro', 'Gomez', 'Male', '2002-11-03', '789 Bonifacio Blvd., Cavite', '09171234563', 'BS Marine Transportation', 1, 'A', 'pedro@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(4, '2024-00004', 5, 'Lim', 'Ana', 'Tan', 'Female', '2003-03-17', '321 Aguinaldo Rd., Batangas', '09171234564', 'BS Naval Architecture and Marine Engineering', 1, 'C', 'ana@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(5, '2024-00005', 6, 'Mendoza', 'Carlos', 'Bautista', 'Male', '2002-07-22', '654 Del Pilar St., Laguna', '09171234565', 'BS Maritime Administration', 1, 'B', 'carlos@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(6, '2023-00001', 7, 'Villanueva', 'Rose', 'Flores', 'Female', '2001-04-10', '11 Katipunan Ave., Makati', '09171234566', 'BS Marine Transportation', 2, 'A', 'rose@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(7, '2023-00002', 8, 'Torres', 'Miguel', 'Herrera', 'Male', '2001-09-25', '22 Shaw Blvd., Mandaluyong', '09171234567', 'BS Marine Engineering', 2, 'A', 'miguel@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(8, '2023-00003', 9, 'Garcia', 'Lea', 'Navarro', 'Female', '2002-01-08', '33 EDSA, Pasay', '09171234568', 'BS Marine Transportation', 2, 'B', 'lea@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(9, '2022-00001', 10, 'Aquino', 'Ramon', 'Cruz', 'Male', '2000-06-30', '44 Ortigas Ave., Pasig', '09171234569', 'BS Marine Engineering', 3, 'A', 'ramon@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(10, '2022-00002', 11, 'Cruz', 'Sofia', 'dela Rosa', 'Female', '2000-12-15', '55 Commonwealth Ave., Quezon City', '09171234570', 'BS Marine Transportation', 3, 'A', 'sofia@maritime.edu', NULL, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(11, '00023451', 12, 'Dela Cruz', 'Juan', 'Santos', 'Male', '2003-05-15', NULL, '09171234567', 'BS Marine Transportation', 1, 'A', 'juan.delacruz@maritime.edu', NULL, '2026-03-22 15:21:38', '2026-03-22 15:21:38'),
(12, '00000002', 13, 'Reyes', 'Maria', 'Garcia', 'Female', '2004-02-20', NULL, '09182345678', 'BS Marine Engineering', 2, 'B', 'maria.reyes@maritime.edu', NULL, '2026-03-22 15:21:38', '2026-03-22 15:21:38'),
(13, '00000003', 14, 'Santos', 'Carlo', 'Bautista', 'Male', '2003-11-08', NULL, '09193456789', 'BS Marine Transportation', 3, 'A', 'carlo.santos@maritime.edu', NULL, '2026-03-22 15:21:39', '2026-03-22 15:21:39'),
(14, '00000004', 15, 'Garcia', 'Ana', 'Lopez', 'Female', '2004-07-30', NULL, '09204567890', 'BS Marine Engineering', 1, 'C', 'ana.garcia@maritime.edu', NULL, '2026-03-22 15:21:40', '2026-03-22 15:21:40'),
(15, '00000005', 16, 'Mendoza', 'Luis', 'Ramos', 'Male', '2002-09-12', NULL, '09215678901', 'BS Marine Transportation', 4, 'B', 'luis.mendoza@maritime.edu', NULL, '2026-03-22 15:21:41', '2026-03-22 15:21:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` varchar(30) DEFAULT NULL COMMENT 'Mirrors students.student_code. NULL for admin.',
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'bcrypt hash — PHP PASSWORD_BCRYPT cost=12',
  `role` enum('admin','student') NOT NULL DEFAULT 'student',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = active, 0 = deactivated',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Login accounts for Admin and Student users';

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `student_id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'System Administrator', 'admin@maritime.edu', '$2y$12$3M1kBakni36z.un345Tkyu0oRsRnjaT78dESeG4XZtEuPVZ4lIyOG', 'admin', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(2, '2024-00001', 'Juan dela Cruz', 'juan@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(3, '2024-00002', 'Maria Santos', 'maria@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(4, '2024-00003', 'Pedro Reyes', 'pedro@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(5, '2024-00004', 'Ana Lim', 'ana@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(6, '2024-00005', 'Carlos Mendoza', 'carlos@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(7, '2023-00001', 'Rose Villanueva', 'rose@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(8, '2023-00002', 'Miguel Torres', 'miguel@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(9, '2023-00003', 'Lea Garcia', 'lea@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(10, '2022-00001', 'Ramon Aquino', 'ramon@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(11, '2022-00002', 'Sofia Cruz', 'sofia@maritime.edu', '$2y$12$7mdDFjIl4jOOtsn7uACAC.3/3BVO6lLnL3S3NoFVdKFvFNqf5ULkS', 'student', 1, '2026-03-19 07:54:24', '2026-03-19 07:54:24'),
(12, '00023451', 'Juan Dela Cruz', 'juan.delacruz@maritime.edu', '$2y$12$.zOq1S9PBygR/4XNl2003u3qrn/5YiS6fE2/EXt3FX2GjtldcqW4G', 'student', 1, '2026-03-22 15:21:38', '2026-03-22 15:21:38'),
(13, '00000002', 'Maria Reyes', 'maria.reyes@maritime.edu', '$2y$12$enJMAd5eKFdTYwTMjVS8JuzvnIbNxJQRFBQyf3ZE.L3kMtHo2iswe', 'student', 1, '2026-03-22 15:21:38', '2026-03-22 15:21:38'),
(14, '00000003', 'Carlo Santos', 'carlo.santos@maritime.edu', '$2y$12$4Je8Lic2F6hoBLTby4fWWOlAUYZ.r0BCQ.JX7kxyFT.FPCYGf2FJe', 'student', 1, '2026-03-22 15:21:39', '2026-03-22 15:21:39'),
(15, '00000004', 'Ana Garcia', 'ana.garcia@maritime.edu', '$2y$12$RSCYyVq86aJMG4wGXSwWS.PbJBBfSup5GBNR/YhfOGX0.sUbwzC7G', 'student', 1, '2026-03-22 15:21:40', '2026-03-22 15:21:40'),
(16, '00000005', 'Luis Mendoza', 'luis.mendoza@maritime.edu', '$2y$12$x/7HPkD4MOEvWvmDAFFsoeg4WMKlbn/ctXQTriy3OaBSQB/Tw9XaS', 'student', 1, '2026-03-22 15:21:41', '2026-03-22 15:21:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_user` (`user_id`),
  ADD KEY `idx_log_action` (`action`),
  ADD KEY `idx_log_created` (`created_at`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_certs_student` (`student_id`),
  ADD KEY `idx_certs_status` (`status`),
  ADD KEY `fk_certs_approver` (`approved_by`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mr_student` (`student_id`),
  ADD KEY `idx_mr_testtype` (`test_type`),
  ADD KEY `idx_mr_result` (`result`),
  ADD KEY `idx_mr_date` (`test_date`),
  ADD KEY `fk_mr_encoder` (`encoded_by`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_students_code` (`student_code`),
  ADD KEY `idx_students_userid` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_studentid` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_certs_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_certs_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `fk_mr_encoder` FOREIGN KEY (`encoded_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
