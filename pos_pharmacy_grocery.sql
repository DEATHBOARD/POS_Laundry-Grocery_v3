-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 23, 2026 at 07:13 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `database`
--
CREATE DATABASE IF NOT EXISTS `database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `database`;
--
-- Database: `db`
--
CREATE DATABASE IF NOT EXISTS `db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db`;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--
-- Error reading structure for table db.notifications: #1932 - Table 'db.notifications' doesn't exist in engine
-- Error reading data for table db.notifications: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `db`.`notifications`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--
-- Error reading structure for table db.tasks: #1932 - Table 'db.tasks' doesn't exist in engine
-- Error reading data for table db.tasks: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `db`.`tasks`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table db.users: #1932 - Table 'db.users' doesn't exist in engine
-- Error reading data for table db.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `db`.`users`' at line 1
--
-- Database: `house_rental_db`
--
CREATE DATABASE IF NOT EXISTS `house_rental_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `house_rental_db`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--
-- Error reading structure for table house_rental_db.categories: #1932 - Table 'house_rental_db.categories' doesn't exist in engine
-- Error reading data for table house_rental_db.categories: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db`.`categories`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `electric_bills`
--
-- Error reading structure for table house_rental_db.electric_bills: #1932 - Table 'house_rental_db.electric_bills' doesn't exist in engine
-- Error reading data for table house_rental_db.electric_bills: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db`.`electric_bills`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `houses`
--
-- Error reading structure for table house_rental_db.houses: #1932 - Table 'house_rental_db.houses' doesn't exist in engine
-- Error reading data for table house_rental_db.houses: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db`.`houses`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--
-- Error reading structure for table house_rental_db.payments: #1932 - Table 'house_rental_db.payments' doesn't exist in engine
-- Error reading data for table house_rental_db.payments: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db`.`payments`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--
-- Error reading structure for table house_rental_db.system_settings: #1932 - Table 'house_rental_db.system_settings' doesn't exist in engine
-- Error reading data for table house_rental_db.system_settings: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db`.`system_settings`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--
-- Error reading structure for table house_rental_db.tenants: #1932 - Table 'house_rental_db.tenants' doesn't exist in engine
-- Error reading data for table house_rental_db.tenants: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db`.`tenants`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table house_rental_db.users: #1932 - Table 'house_rental_db.users' doesn't exist in engine
-- Error reading data for table house_rental_db.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db`.`users`' at line 1
--
-- Database: `house_rental_db.sql`
--
CREATE DATABASE IF NOT EXISTS `house_rental_db.sql` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `house_rental_db.sql`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--
-- Error reading structure for table house_rental_db.sql.categories: #1932 - Table 'house_rental_db.sql.categories' doesn't exist in engine
-- Error reading data for table house_rental_db.sql.categories: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db.sql`.`categories`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `houses`
--
-- Error reading structure for table house_rental_db.sql.houses: #1932 - Table 'house_rental_db.sql.houses' doesn't exist in engine
-- Error reading data for table house_rental_db.sql.houses: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db.sql`.`houses`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--
-- Error reading structure for table house_rental_db.sql.payments: #1932 - Table 'house_rental_db.sql.payments' doesn't exist in engine
-- Error reading data for table house_rental_db.sql.payments: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db.sql`.`payments`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--
-- Error reading structure for table house_rental_db.sql.system_settings: #1932 - Table 'house_rental_db.sql.system_settings' doesn't exist in engine
-- Error reading data for table house_rental_db.sql.system_settings: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db.sql`.`system_settings`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--
-- Error reading structure for table house_rental_db.sql.tenants: #1932 - Table 'house_rental_db.sql.tenants' doesn't exist in engine
-- Error reading data for table house_rental_db.sql.tenants: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db.sql`.`tenants`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table house_rental_db.sql.users: #1932 - Table 'house_rental_db.sql.users' doesn't exist in engine
-- Error reading data for table house_rental_db.sql.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `house_rental_db.sql`.`users`' at line 1
--
-- Database: `laundry_booking`
--
CREATE DATABASE IF NOT EXISTS `laundry_booking` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `laundry_booking`;

-- --------------------------------------------------------

--
-- Table structure for table `app_settings`
--

CREATE TABLE `app_settings` (
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_settings`
--

INSERT INTO `app_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES
('bank_account_name', '', '2026-07-06 02:06:28'),
('bank_account_number', '', '2026-07-06 02:06:28'),
('bank_name', '', '2026-07-06 02:06:28'),
('business_address', 'Ayala Zone 1 Z.C', '2026-07-12 16:24:02'),
('business_contact', '09552274155', '2026-07-12 16:24:02'),
('business_email', 'macahisalvin20@gmail.com', '2026-07-12 16:24:02'),
('business_name', 'A4-mac Laundry Fresh', '2026-07-12 16:24:02'),
('currency_label', 'PHP', '2026-07-12 16:24:02'),
('gcash_name', '', '2026-07-06 02:06:28'),
('gcash_number', '', '2026-07-06 02:06:28'),
('maya_name', '', '2026-07-06 02:06:28'),
('maya_number', '', '2026-07-06 02:06:28'),
('online_payment_account_name', '', '2026-07-06 02:05:59'),
('online_payment_account_number', '', '2026-07-06 02:05:59'),
('online_payment_enabled', '1', '2026-07-06 01:44:43'),
('online_payment_instructions', 'Send the payment screenshot or transaction ID after paying.', '2026-07-06 01:44:43'),
('online_payment_provider', '09552274155', '2026-07-06 02:06:28'),
('online_payment_qr_image', 'uploads/payment_qr/owner-payment-20260706041307-2843fd99.jpg', '2026-07-06 02:13:07'),
('online_payment_qr_payload', '', '2026-07-06 02:05:59'),
('payment_owner_name', 'Alvin F Macahis', '2026-07-06 01:44:43'),
('qrph_mcc', '', '2026-07-06 02:00:44'),
('qrph_merchant_city', '', '2026-07-06 02:00:44'),
('qrph_merchant_id', '', '2026-07-06 02:00:44'),
('receipt_footer', 'Thank you for choosing our laundry service.', '2026-07-12 16:24:02'),
('sms_done_message', 'Your laundry is ready for pickup. Thank you.', '2026-07-12 16:24:02'),
('sms_notifications_enabled', '1', '2026-07-12 16:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `time_in` time DEFAULT NULL,
  `time_out` time DEFAULT NULL,
  `status` enum('Present','Absent','Late','Leave') NOT NULL DEFAULT 'Present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `backups`
--

CREATE TABLE `backups` (
  `id` int(11) NOT NULL,
  `backup_name` varchar(160) NOT NULL,
  `backup_type` enum('Automatic','Manual') NOT NULL DEFAULT 'Manual',
  `file_path` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(120) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `manager` varchar(120) DEFAULT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`, `address`, `phone`, `manager`, `status`) VALUES
(1, 'A4-mac Laundry Fresh', 'Country Homes', '09555888744', 'Arlyn Macahis', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `customer_type` enum('Walk-in','Member') NOT NULL DEFAULT 'Walk-in',
  `fullname` varchar(120) NOT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `loyalty_points` int(11) NOT NULL DEFAULT 0,
  `rfid_card` varchar(60) DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_type`, `fullname`, `contact_number`, `email`, `address`, `loyalty_points`, `rfid_card`, `balance`, `status`, `created_at`) VALUES
(1, 'Walk-in', 'Andrie Merrick M Macahis', '09552274155', 'macahisalvin20@gmail.com', 'Ayala Zone 1 Z.C', 1, '12', 21.00, 'Active', '2026-07-03 04:48:58'),
(7, 'Member', 'Alvin F Macahis', '09552274155', 'macahisalvin20@gmail.com', 'Ayala Zone 1 Z.C', 0, '', 0.00, 'Active', '2026-07-07 02:26:15'),
(8, 'Member', 'arlynmac', '09552274155', 'ma@gamial.com', 'Lapaz, Zamboanga City', 0, NULL, 0.00, 'Active', '2026-07-08 03:32:40'),
(10, 'Member', 'Alfredo Maguate', '021254465', 'Alfredo@gamial.com', 'Lapaz, Zamboanga City', 0, NULL, 0.00, 'Active', '2026-07-12 22:44:36');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(120) NOT NULL,
  `position` varchar(80) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `schedule` varchar(120) DEFAULT NULL,
  `daily_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `expense_date` date NOT NULL,
  `category` enum('Water','Electricity','LPG','Rent','Internet','Salary','Repairs','Supplies','Other') NOT NULL DEFAULT 'Other',
  `description` varchar(180) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_items`
--

CREATE TABLE `inventory_items` (
  `id` int(11) NOT NULL,
  `item_name` varchar(120) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit` varchar(30) NOT NULL DEFAULT 'pcs',
  `low_stock_level` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('In Stock','Low Stock','Out of Stock') NOT NULL DEFAULT 'In Stock',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_usage`
--

CREATE TABLE `inventory_usage` (
  `id` int(11) NOT NULL,
  `inventory_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `recorded_by` int(11) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reversed_at` datetime DEFAULT NULL,
  `reversed_by` int(11) DEFAULT NULL,
  `reverse_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `laundry_orders`
--

CREATE TABLE `laundry_orders` (
  `id` int(11) NOT NULL,
  `or_number` varchar(40) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `customer_name` varchar(120) NOT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `date_received` datetime NOT NULL,
  `expected_release` datetime DEFAULT NULL,
  `priority` enum('Regular','Express') NOT NULL DEFAULT 'Regular',
  `services` text NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('Request Submitted','Approved / Confirmed','For Pickup','Received at Laundry Shop','Payment Confirmed','Washing','Washing Completed','Drying','Drying Completed','Folding and Packaging','Ready for Pickup','For Delivery','Completed') NOT NULL DEFAULT 'Request Submitted',
  `approval_status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Approved',
  `clothes_weight_kg` decimal(10,2) DEFAULT NULL,
  `minimum_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `final_amount` decimal(10,2) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid',
  `qr_code` varchar(120) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `laundry_orders`
--

INSERT INTO `laundry_orders` (`id`, `or_number`, `customer_id`, `customer_name`, `contact_number`, `date_received`, `expected_release`, `priority`, `services`, `special_instructions`, `remarks`, `status`, `approval_status`, `clothes_weight_kg`, `minimum_amount`, `final_amount`, `approved_by`, `approved_at`, `total_amount`, `amount_paid`, `payment_status`, `qr_code`, `created_by`, `created_at`) VALUES
(60, 'ORS-20260715024111-7-474', NULL, 'Alfredo Maguate', '021254465', '2026-07-15 02:41:11', '2026-07-14 00:00:00', 'Regular', 'Wash & Dry', '', 'Online Request Service. Items: 1. Payment Method: Cash', 'Payment Confirmed', 'Approved', 8.00, 300.00, 2400.00, 1, '2026-07-14 17:41:16', 2400.00, 2400.00, 'Paid', 'ORS-20260715024111-7-474', 7, '2026-07-15 00:41:11');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `action` varchar(30) NOT NULL,
  `ip_address` varchar(60) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `machines`
--

CREATE TABLE `machines` (
  `id` int(11) NOT NULL,
  `machine_id` varchar(30) NOT NULL,
  `esp_device_id` varchar(60) DEFAULT NULL,
  `api_token` varchar(120) DEFAULT NULL,
  `machine_type` enum('Washer','Dryer','Combo','Other') NOT NULL DEFAULT 'Washer',
  `capacity` varchar(40) NOT NULL,
  `status` enum('Available','Reserved','In Use','Completed','Under Maintenance') NOT NULL DEFAULT 'Available',
  `relay_command` enum('off','on') NOT NULL DEFAULT 'off',
  `relay_state` enum('off','on') NOT NULL DEFAULT 'off',
  `current_amps` decimal(10,2) NOT NULL DEFAULT 0.00,
  `current_threshold_amps` decimal(10,2) NOT NULL DEFAULT 0.50,
  `is_running` tinyint(1) NOT NULL DEFAULT 0,
  `authorized_until` datetime DEFAULT NULL,
  `active_session_id` int(11) DEFAULT NULL,
  `last_seen` datetime DEFAULT NULL,
  `last_unauthorized_alert_at` datetime DEFAULT NULL,
  `branch` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machines`
--

INSERT INTO `machines` (`id`, `machine_id`, `esp_device_id`, `api_token`, `machine_type`, `capacity`, `status`, `relay_command`, `relay_state`, `current_amps`, `current_threshold_amps`, `is_running`, `authorized_until`, `active_session_id`, `last_seen`, `last_unauthorized_alert_at`, `branch`, `notes`, `created_at`) VALUES
(1, 'Washer 1', NULL, NULL, 'Washer', '15kg', '', 'off', 'off', 0.00, 0.50, 0, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-03 04:48:25'),
(2, 'Washer 2', NULL, NULL, 'Washer', '15kg', 'Reserved', 'off', 'off', 0.00, 0.50, 0, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-03 04:48:25'),
(3, 'Dryer 1', NULL, NULL, 'Dryer', '15kg', 'Available', 'off', 'off', 0.00, 0.50, 0, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-03 04:48:25'),
(4, 'Dryer 2', NULL, NULL, 'Dryer', '15kg', 'Available', 'off', 'off', 0.00, 0.50, 0, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-03 04:48:25');

-- --------------------------------------------------------

--
-- Table structure for table `machine_activation_codes`
--

CREATE TABLE `machine_activation_codes` (
  `id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `cycle_type` enum('Washer','Dryer') NOT NULL,
  `code_value` varchar(80) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `used_by` int(11) DEFAULT NULL,
  `machine_id` int(11) DEFAULT NULL,
  `session_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machine_activation_codes`
--

INSERT INTO `machine_activation_codes` (`id`, `payment_id`, `order_id`, `cycle_type`, `code_value`, `expires_at`, `used_at`, `used_by`, `machine_id`, `session_id`, `created_at`) VALUES
(6, 11, 60, 'Washer', 'MC-FC1BA3E2B309', '2026-07-21 17:42:10', NULL, NULL, NULL, NULL, '2026-07-15 00:42:10');

-- --------------------------------------------------------

--
-- Table structure for table `machine_assignments`
--

CREATE TABLE `machine_assignments` (
  `id` int(11) NOT NULL,
  `machine_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `assigned_staff_id` int(11) NOT NULL,
  `assigned_at` datetime NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `expected_finish_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  `status` enum('Reserved','Running','Completed','Cancelled') NOT NULL DEFAULT 'Reserved',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `machine_events`
--

CREATE TABLE `machine_events` (
  `id` int(11) NOT NULL,
  `machine_id` int(11) NOT NULL,
  `session_id` int(11) DEFAULT NULL,
  `event_type` varchar(40) NOT NULL,
  `relay_state` varchar(10) DEFAULT NULL,
  `current_amps` decimal(10,2) NOT NULL DEFAULT 0.00,
  `message` varchar(180) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `machine_queue`
--

CREATE TABLE `machine_queue` (
  `id` int(11) NOT NULL,
  `machine_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `customer_name` varchar(120) NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `estimated_done_at` datetime DEFAULT NULL,
  `remaining_minutes` int(11) NOT NULL DEFAULT 0,
  `status` enum('Waiting','Running','Done','Cancelled') NOT NULL DEFAULT 'Waiting'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machine_queue`
--

INSERT INTO `machine_queue` (`id`, `machine_id`, `order_id`, `customer_name`, `started_at`, `estimated_done_at`, `remaining_minutes`, `status`) VALUES
(1, 1, 60, 'Alfredo Maguate', '2026-07-15 03:20:18', '2026-07-15 04:05:18', 45, 'Running');

-- --------------------------------------------------------

--
-- Table structure for table `machine_sessions`
--

CREATE TABLE `machine_sessions` (
  `id` int(11) NOT NULL,
  `machine_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `activated_by` int(11) DEFAULT NULL,
  `activation_reason` varchar(255) DEFAULT NULL,
  `activation_type` enum('Transaction','Manual') NOT NULL DEFAULT 'Transaction',
  `customer_name` varchar(120) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `authorized_seconds` int(11) NOT NULL DEFAULT 1800,
  `authorized_at` datetime NOT NULL,
  `authorized_until` datetime NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `ended_at` datetime DEFAULT NULL,
  `runtime_seconds` int(11) NOT NULL DEFAULT 0,
  `current_peak_amps` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Authorized','Running','Completed','Cancelled','Expired') NOT NULL DEFAULT 'Authorized',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_records`
--

CREATE TABLE `maintenance_records` (
  `id` int(11) NOT NULL,
  `machine_id` int(11) DEFAULT NULL,
  `schedule_date` date NOT NULL,
  `issue` varchar(180) NOT NULL,
  `parts_replaced` varchar(180) DEFAULT NULL,
  `warranty` varchar(120) DEFAULT NULL,
  `repair_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Scheduled','In Progress','Completed') NOT NULL DEFAULT 'Scheduled',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `recipient` varchar(120) NOT NULL,
  `channel` enum('SMS','Email','System') NOT NULL DEFAULT 'System',
  `subject` varchar(160) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Pending','Sent','Failed') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `recipient`, `channel`, `subject`, `message`, `status`, `created_at`) VALUES
(276, 'Admin', 'System', 'New order #60', 'Alfredo Maguate created an online request service for Wash & Dry, 1 item(s), total PHP 300.00, expected release 2026-07-14.', 'Sent', '2026-07-15 00:41:11'),
(277, 'Customer:7', 'System', 'Order #60 status updated', 'Your order #60 status is now request approved.', 'Sent', '2026-07-15 00:41:16'),
(278, 'Customer:7', 'System', 'Order #60 status updated', 'Your order #60 status is now For Pickup. Pickup date: Jul 14, 2026 12:00 AM.', 'Sent', '2026-07-15 00:41:21'),
(279, 'Customer:7', 'System', 'Order #60 status updated', 'Your order #60 status is now Received at Laundry Shop.', 'Sent', '2026-07-15 00:41:33'),
(280, 'Customer:7', 'System', 'Order #60 status updated', 'Your order #60 status is now Received at Laundry Shop.', 'Sent', '2026-07-15 00:41:50');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `request_ip` varchar(60) DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`id`, `user_id`, `token_hash`, `request_ip`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 1, '599269efcf80db6155184a01e989a8ecdf587c573e1091e31a4f0e8d8b34c592', '192.168.1.150', '2026-07-12 15:17:42', '2026-07-12 14:48:13', '2026-07-12 21:47:42'),
(2, 1, '49a3b4d7cd6cc2a9641a0f5a3b3ed549156249f2826c672400b668a9e40b9655', '192.168.1.150', '2026-07-12 15:18:13', '2026-07-12 14:48:57', '2026-07-12 21:48:13'),
(3, 1, '9c109c2f4cc8168bbe012b1d765c6f0182efd1dd32e475b657aaf296e1585466', '192.168.1.150', '2026-07-12 15:18:57', NULL, '2026-07-12 21:48:57');

-- --------------------------------------------------------

--
-- Table structure for table `pos_payments`
--

CREATE TABLE `pos_payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_method` enum('Cash','GCash','Maya','Credit Card','Online Payment','Split Payment') NOT NULL DEFAULT 'Cash',
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_type` enum('None','Senior','PWD','Promo','Membership') NOT NULL DEFAULT 'None',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `receipt_number` varchar(50) DEFAULT NULL,
  `payment_reference` varchar(120) DEFAULT NULL,
  `paid_by` varchar(120) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `voided_at` datetime DEFAULT NULL,
  `voided_by` int(11) DEFAULT NULL,
  `void_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pos_payments`
--

INSERT INTO `pos_payments` (`id`, `order_id`, `payment_method`, `amount`, `discount_type`, `discount_amount`, `receipt_number`, `payment_reference`, `paid_by`, `created_by`, `created_at`, `voided_at`, `voided_by`, `void_reason`) VALUES
(11, 60, 'Cash', 2400.00, 'None', 0.00, 'RCPT-20260715-024210', '', 'Alfredo Maguate', 1, '2026-07-15 00:42:10', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `po_number` varchar(50) NOT NULL,
  `total_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Ordered','Received','Cancelled') NOT NULL DEFAULT 'Ordered',
  `ordered_at` date NOT NULL,
  `received_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quality_control_releases`
--

CREATE TABLE `quality_control_releases` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `items_bags_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `cleanliness_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `dryness_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `after_wash_photo` varchar(255) NOT NULL,
  `claim_qr_code` varchar(120) NOT NULL,
  `balance_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `released_by` int(11) NOT NULL,
  `released_at` datetime NOT NULL,
  `customer_confirmation_name` varchar(120) NOT NULL,
  `customer_signature` varchar(255) NOT NULL,
  `customer_confirmed_at` datetime NOT NULL,
  `qc_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rfid_transactions`
--

CREATE TABLE `rfid_transactions` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `rfid_card` varchar(60) NOT NULL,
  `transaction_type` enum('Recharge','Debit','Replacement') NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `regular_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `weekend_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `holiday_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `member_discount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `category`, `regular_price`, `weekend_price`, `holiday_price`, `member_discount`, `status`) VALUES
(1, 'Wash 15kg', 'Wash', 180.00, 170.00, 200.00, 5.00, 'Active'),
(2, 'Dry 15kg', 'Dry', 160.00, 150.00, 180.00, 5.00, 'Active'),
(3, 'Wash & Dry', 'Combo', 300.00, 280.00, 330.00, 10.00, 'Active'),
(4, 'Fold', 'Finishing', 60.00, 60.00, 70.00, 0.00, 'Active'),
(5, 'Iron', 'Finishing', 80.00, 80.00, 100.00, 0.00, 'Active'),
(6, 'Dry Cleaning', 'Special', 250.00, 250.00, 300.00, 5.00, 'Active'),
(7, 'Comforter', 'Special', 220.00, 220.00, 260.00, 5.00, 'Active'),
(8, 'Shoes', 'Special', 180.00, 180.00, 220.00, 0.00, 'Active'),
(9, 'Curtains', 'Special', 250.00, 250.00, 300.00, 0.00, 'Active'),
(10, 'Rugs', 'Special', 300.00, 300.00, 360.00, 0.00, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `service_ratings`
--

CREATE TABLE `service_ratings` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `customer_user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comments` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_shifts`
--

CREATE TABLE `staff_shifts` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `opened_at` datetime NOT NULL,
  `closed_at` datetime DEFAULT NULL,
  `opening_cash` decimal(10,2) NOT NULL DEFAULT 0.00,
  `closing_cash` decimal(10,2) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `status` enum('Open','Closed') NOT NULL DEFAULT 'Open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(120) NOT NULL,
  `contact_person` varchar(120) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `contact_person`, `phone`, `email`, `address`, `notes`, `created_at`) VALUES
(1, 'mac', 'Alvin F Macahis', '09552274155', 'macahisalvin20@gmail.com', 'Ayala Zone 1 Z.C', 'sample', '2026-07-03 04:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','cashier','laundry_staff','delivery_rider','owner','employee','customer') NOT NULL DEFAULT 'customer',
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `loyalty_points` int(11) NOT NULL DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `contact_number`, `address`, `password`, `role`, `status`, `loyalty_points`, `last_login`, `created_at`) VALUES
(1, 'Alvin Macahis', 'mac', 'macahisalvin20@gmail.com', NULL, NULL, '$2y$10$oEUreV0ub6Dn9wpd1v4QNO.2M9jxowukrroa5nU9.N88VGuIlp.BO', 'admin', 'Active', 0, '2026-07-13 19:31:00', '2026-07-03 02:20:07'),
(3, 'arlynmac', 'arlyn', 'ma@gamial.com', '09552274155', 'Lapaz, Zamboanga City', '$2y$10$sfcXB3EmXl/DevGsl2wGJOUtgboMiWZ5Al3qf0NDOVhVhfcB2mEH.', 'customer', 'Active', 0, '2026-07-12 14:48:38', '2026-07-03 03:09:15'),
(4, 'Andrie Merrick Macahis', 'Andrie', 'macdito179@gmail.com', NULL, NULL, '$2y$10$cDxJErbXchXQEMSh/IO1Uu.kG2RSW9CA6DJ949tBiDse0AlPt9B.2', 'employee', 'Active', 0, '2026-07-05 14:37:17', '2026-07-03 04:12:51'),
(5, 'Administrator', 'admin', 'admin@gmail.com', NULL, NULL, '$2y$10$RSof8vrsFWg9R2zHE05SFu41Wz/kwAfInmSWEi8B/.qBZSXC8AGtK', 'admin', 'Active', 0, '2026-07-12 14:57:10', '2026-07-03 04:48:25'),
(7, 'Alfredo Maguate', 'Alfredo', 'Alfredo@gamial.com', '021254465', 'Lapaz, Zamboanga City', '$2y$10$.AazxzMf6YgpWttYXuyHvuYW4PqkyCTULrv1Aq7x4GQFccXa4rvDC', 'customer', 'Active', 0, '2026-07-14 17:26:34', '2026-07-12 22:44:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_settings`
--
ALTER TABLE `app_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `backups`
--
ALTER TABLE `backups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rfid_card` (`rfid_card`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_usage`
--
ALTER TABLE `inventory_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventory_item_id` (`inventory_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `laundry_orders`
--
ALTER TABLE `laundry_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `or_number` (`or_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `machines`
--
ALTER TABLE `machines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `machine_id` (`machine_id`),
  ADD UNIQUE KEY `esp_device_id` (`esp_device_id`);

--
-- Indexes for table `machine_activation_codes`
--
ALTER TABLE `machine_activation_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_value` (`code_value`),
  ADD UNIQUE KEY `unique_order_cycle` (`order_id`,`cycle_type`),
  ADD KEY `payment_id` (`payment_id`);

--
-- Indexes for table `machine_assignments`
--
ALTER TABLE `machine_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_staff_id` (`assigned_staff_id`),
  ADD KEY `idx_machine_assignment_status` (`machine_id`,`status`),
  ADD KEY `idx_machine_assignment_order` (`order_id`);

--
-- Indexes for table `machine_events`
--
ALTER TABLE `machine_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_id` (`machine_id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `machine_queue`
--
ALTER TABLE `machine_queue`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_id` (`machine_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `machine_sessions`
--
ALTER TABLE `machine_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_id` (`machine_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `payment_id` (`payment_id`);

--
-- Indexes for table `maintenance_records`
--
ALTER TABLE `maintenance_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_id` (`machine_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `idx_password_reset_user` (`user_id`,`created_at`);

--
-- Indexes for table `pos_payments`
--
ALTER TABLE `pos_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_number` (`po_number`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `quality_control_releases`
--
ALTER TABLE `quality_control_releases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `released_by` (`released_by`);

--
-- Indexes for table `rfid_transactions`
--
ALTER TABLE `rfid_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_name` (`service_name`),
  ADD UNIQUE KEY `unique_service_name` (`service_name`);

--
-- Indexes for table `service_ratings`
--
ALTER TABLE `service_ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `customer_user_id` (`customer_user_id`);

--
-- Indexes for table `staff_shifts`
--
ALTER TABLE `staff_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `backups`
--
ALTER TABLE `backups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_items`
--
ALTER TABLE `inventory_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_usage`
--
ALTER TABLE `inventory_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `laundry_orders`
--
ALTER TABLE `laundry_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `machines`
--
ALTER TABLE `machines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=575;

--
-- AUTO_INCREMENT for table `machine_activation_codes`
--
ALTER TABLE `machine_activation_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `machine_assignments`
--
ALTER TABLE `machine_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `machine_events`
--
ALTER TABLE `machine_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `machine_queue`
--
ALTER TABLE `machine_queue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `machine_sessions`
--
ALTER TABLE `machine_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maintenance_records`
--
ALTER TABLE `maintenance_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=281;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pos_payments`
--
ALTER TABLE `pos_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quality_control_releases`
--
ALTER TABLE `quality_control_releases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rfid_transactions`
--
ALTER TABLE `rfid_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `service_ratings`
--
ALTER TABLE `service_ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff_shifts`
--
ALTER TABLE `staff_shifts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `backups`
--
ALTER TABLE `backups`
  ADD CONSTRAINT `backups_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inventory_usage`
--
ALTER TABLE `inventory_usage`
  ADD CONSTRAINT `inventory_usage_ibfk_1` FOREIGN KEY (`inventory_item_id`) REFERENCES `inventory_items` (`id`),
  ADD CONSTRAINT `inventory_usage_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventory_usage_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `laundry_orders`
--
ALTER TABLE `laundry_orders`
  ADD CONSTRAINT `laundry_orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `laundry_orders_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `machine_activation_codes`
--
ALTER TABLE `machine_activation_codes`
  ADD CONSTRAINT `machine_activation_codes_ibfk_1` FOREIGN KEY (`payment_id`) REFERENCES `pos_payments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machine_activation_codes_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `machine_assignments`
--
ALTER TABLE `machine_assignments`
  ADD CONSTRAINT `machine_assignments_ibfk_1` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machine_assignments_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machine_assignments_ibfk_3` FOREIGN KEY (`assigned_staff_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `machine_events`
--
ALTER TABLE `machine_events`
  ADD CONSTRAINT `machine_events_ibfk_1` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machine_events_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `machine_sessions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `machine_queue`
--
ALTER TABLE `machine_queue`
  ADD CONSTRAINT `machine_queue_ibfk_1` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machine_queue_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `machine_sessions`
--
ALTER TABLE `machine_sessions`
  ADD CONSTRAINT `machine_sessions_ibfk_1` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machine_sessions_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `machine_sessions_ibfk_3` FOREIGN KEY (`payment_id`) REFERENCES `pos_payments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `maintenance_records`
--
ALTER TABLE `maintenance_records`
  ADD CONSTRAINT `maintenance_records_ibfk_1` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `password_reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pos_payments`
--
ALTER TABLE `pos_payments`
  ADD CONSTRAINT `pos_payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pos_payments_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `quality_control_releases`
--
ALTER TABLE `quality_control_releases`
  ADD CONSTRAINT `quality_control_releases_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quality_control_releases_ibfk_2` FOREIGN KEY (`released_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `rfid_transactions`
--
ALTER TABLE `rfid_transactions`
  ADD CONSTRAINT `rfid_transactions_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `service_ratings`
--
ALTER TABLE `service_ratings`
  ADD CONSTRAINT `service_ratings_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `laundry_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_ratings_ibfk_2` FOREIGN KEY (`customer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_shifts`
--
ALTER TABLE `staff_shifts`
  ADD CONSTRAINT `staff_shifts_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`);
--
-- Database: `login_system`
--
CREATE DATABASE IF NOT EXISTS `login_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `login_system`;

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `action` varchar(30) NOT NULL,
  `ip_address` varchar(60) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `username`, `action`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 'admin', 'FAILED_LOGIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:04:43'),
(2, 1, 'mac', 'LOGIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:06:38'),
(3, 1, 'mac', 'LOGOUT', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:07:15'),
(4, 1, 'mac', 'LOGIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:08:29'),
(5, 1, 'mac', 'LOGOUT', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:09:05'),
(6, 2, 'Arlyn', 'LOGIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:09:36'),
(7, 2, 'Arlyn', 'LOGOUT', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:13:26'),
(8, 1, 'mac', 'LOGIN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-07-03 02:13:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password`, `role`, `status`, `last_login`, `created_at`) VALUES
(1, 'Alvin Macahis', 'mac', 'macahisalvin20@gmail.com', '$2y$10$ZztgsiG1K5WsyaYXYdUnA.X31KUo8xuG/QmLIdfDKfZnvl95aYZti', 'admin', 'Active', '2026-07-02 19:13:30', '2026-07-03 02:06:28'),
(2, 'Arlyn', 'Arlyn', 'macdito179@gmail.com', '$2y$10$7bp4eFfU6xQSiLhWuWb2DOkwajYeOG.Ff1IDY5cJxDxJDcZ1Ch4n6', 'user', 'Active', '2026-07-02 19:09:36', '2026-07-03 02:09:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
--
-- Database: `memo_tracking`
--
CREATE DATABASE IF NOT EXISTS `memo_tracking` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `memo_tracking`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table memo_tracking.users: #1932 - Table 'memo_tracking.users' doesn't exist in engine
-- Error reading data for table memo_tracking.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `memo_tracking`.`users`' at line 1
--
-- Database: `oppsmac_db`
--
CREATE DATABASE IF NOT EXISTS `oppsmac_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `oppsmac_db`;

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--
-- Error reading structure for table oppsmac_db.assignment: #1932 - Table 'oppsmac_db.assignment' doesn't exist in engine
-- Error reading data for table oppsmac_db.assignment: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`assignment`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--
-- Error reading structure for table oppsmac_db.assignments: #1932 - Table 'oppsmac_db.assignments' doesn't exist in engine
-- Error reading data for table oppsmac_db.assignments: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`assignments`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `case_offense`
--
-- Error reading structure for table oppsmac_db.case_offense: #1932 - Table 'oppsmac_db.case_offense' doesn't exist in engine
-- Error reading data for table oppsmac_db.case_offense: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`case_offense`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `education`
--
-- Error reading structure for table oppsmac_db.education: #1932 - Table 'oppsmac_db.education' doesn't exist in engine
-- Error reading data for table oppsmac_db.education: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`education`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `eligibility`
--
-- Error reading structure for table oppsmac_db.eligibility: #1932 - Table 'oppsmac_db.eligibility' doesn't exist in engine
-- Error reading data for table oppsmac_db.eligibility: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`eligibility`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--
-- Error reading structure for table oppsmac_db.evaluations: #1932 - Table 'oppsmac_db.evaluations' doesn't exist in engine
-- Error reading data for table oppsmac_db.evaluations: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`evaluations`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--
-- Error reading structure for table oppsmac_db.notifications: #1932 - Table 'oppsmac_db.notifications' doesn't exist in engine
-- Error reading data for table oppsmac_db.notifications: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`notifications`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `performance_evaluation`
--
-- Error reading structure for table oppsmac_db.performance_evaluation: #1932 - Table 'oppsmac_db.performance_evaluation' doesn't exist in engine
-- Error reading data for table oppsmac_db.performance_evaluation: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`performance_evaluation`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `personnel`
--
-- Error reading structure for table oppsmac_db.personnel: #1932 - Table 'oppsmac_db.personnel' doesn't exist in engine
-- Error reading data for table oppsmac_db.personnel: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`personnel`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--
-- Error reading structure for table oppsmac_db.promotions: #1932 - Table 'oppsmac_db.promotions' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotions: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotions`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_application`
--
-- Error reading structure for table oppsmac_db.promotion_application: #1932 - Table 'oppsmac_db.promotion_application' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_application: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_application`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_application_files`
--
-- Error reading structure for table oppsmac_db.promotion_application_files: #1932 - Table 'oppsmac_db.promotion_application_files' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_application_files: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_application_files`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_application_history`
--
-- Error reading structure for table oppsmac_db.promotion_application_history: #1932 - Table 'oppsmac_db.promotion_application_history' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_application_history: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_application_history`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_audit`
--
-- Error reading structure for table oppsmac_db.promotion_audit: #1932 - Table 'oppsmac_db.promotion_audit' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_audit: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_audit`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_demotion`
--
-- Error reading structure for table oppsmac_db.promotion_demotion: #1932 - Table 'oppsmac_db.promotion_demotion' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_demotion: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_demotion`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_files`
--
-- Error reading structure for table oppsmac_db.promotion_files: #1932 - Table 'oppsmac_db.promotion_files' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_files: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_files`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_history`
--
-- Error reading structure for table oppsmac_db.promotion_history: #1932 - Table 'oppsmac_db.promotion_history' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_history: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_history`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_logs`
--
-- Error reading structure for table oppsmac_db.promotion_logs: #1932 - Table 'oppsmac_db.promotion_logs' doesn't exist in engine
-- Error reading data for table oppsmac_db.promotion_logs: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`promotion_logs`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `service_records`
--
-- Error reading structure for table oppsmac_db.service_records: #1932 - Table 'oppsmac_db.service_records' doesn't exist in engine
-- Error reading data for table oppsmac_db.service_records: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`service_records`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `training`
--
-- Error reading structure for table oppsmac_db.training: #1932 - Table 'oppsmac_db.training' doesn't exist in engine
-- Error reading data for table oppsmac_db.training: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`training`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table oppsmac_db.users: #1932 - Table 'oppsmac_db.users' doesn't exist in engine
-- Error reading data for table oppsmac_db.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `oppsmac_db`.`users`' at line 1

--
-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `notify_new_user` AFTER INSERT ON `users` FOR EACH ROW BEGIN
    INSERT INTO notifications (user_id, title, message)
    VALUES (NEW.id, 'Welcome!', 'Your account has been successfully created.');
END
$$
DELIMITER ;
--
-- Database: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Table structure for table `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Table structure for table `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Table structure for table `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Table structure for table `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

-- --------------------------------------------------------

--
-- Table structure for table `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Table structure for table `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Table structure for table `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Dumping data for table `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"pos_pharmacy_grocery\",\"table\":\"stock_movements\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"products\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"expenses\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"banking_transactions\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"audit_logs\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"app_settings\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"inventory_batches\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"purchases\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"purchase_items\"},{\"db\":\"pos_pharmacy_grocery\",\"table\":\"purchase_orders\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Table structure for table `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

-- --------------------------------------------------------

--
-- Table structure for table `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Dumping data for table `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2026-07-23 02:09:12', '{\"Console\\/Mode\":\"collapse\"}');

-- --------------------------------------------------------

--
-- Table structure for table `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Table structure for table `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Indexes for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Indexes for table `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Indexes for table `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Indexes for table `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Indexes for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Indexes for table `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Indexes for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Indexes for table `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Indexes for table `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Indexes for table `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Indexes for table `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Indexes for table `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Indexes for table `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Database: `placementmonitoring`
--
CREATE DATABASE IF NOT EXISTS `placementmonitoring` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `placementmonitoring`;

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--
-- Error reading structure for table placementmonitoring.assignments: #1932 - Table 'placementmonitoring.assignments' doesn't exist in engine
-- Error reading data for table placementmonitoring.assignments: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`assignments`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--
-- Error reading structure for table placementmonitoring.audit_log: #1932 - Table 'placementmonitoring.audit_log' doesn't exist in engine
-- Error reading data for table placementmonitoring.audit_log: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`audit_log`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--
-- Error reading structure for table placementmonitoring.audit_logs: #1932 - Table 'placementmonitoring.audit_logs' doesn't exist in engine
-- Error reading data for table placementmonitoring.audit_logs: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`audit_logs`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `personnel`
--
-- Error reading structure for table placementmonitoring.personnel: #1932 - Table 'placementmonitoring.personnel' doesn't exist in engine
-- Error reading data for table placementmonitoring.personnel: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`personnel`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `trainings`
--
-- Error reading structure for table placementmonitoring.trainings: #1932 - Table 'placementmonitoring.trainings' doesn't exist in engine
-- Error reading data for table placementmonitoring.trainings: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`trainings`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `training_batches`
--
-- Error reading structure for table placementmonitoring.training_batches: #1932 - Table 'placementmonitoring.training_batches' doesn't exist in engine
-- Error reading data for table placementmonitoring.training_batches: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`training_batches`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `training_participants`
--
-- Error reading structure for table placementmonitoring.training_participants: #1932 - Table 'placementmonitoring.training_participants' doesn't exist in engine
-- Error reading data for table placementmonitoring.training_participants: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`training_participants`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table placementmonitoring.users: #1932 - Table 'placementmonitoring.users' doesn't exist in engine
-- Error reading data for table placementmonitoring.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `placementmonitoring`.`users`' at line 1
--
-- Database: `pmaj-pltcol`
--
CREATE DATABASE IF NOT EXISTS `pmaj-pltcol` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pmaj-pltcol`;

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--
-- Error reading structure for table pmaj-pltcol.assignment: #1932 - Table 'pmaj-pltcol.assignment' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.assignment: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`assignment`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--
-- Error reading structure for table pmaj-pltcol.audit_log: #1932 - Table 'pmaj-pltcol.audit_log' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.audit_log: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`audit_log`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `case_offense`
--
-- Error reading structure for table pmaj-pltcol.case_offense: #1932 - Table 'pmaj-pltcol.case_offense' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.case_offense: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`case_offense`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `doc_types`
--
-- Error reading structure for table pmaj-pltcol.doc_types: #1932 - Table 'pmaj-pltcol.doc_types' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.doc_types: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`doc_types`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `education`
--
-- Error reading structure for table pmaj-pltcol.education: #1932 - Table 'pmaj-pltcol.education' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.education: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`education`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `eligibility`
--
-- Error reading structure for table pmaj-pltcol.eligibility: #1932 - Table 'pmaj-pltcol.eligibility' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.eligibility: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`eligibility`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `eligibility_list`
--
-- Error reading structure for table pmaj-pltcol.eligibility_list: #1932 - Table 'pmaj-pltcol.eligibility_list' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.eligibility_list: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`eligibility_list`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--
-- Error reading structure for table pmaj-pltcol.evaluations: #1932 - Table 'pmaj-pltcol.evaluations' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.evaluations: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`evaluations`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--
-- Error reading structure for table pmaj-pltcol.notifications: #1932 - Table 'pmaj-pltcol.notifications' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.notifications: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`notifications`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `performance_evaluation`
--
-- Error reading structure for table pmaj-pltcol.performance_evaluation: #1932 - Table 'pmaj-pltcol.performance_evaluation' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.performance_evaluation: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`performance_evaluation`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `personnel`
--
-- Error reading structure for table pmaj-pltcol.personnel: #1932 - Table 'pmaj-pltcol.personnel' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.personnel: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`personnel`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `physical`
--
-- Error reading structure for table pmaj-pltcol.physical: #1932 - Table 'pmaj-pltcol.physical' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.physical: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`physical`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--
-- Error reading structure for table pmaj-pltcol.promotions: #1932 - Table 'pmaj-pltcol.promotions' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotions: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotions`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_application`
--
-- Error reading structure for table pmaj-pltcol.promotion_application: #1932 - Table 'pmaj-pltcol.promotion_application' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_application: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_application`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_application_files`
--
-- Error reading structure for table pmaj-pltcol.promotion_application_files: #1932 - Table 'pmaj-pltcol.promotion_application_files' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_application_files: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_application_files`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_application_history`
--
-- Error reading structure for table pmaj-pltcol.promotion_application_history: #1932 - Table 'pmaj-pltcol.promotion_application_history' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_application_history: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_application_history`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_audit`
--
-- Error reading structure for table pmaj-pltcol.promotion_audit: #1932 - Table 'pmaj-pltcol.promotion_audit' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_audit: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_audit`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_demotion`
--
-- Error reading structure for table pmaj-pltcol.promotion_demotion: #1932 - Table 'pmaj-pltcol.promotion_demotion' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_demotion: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_demotion`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_files`
--
-- Error reading structure for table pmaj-pltcol.promotion_files: #1932 - Table 'pmaj-pltcol.promotion_files' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_files: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_files`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_history`
--
-- Error reading structure for table pmaj-pltcol.promotion_history: #1932 - Table 'pmaj-pltcol.promotion_history' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_history: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_history`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `promotion_logs`
--
-- Error reading structure for table pmaj-pltcol.promotion_logs: #1932 - Table 'pmaj-pltcol.promotion_logs' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.promotion_logs: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`promotion_logs`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `rank_flow`
--
-- Error reading structure for table pmaj-pltcol.rank_flow: #1932 - Table 'pmaj-pltcol.rank_flow' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.rank_flow: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`rank_flow`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `station`
--
-- Error reading structure for table pmaj-pltcol.station: #1932 - Table 'pmaj-pltcol.station' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.station: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`station`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `stations`
--
-- Error reading structure for table pmaj-pltcol.stations: #1932 - Table 'pmaj-pltcol.stations' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.stations: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`stations`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `sub_unit`
--
-- Error reading structure for table pmaj-pltcol.sub_unit: #1932 - Table 'pmaj-pltcol.sub_unit' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.sub_unit: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`sub_unit`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `sub_units`
--
-- Error reading structure for table pmaj-pltcol.sub_units: #1932 - Table 'pmaj-pltcol.sub_units' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.sub_units: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`sub_units`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `sub_unit_code`
--
-- Error reading structure for table pmaj-pltcol.sub_unit_code: #1932 - Table 'pmaj-pltcol.sub_unit_code' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.sub_unit_code: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`sub_unit_code`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `training`
--
-- Error reading structure for table pmaj-pltcol.training: #1932 - Table 'pmaj-pltcol.training' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.training: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`training`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table pmaj-pltcol.users: #1932 - Table 'pmaj-pltcol.users' doesn't exist in engine
-- Error reading data for table pmaj-pltcol.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `pmaj-pltcol`.`users`' at line 1
--
-- Database: `pos_pharmacy_grocery`
--
CREATE DATABASE IF NOT EXISTS `pos_pharmacy_grocery` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pos_pharmacy_grocery`;

-- --------------------------------------------------------

--
-- Table structure for table `app_settings`
--

CREATE TABLE `app_settings` (
  `name` varchar(100) NOT NULL,
  `value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_settings`
--

INSERT INTO `app_settings` (`name`, `value`, `updated_at`) VALUES
('app_name', 'Six-seven Grocery', '2026-07-18 21:09:10'),
('auto_print_receipt', '1', '2026-07-18 21:09:10'),
('barcode_api_key', '0279dad0670dbec948d49c47e78ca472064241c6be6700781b1b0db78af314ed', '2026-07-23 03:01:03'),
('login_bg_color', '#f5f6fa', '2026-01-22 06:53:13'),
('login_bg_image', '/POS_Laundry-Grocery_v3/pos/public/uploads/login_bg/login-bg-d9fa1ee28bb6bf3d.png', '2026-07-20 03:10:21'),
('receipt_address_1', 'SSS Bldg., Veterans Ave., Camino', '2026-07-18 21:09:10'),
('receipt_address_2', 'Nuevo, Zamboanga City', '2026-07-18 21:09:10'),
('receipt_branch', 'Branch 1', '2026-07-18 21:09:10'),
('receipt_tin', '0123-863-672-004', '2026-07-18 21:09:10');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `entity` varchar(50) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity`, `entity_id`, `details`, `ip_address`, `created_at`) VALUES
(178, NULL, 'BULK_IMPORT_GROCERY', 'products', NULL, 'Imported grocery products: 552', '127.0.0.1', '2026-07-22 20:10:32'),
(179, 1, 'UPDATE_PRODUCT', 'products', 507, '1.5 COKE', '192.168.1.150', '2026-07-22 20:30:09'),
(180, 1, 'STOCK_IN', 'inventory_batches', 13, 'entered_qty=10 unit=PIECE multiplier=1 pieces=10', '192.168.1.150', '2026-07-22 20:33:18'),
(181, 1, 'SAVE_SUPPLIER', 'suppliers', 1, 'KCC Supermarket', '192.168.1.150', '2026-07-22 20:34:50'),
(182, 2, 'SALE_PAID', 'sales', 30, 'invoice=INV20260723053601444 total=78', '192.168.1.150', '2026-07-22 20:36:01'),
(183, 2, 'SALE_PAID', 'sales', 31, 'invoice=INV20260723053959476 total=390', '192.168.1.150', '2026-07-22 20:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `bad_orders`
--

CREATE TABLE `bad_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `entered_qty` decimal(12,2) NOT NULL,
  `unit_type` enum('PIECE','PACK') NOT NULL DEFAULT 'PIECE',
  `unit_multiplier` decimal(12,2) NOT NULL DEFAULT 1.00,
  `piece_qty` decimal(12,2) NOT NULL,
  `reason` enum('DAMAGED','EXPIRED','DEFECTIVE','SPOILED','OTHER') NOT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `remarks` varchar(500) DEFAULT NULL,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reported_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banking_transactions`
--

CREATE TABLE `banking_transactions` (
  `id` int(11) NOT NULL,
  `trans_date` date NOT NULL,
  `account_name` varchar(120) NOT NULL,
  `trans_type` varchar(20) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reference_no` varchar(80) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cashier_shifts`
--

CREATE TABLE `cashier_shifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cashier_id` int(10) UNSIGNED NOT NULL,
  `opened_at` datetime NOT NULL DEFAULT current_timestamp(),
  `closed_at` datetime DEFAULT NULL,
  `opening_cash` decimal(12,2) NOT NULL DEFAULT 0.00,
  `closing_cash` decimal(12,2) DEFAULT NULL,
  `total_sales` decimal(12,2) DEFAULT NULL,
  `cash_sales` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_in_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_out_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `expected_cash` decimal(12,2) NOT NULL DEFAULT 0.00,
  `variance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cashier_shifts`
--

INSERT INTO `cashier_shifts` (`id`, `cashier_id`, `opened_at`, `closed_at`, `opening_cash`, `closing_cash`, `total_sales`, `cash_sales`, `cash_in_total`, `cash_out_total`, `expected_cash`, `variance`, `notes`) VALUES
(1, 1, '2026-01-08 10:08:10', NULL, 500.00, NULL, NULL, 65.50, 6000.00, 0.00, 6565.50, 0.00, 'builings'),
(2, 2, '2026-07-18 13:38:04', '2026-07-21 22:00:38', 0.00, 667.50, 667.50, 667.50, 0.00, 0.00, 667.50, 0.00, 'Auto-opened on login | Auto-closed via EOD print at 2026-07-22 07:00:38'),
(3, 2, '2026-07-21 22:03:04', NULL, 1000.00, NULL, NULL, 468.00, 1000.00, 1210.00, 1258.00, 0.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cash_movements`
--

CREATE TABLE `cash_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shift_id` bigint(20) UNSIGNED NOT NULL,
  `cashier_id` int(10) UNSIGNED NOT NULL,
  `movement_type` enum('IN','OUT') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `reason` varchar(200) NOT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cash_movements`
--

INSERT INTO `cash_movements` (`id`, `shift_id`, `cashier_id`, `movement_type`, `amount`, `reason`, `reference_no`, `notes`, `created_at`) VALUES
(1, 1, 1, 'IN', 5000.00, 'Scatter', '0211241', 'Nothing', '2026-07-18 16:44:46'),
(2, 1, 1, 'IN', 1000.00, '121', '0211241', NULL, '2026-07-18 18:19:33'),
(3, 3, 2, 'OUT', 10.00, 'scatter', NULL, NULL, '2026-07-21 22:04:11'),
(4, 3, 2, 'IN', 1000.00, 'scatter', NULL, NULL, '2026-07-21 22:08:36'),
(5, 3, 2, 'OUT', 1200.00, 'scatter', NULL, NULL, '2026-07-21 22:08:58');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(120) NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `parent_id`) VALUES
(1, 'Pharmacy', NULL),
(2, 'Grocery', NULL),
(3, 'Electronics', NULL),
(8, 'Hardware', NULL),
(14, 'Laundry', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `customer_type` enum('WALK_IN','WHOLESALE','RESELLER','SARI_SARI','RESTAURANT','SPECIAL') NOT NULL DEFAULT 'WALK_IN',
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `credit_limit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `outstanding_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `price_level` enum('AUTO','RETAIL','WHOLESALE','SPECIAL') NOT NULL DEFAULT 'AUTO',
  `loyalty_points` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_payments`
--

CREATE TABLE `customer_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` varchar(20) NOT NULL DEFAULT 'CASH',
  `reference_no` varchar(100) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `paid_at` datetime NOT NULL DEFAULT current_timestamp(),
  `received_by` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `expense_date` date NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` varchar(200) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(50) NOT NULL DEFAULT 'Cash',
  `reference_no` varchar(80) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_batches`
--

CREATE TABLE `inventory_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `supplier_id` int(10) UNSIGNED DEFAULT NULL,
  `purchase_order_id` int(11) DEFAULT NULL,
  `invoice_no` varchar(100) DEFAULT NULL,
  `batch_no` varchar(80) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `received_date` date DEFAULT NULL,
  `received_unit` enum('PIECE','PACK','CASE') NOT NULL DEFAULT 'PIECE',
  `entered_qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `unit_multiplier` decimal(12,2) NOT NULL DEFAULT 1.00,
  `qty_received` decimal(12,2) NOT NULL DEFAULT 0.00,
  `qty_on_hand` decimal(12,2) NOT NULL DEFAULT 0.00,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `purchase_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `remarks` varchar(500) DEFAULT NULL,
  `received_by` int(10) UNSIGNED DEFAULT NULL,
  `selling_price_override` decimal(12,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_batches`
--

INSERT INTO `inventory_batches` (`id`, `product_id`, `supplier_id`, `purchase_order_id`, `invoice_no`, `batch_no`, `expiry_date`, `purchase_date`, `received_date`, `received_unit`, `entered_qty`, `unit_multiplier`, `qty_received`, `qty_on_hand`, `unit_cost`, `purchase_cost`, `remarks`, `received_by`, `selling_price_override`, `created_at`) VALUES
(13, 507, NULL, NULL, NULL, '1', '2026-07-31', '2026-07-22', '2026-07-22', 'PIECE', 10.00, 1.00, 10.00, 4.00, 78.00, 78.00, NULL, 1, NULL, '2026-07-22 20:33:18');

--
-- Triggers `inventory_batches`
--
DELIMITER $$
CREATE TRIGGER `trg_batch_no_negative` BEFORE UPDATE ON `inventory_batches` FOR EACH ROW BEGIN
  IF NEW.qty_on_hand < 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock cannot go negative (inventory_batches.qty_on_hand)';
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `manual_stock_outs`
--

CREATE TABLE `manual_stock_outs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `entered_qty` decimal(12,2) NOT NULL,
  `unit_type` enum('PIECE','PACK') NOT NULL DEFAULT 'PIECE',
  `unit_multiplier` decimal(12,2) NOT NULL DEFAULT 1.00,
  `piece_qty` decimal(12,2) NOT NULL,
  `reason` enum('STORE_USE','PERSONAL_USE','FREE_ITEM','DONATION','BRANCH_TRANSFER','MISSING_ITEM','SPOILAGE','DAMAGED_ITEM','EXPIRED_ITEM','RETURNED_TO_SUPPLIER','OTHER') NOT NULL,
  `remarks` varchar(500) NOT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medicine_details`
--

CREATE TABLE `medicine_details` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `generic_name` varchar(200) DEFAULT NULL,
  `brand_name` varchar(200) DEFAULT NULL,
  `dosage_form` varchar(80) DEFAULT NULL,
  `strength` varchar(80) DEFAULT NULL,
  `manufacturer` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll_allowances`
--

CREATE TABLE `payroll_allowances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `allowance_name` varchar(80) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_taxable` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll_deductions`
--

CREATE TABLE `payroll_deductions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `deduction_name` varchar(80) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_statutory` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll_employee_rates`
--

CREATE TABLE `payroll_employee_rates` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `base_rate` decimal(12,2) NOT NULL DEFAULT 0.00,
  `rate_type` enum('MONTHLY','DAILY','HOURLY') NOT NULL DEFAULT 'MONTHLY',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_employee_rates`
--

INSERT INTO `payroll_employee_rates` (`user_id`, `base_rate`, `rate_type`, `updated_at`) VALUES
(1, 300.00, 'MONTHLY', '2026-07-19 19:32:32'),
(2, 300.00, 'MONTHLY', '2026-07-19 19:32:19');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_payslips`
--

CREATE TABLE `payroll_payslips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `run_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `gross_pay` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_allowances` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_deductions` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sss_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `philhealth_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_pay` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_payslips`
--

INSERT INTO `payroll_payslips` (`id`, `run_id`, `user_id`, `gross_pay`, `total_allowances`, `total_deductions`, `tax_amount`, `sss_amount`, `philhealth_amount`, `net_pay`, `created_at`) VALUES
(1, 1, 1, 300.00, 0.00, 0.00, 30.00, 13.50, 9.00, 247.50, '2026-07-19 19:34:37'),
(2, 1, 2, 300.00, 0.00, 0.00, 30.00, 13.50, 9.00, 247.50, '2026-07-19 19:34:37'),
(3, 1, 4, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, '2026-07-19 19:34:37'),
(4, 1, 3, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, '2026-07-19 19:34:37');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_periods`
--

CREATE TABLE `payroll_periods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `period_name` varchar(80) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('OPEN','CLOSED','PAID') NOT NULL DEFAULT 'OPEN',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_periods`
--

INSERT INTO `payroll_periods` (`id`, `period_name`, `start_date`, `end_date`, `status`, `created_at`) VALUES
(1, 'July - August', '2026-07-19', '2026-08-19', 'CLOSED', '2026-07-19 19:33:26');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_runs`
--

CREATE TABLE `payroll_runs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `period_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('DRAFT','POSTED') NOT NULL DEFAULT 'DRAFT',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_runs`
--

INSERT INTO `payroll_runs` (`id`, `period_id`, `status`, `created_at`) VALUES
(1, 1, 'DRAFT', '2026-07-19 19:34:37');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_settings`
--

CREATE TABLE `payroll_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT 10.00,
  `sss_rate` decimal(5,2) NOT NULL DEFAULT 4.50,
  `philhealth_rate` decimal(5,2) NOT NULL DEFAULT 3.00,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll_settings`
--

INSERT INTO `payroll_settings` (`id`, `tax_rate`, `sss_rate`, `philhealth_rate`, `updated_at`) VALUES
(1, 10.00, 4.50, 3.00, '2026-07-19 04:20:59');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_time_entries`
--

CREATE TABLE `payroll_time_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `hours_worked` decimal(6,2) NOT NULL DEFAULT 0.00,
  `ot_hours` decimal(6,2) NOT NULL DEFAULT 0.00,
  `notes` varchar(200) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rx_number` varchar(80) NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `patient_name` varchar(150) DEFAULT NULL,
  `doctor_name` varchar(150) DEFAULT NULL,
  `clinic` varchar(200) DEFAULT NULL,
  `rx_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `sku` varchar(60) NOT NULL,
  `barcode` varchar(60) DEFAULT NULL,
  `piece_barcode` varchar(60) DEFAULT NULL,
  `pack_barcode` varchar(60) DEFAULT NULL,
  `case_barcode` varchar(60) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `brand` varchar(200) DEFAULT NULL,
  `default_supplier_id` int(10) UNSIGNED DEFAULT NULL,
  `product_size` varchar(100) DEFAULT NULL,
  `image_url` varchar(1000) DEFAULT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `unit_id` smallint(5) UNSIGNED NOT NULL,
  `cost_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `retail_markup` decimal(8,2) NOT NULL DEFAULT 25.00,
  `sell_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `piece_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discounted_retail_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `wholesale_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `wholesale_markup` decimal(8,2) NOT NULL DEFAULT 10.00,
  `case_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `pack_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `pieces_per_pack` decimal(12,2) NOT NULL DEFAULT 1.00,
  `pieces_per_case` decimal(12,2) NOT NULL DEFAULT 1.00,
  `min_wholesale_qty` decimal(12,2) NOT NULL DEFAULT 12.00,
  `vat_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_medicine` tinyint(1) NOT NULL DEFAULT 0,
  `is_rx` tinyint(1) NOT NULL DEFAULT 0,
  `is_regulated` tinyint(1) NOT NULL DEFAULT 0,
  `requires_batch` tinyint(1) NOT NULL DEFAULT 1,
  `track_expiry` tinyint(1) NOT NULL DEFAULT 1,
  `min_stock` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reorder_level` decimal(12,2) NOT NULL DEFAULT 0.00,
  `expiry_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `sku`, `barcode`, `piece_barcode`, `pack_barcode`, `case_barcode`, `product_name`, `brand`, `default_supplier_id`, `product_size`, `image_url`, `category_id`, `unit_id`, `cost_price`, `retail_markup`, `sell_price`, `piece_price`, `discounted_retail_price`, `wholesale_price`, `wholesale_markup`, `case_price`, `pack_price`, `pieces_per_pack`, `pieces_per_case`, `min_wholesale_qty`, `vat_rate`, `is_medicine`, `is_rx`, `is_regulated`, `requires_batch`, `track_expiry`, `min_stock`, `reorder_level`, `expiry_date`, `is_active`, `created_at`, `updated_at`) VALUES
(45, 'GROC-005214601159', '005214601159', '005214601159', NULL, NULL, 'DAZZ DISHWASHING LIQUID 250ML', NULL, NULL, NULL, NULL, 2, 1, 40.00, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(46, 'GROC-006411802561', '006411802561', '006411802561', NULL, NULL, 'NISSIN KING WAFER 10s', NULL, NULL, NULL, NULL, 2, 1, 61.00, 25.00, 73.00, 73.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(47, 'GROC-013792135621', '013792135621', '013792135621', NULL, NULL, 'KREMIL-S ADVANCE', NULL, NULL, NULL, NULL, 2, 1, 19.81, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(48, 'GROC-014285000068', '014285000068', '014285000068', NULL, NULL, 'UFC  KETCHUP 320g', NULL, NULL, NULL, NULL, 2, 1, 30.05, 25.00, 47.00, 47.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(49, 'GROC-014285002789', '014285002789', '014285002789', NULL, NULL, 'UFC KETCHUP 100G', NULL, NULL, NULL, NULL, 2, 1, 11.05, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(50, 'GROC-014285003816', '014285003816', '014285003816', NULL, NULL, 'MAFRAN', NULL, NULL, NULL, NULL, 2, 1, 8.25, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(51, 'GROC-014285003830', '014285003830', '014285003830', NULL, NULL, 'PAPA KETCHUP 200G', NULL, NULL, NULL, NULL, 2, 1, 18.90, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(52, 'GROC-014285003861', '014285003861', '014285003861', NULL, NULL, 'PAPA KETCHUP 100G', NULL, NULL, NULL, NULL, 2, 1, 8.25, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(53, 'GROC-027506059882', '027506059882', '027506059882', NULL, NULL, 'MENTOS PER PC', NULL, NULL, NULL, NULL, 2, 1, 3.00, 25.00, 5.00, 5.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(54, 'GROC-027733515847', '027733515847', '027733515847', NULL, NULL, 'BLUE BAY CALDERETA 155G', NULL, NULL, NULL, NULL, 2, 1, 29.25, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(55, 'GROC-032306125132', '032306125132', '032306125132', NULL, NULL, 'SHERBY FEEDING BOTTLE 8oz', NULL, NULL, NULL, NULL, 2, 1, 80.00, 25.00, 95.00, 95.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(56, 'GROC-052112191671', '052112191671', '052112191671', NULL, NULL, 'SISTERS NIGHT USE 8s VIOLET', NULL, NULL, NULL, NULL, 2, 1, 27.75, 25.00, 32.00, 32.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(57, 'GROC-057311078730', '057311078730', '057311078730', NULL, NULL, 'KING CUP GREEN', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(58, 'GROC-057830905241', '057830905241', '057830905241', NULL, NULL, 'DOLO-NEUROBION', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 42.00, 42.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(59, 'GROC-069139777184', '069139777184', '069139777184', NULL, NULL, 'MR.MILK STRAWBERRY', NULL, NULL, NULL, NULL, 2, 1, 9.40, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(60, 'GROC-089494132107', '089494132107', '089494132107', NULL, NULL, 'NESCAFE CLASSIC 20g', NULL, NULL, NULL, NULL, 2, 1, 27.25, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(61, 'GROC-090954806513', '090954806513', '090954806513', NULL, NULL, 'NISSIN SPICY HOT BEEF 45g', NULL, NULL, NULL, NULL, 2, 1, 21.75, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(62, 'GROC-091780816578', '091780816578', '091780816578', NULL, NULL, 'NISSIN CHICKEN SOTANGHON 30g', NULL, NULL, NULL, NULL, 2, 1, 24.00, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(63, 'GROC-128801008619', '128801008619', '128801008619', NULL, NULL, 'LUCKY ME SPICY BULALO 40g', NULL, NULL, NULL, NULL, 2, 1, 21.50, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(64, 'GROC-1444555', '1444555', '1444555', NULL, NULL, 'DEL MONTE DRINK HEART SMART220ML', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(65, 'GROC-147044652892', '147044652892', '147044652892', NULL, NULL, 'DATU PUTI VINEGAR 200ML', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(66, 'GROC-147314265524', '147314265524', '147314265524', NULL, NULL, 'SODIUM ASCORBATE+ZINC', NULL, NULL, NULL, NULL, 2, 1, 1.30, 25.00, 5.00, 5.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(67, 'GROC-150193480377', '150193480377', '150193480377', NULL, NULL, 'MAGNOLIA CHOCOLAIT 250ML', NULL, NULL, NULL, NULL, 2, 1, 28.00, 25.00, 33.00, 33.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(68, 'GROC-158689901504', '158689901504', '158689901504', NULL, NULL, 'STREPSILS ASSORTED', NULL, NULL, NULL, NULL, 2, 1, 80.00, 25.00, 89.00, 89.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(69, 'GROC-175027942531', '175027942531', '175027942531', NULL, NULL, 'UH GLYDOLAX SUPPOSITORY KIDS', NULL, NULL, NULL, NULL, 2, 1, 11.50, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(70, 'GROC-190901391076', '190901391076', '190901391076', NULL, NULL, 'UH GLYDOLAX SUPPOSITORY ADULT', NULL, NULL, NULL, NULL, 2, 1, 13.50, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(71, 'GROC-226159037579', '226159037579', '226159037579', NULL, NULL, 'SELECTA CHOCKY STICK', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(72, 'GROC-227236282660', '227236282660', '227236282660', NULL, NULL, 'KALAMANSI JUICE 350ML', NULL, NULL, NULL, NULL, 2, 1, 19.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(73, 'GROC-243912740590', '243912740590', '243912740590', NULL, NULL, 'FLOTERA CHEWABLE', NULL, NULL, NULL, NULL, 2, 1, 38.06, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(74, 'GROC-247326681647', '247326681647', '247326681647', NULL, NULL, 'SCOTCH TAPE SMALL', NULL, NULL, NULL, NULL, 2, 1, 6.00, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(75, 'GROC-248542902677', '248542902677', '248542902677', NULL, NULL, 'SOLMUX BRONCHO', NULL, NULL, NULL, NULL, 2, 1, 15.35, 25.00, 17.00, 17.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(76, 'GROC-2555444', '2555444', '2555444', NULL, NULL, 'MAGNOLIA BUTTER 200g', NULL, NULL, NULL, NULL, 2, 1, 50.00, 25.00, 60.00, 60.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(77, 'GROC-263933504254', '263933504254', '263933504254', NULL, NULL, 'LUCKY ME PANCIT CANTON SWEET N SPICY 120g', NULL, NULL, NULL, NULL, 2, 1, 19.25, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(78, 'GROC-267366609975', '267366609975', '267366609975', NULL, NULL, 'MILO TWIN PACK', NULL, NULL, NULL, NULL, 2, 1, 16.66, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(79, 'GROC-268488116846', '268488116846', '268488116846', NULL, NULL, 'DIATAB', NULL, NULL, NULL, NULL, 2, 1, 7.80, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(80, 'GROC-281496569992', '281496569992', '281496569992', NULL, NULL, 'NEUROBION', NULL, NULL, NULL, NULL, 2, 1, 32.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(81, 'GROC-290938137477', '290938137477', '290938137477', NULL, NULL, 'NOVA FUNSIZE', NULL, NULL, NULL, NULL, 2, 1, 8.25, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(82, 'GROC-291653179490', '291653179490', '291653179490', NULL, NULL, 'SELECTA FORT.FILLED MILK', NULL, NULL, NULL, NULL, 2, 1, 66.25, 25.00, 48.00, 48.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(83, 'GROC-298184620668', '298184620668', '298184620668', NULL, NULL, 'SISTER PINK', NULL, NULL, NULL, NULL, 2, 1, 26.75, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(84, 'GROC-298885543792', '298885543792', '298885543792', NULL, NULL, 'ERCEFLORA GUT DEFENSE', NULL, NULL, NULL, NULL, 2, 1, 43.40, 25.00, 56.00, 56.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(85, 'GROC-300875116753', '300875116753', '300875116753', NULL, NULL, 'LACTUM 6-12 MONTHS 350g', NULL, NULL, NULL, NULL, 2, 1, 264.00, 25.00, 289.00, 289.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(86, 'GROC-302831357668', '302831357668', '302831357668', NULL, NULL, 'MOUNTAIN DEW', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(87, 'GROC-307887499485', '307887499485', '307887499485', NULL, NULL, 'MR.MLK  BLUE', NULL, NULL, NULL, NULL, 2, 1, 9.40, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(88, 'GROC-312621729841', '312621729841', '312621729841', NULL, NULL, 'LUCKY ME PANCIT CANTON XTRA HOT 120g', NULL, NULL, NULL, NULL, 2, 1, 19.25, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(89, 'GROC-324731785792', '324731785792', '324731785792', NULL, NULL, 'WILKINS PURE 7L', NULL, NULL, NULL, NULL, 2, 1, 240.00, 25.00, 98.00, 98.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(90, 'GROC-327465727793', '327465727793', '327465727793', NULL, NULL, 'GLUE STICK BIG', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(91, 'GROC-344296205832', '344296205832', '344296205832', NULL, NULL, 'GREAT TASTE PREMIUM 20g', NULL, NULL, NULL, NULL, 2, 1, 27.25, 25.00, 36.00, 36.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(92, 'GROC-3444555', '3444555', '3444555', NULL, NULL, 'DEL MONTE DRINK FOUR SEASON 220ML', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(93, 'GROC-348827380401', '348827380401', '348827380401', NULL, NULL, 'ALASKA 2IN1 CREMA ASADA 370ML', NULL, NULL, NULL, NULL, 2, 1, 49.25, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(94, 'GROC-354998700535', '354998700535', '354998700535', NULL, NULL, 'LUCKY ME BULALO 40g', NULL, NULL, NULL, NULL, 2, 1, 21.50, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(95, 'GROC-355073825235', '355073825235', '355073825235', NULL, NULL, 'ASSORTED CREATIONS 50g', NULL, NULL, NULL, NULL, 2, 1, 150.00, 25.00, 170.00, 170.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(96, 'GROC-373047651161', '373047651161', '373047651161', NULL, NULL, 'REBISCO CRACKERS 10s', NULL, NULL, NULL, NULL, 2, 1, 59.50, 25.00, 72.00, 72.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(97, 'GROC-392669485282', '392669485282', '392669485282', NULL, NULL, 'CURLY TOPS PER PC', NULL, NULL, NULL, NULL, 2, 1, 1.75, 25.00, 2.00, 2.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(98, 'GROC-398586465741', '398586465741', '398586465741', NULL, NULL, 'PEPSI', NULL, NULL, NULL, NULL, 2, 1, 16.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(99, 'GROC-413222164960', '413222164960', '413222164960', NULL, NULL, 'LUCKY 7 CORNED  CARNE NORTE 150G', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(100, 'GROC-415827938045', '415827938045', '415827938045', NULL, NULL, 'LADYs CHOICE MAYO 80ML', NULL, NULL, NULL, NULL, 2, 1, 34.50, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(101, 'GROC-420592450487', '420592450487', '420592450487', NULL, NULL, 'NESTOGEN 1-3YRS 110g', NULL, NULL, NULL, NULL, 2, 1, 51.68, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(102, 'GROC-423528338521', '423528338521', '423528338521', NULL, NULL, 'FLANAX 275', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 13.00, 13.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(103, 'GROC-446352469544', '446352469544', '446352469544', NULL, NULL, 'NEOZEP NON-DROWSY', NULL, NULL, NULL, NULL, 2, 1, 7.78, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(104, 'GROC-466044281872', '466044281872', '466044281872', NULL, NULL, 'SCOTCH TAPE WHITE 1/2 INCH', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 17.00, 17.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(105, 'GROC-4800011113937', '4800011113937', '4800011113937', NULL, NULL, 'BIODERM COOLNESS', NULL, NULL, NULL, NULL, 2, 1, 16.75, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(106, 'GROC-4800011121512', '4800011121512', '4800011121512', NULL, NULL, 'ETHYL ALCOHOL REG.150ML', NULL, NULL, NULL, NULL, 2, 1, 33.50, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(107, 'GROC-4800011121529', '4800011121529', '4800011121529', NULL, NULL, 'ETHYL ALCOHOL CASINO REGULAR 250ML', NULL, NULL, NULL, NULL, 2, 1, 46.50, 25.00, 52.00, 52.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(108, 'GROC-4800011121536', '4800011121536', '4800011121536', NULL, NULL, 'ETHLY CASINO   REG.500ML', NULL, NULL, NULL, NULL, 2, 1, 83.75, 25.00, 94.00, 94.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(109, 'GROC-4800011121550', '4800011121550', '4800011121550', NULL, NULL, 'ETHYL ALCOHOL FEMME 250ML', NULL, NULL, NULL, NULL, 2, 1, 48.25, 25.00, 54.25, 54.25, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(110, 'GROC-4800011121567', '4800011121567', '4800011121567', NULL, NULL, 'ETHLY ALCOHOL  CASINO FEMME 500ML', NULL, NULL, NULL, NULL, 2, 1, 90.25, 25.00, 99.00, 99.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(111, 'GROC-4800011121635', '4800011121635', '4800011121635', NULL, NULL, 'ETHYL ALCOHOL  MILD FRAG.500ML', NULL, NULL, NULL, NULL, 2, 1, 86.75, 25.00, 96.00, 96.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(112, 'GROC-4800011122205', '4800011122205', '4800011122205', NULL, NULL, 'ETHYL ALCOHOL  DUAL MOISTURIZER 60ML', NULL, NULL, NULL, NULL, 2, 1, 24.25, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(113, 'GROC-4800011132921', '4800011132921', '4800011132921', NULL, NULL, 'EFICASCENT EXTREME 25ml', NULL, NULL, NULL, NULL, 2, 1, 36.75, 25.00, 43.00, 43.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(114, 'GROC-4800011132938', '4800011132938', '4800011132938', NULL, NULL, 'EFFICSCENT OIL EXTREME 50ML', NULL, NULL, NULL, NULL, 2, 1, 72.00, 25.00, 80.00, 80.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(115, 'GROC-4800011133331', '4800011133331', '4800011133331', NULL, NULL, 'EFFICASCENT OIL 50ml', NULL, NULL, NULL, NULL, 2, 1, 41.00, 25.00, 48.00, 48.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(116, 'GROC-4800011133430', '4800011133430', '4800011133430', NULL, NULL, 'EFFICSCENT XTRA STRENGH 50ml', NULL, NULL, NULL, NULL, 2, 1, 59.25, 25.00, 68.00, 68.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(117, 'GROC-4800011139401', '4800011139401', '4800011139401', NULL, NULL, 'EFFICASCENT ROLL ON 3ML', NULL, NULL, NULL, NULL, 2, 1, 47.00, 25.00, 65.00, 65.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(118, 'GROC-4800011139418', '4800011139418', '4800011139418', NULL, NULL, 'EFFICASCENT ROLL ON 6ML', NULL, NULL, NULL, NULL, 2, 1, 75.60, 25.00, 86.00, 86.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(119, 'GROC-4800011149875', '4800011149875', '4800011149875', NULL, NULL, 'BIODERM INTENSE', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(120, 'GROC-4800011159034', '4800011159034', '4800011159034', NULL, NULL, 'MANZANILLA 50ML', NULL, NULL, NULL, NULL, 2, 1, 21.25, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(121, 'GROC-4800011159041', '4800011159041', '4800011159041', NULL, NULL, 'MANZANILLA 100ML', NULL, NULL, NULL, NULL, 2, 1, 39.25, 25.00, 48.00, 48.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(122, 'GROC-4800011178769', '4800011178769', '4800011178769', NULL, NULL, 'SULFUR W/MOISTURIZER 135G', NULL, NULL, NULL, NULL, 2, 1, 54.25, 25.00, 65.00, 65.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(123, 'GROC-4800011179063', '4800011179063', '4800011179063', NULL, NULL, 'SULFUR YELLOW 135G', NULL, NULL, NULL, NULL, 2, 1, 49.75, 25.00, 60.00, 60.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(124, 'GROC-4800011718545', '4800011718545', '4800011718545', NULL, NULL, 'ETHYL ALCOHOL  FEMME 60ML', NULL, NULL, NULL, NULL, 2, 1, 22.50, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(125, 'GROC-4800011736013', '4800011736013', '4800011736013', NULL, NULL, 'OMEGA PAIN KILLER  15ml', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(126, 'GROC-4800011736020', '4800011736020', '4800011736020', NULL, NULL, 'OMEGA PAIN KILLER 30ml', NULL, NULL, NULL, NULL, 2, 1, 32.00, 25.00, 39.00, 39.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(127, 'GROC-4800011782805', '4800011782805', '4800011782805', NULL, NULL, 'BIODERM PINK', NULL, NULL, NULL, NULL, 2, 1, 16.50, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(128, 'GROC-4800016052040', '4800016052040', '4800016052040', NULL, NULL, 'C2 APPLE 335ML', NULL, NULL, NULL, NULL, 2, 1, 25.75, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(129, 'GROC-4800016105098', '4800016105098', '4800016105098', NULL, NULL, 'CHIZ CURLS 55g', NULL, NULL, NULL, NULL, 2, 1, 20.50, 25.00, 26.00, 26.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(130, 'GROC-4800016105746', '4800016105746', '4800016105746', NULL, NULL, 'CHIZ CURLS', NULL, NULL, NULL, NULL, 2, 1, 7.50, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(131, 'GROC-4800016110528', '4800016110528', '4800016110528', NULL, NULL, 'MANG JUAN 90G', NULL, NULL, NULL, NULL, 2, 1, 23.75, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(132, 'GROC-4800016110542', '4800016110542', '4800016110542', NULL, NULL, 'MANG JUAN 26g', NULL, NULL, NULL, NULL, 2, 1, 7.50, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(133, 'GROC-4800016113055', '4800016113055', '4800016113055', NULL, NULL, 'DEW BERRY BLUE', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(134, 'GROC-4800016552120', '4800016552120', '4800016552120', NULL, NULL, 'NISSIN CHICKEN CUP NOODLES 40g', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(135, 'GROC-4800016555985', '4800016555985', '4800016555985', NULL, NULL, 'PAYLESS XTRABIG KALAMANSI 130g', NULL, NULL, NULL, NULL, 2, 1, 18.25, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(136, 'GROC-4800016555992', '4800016555992', '4800016555992', NULL, NULL, 'PAYLESS XTRABIG ORIGINAL 125g', NULL, NULL, NULL, NULL, 2, 1, 18.25, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(137, 'GROC-4800016556807', '4800016556807', '4800016556807', NULL, NULL, 'PAYLESS XTRABIG XTRA HOT 130g', NULL, NULL, NULL, NULL, 2, 1, 18.25, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(138, 'GROC-4800016604225', '4800016604225', '4800016604225', NULL, NULL, 'NOVA BBQ FLAVOR 38g', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 21.00, 21.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(139, 'GROC-4800016604232', '4800016604232', '4800016604232', NULL, NULL, 'NOVA BBQ FLAVOR 78g', NULL, NULL, NULL, NULL, 2, 1, 36.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(140, 'GROC-4800016633621', '4800016633621', '4800016633621', NULL, NULL, 'PIATTOS NACHO 40g', NULL, NULL, NULL, NULL, 2, 1, 16.75, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(141, 'GROC-4800016633799', '4800016633799', '4800016633799', NULL, NULL, 'PIATTOS BBQ 85G', NULL, NULL, NULL, NULL, 2, 1, 35.25, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(142, 'GROC-4800016641008', '4800016641008', '4800016641008', NULL, NULL, 'CHIPPY CHILI CHEESE 27g', NULL, NULL, NULL, NULL, 2, 1, 7.50, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(143, 'GROC-4800016641503', '4800016641503', '4800016641503', NULL, NULL, 'CHIPPY CHILI CHEESE 108g', NULL, NULL, NULL, NULL, 2, 1, 25.50, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(144, 'GROC-4800016642029', '4800016642029', '4800016642029', NULL, NULL, 'GHIPPY RED', NULL, NULL, NULL, NULL, 2, 1, 7.00, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(145, 'GROC-4800016643095', '4800016643095', '4800016643095', NULL, NULL, 'CHIPPY RED 108g', NULL, NULL, NULL, NULL, 2, 1, 25.50, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(146, 'GROC-4800016644504', '4800016644504', '4800016644504', NULL, NULL, 'PIATTOS CHEESE 85g', NULL, NULL, NULL, NULL, 2, 1, 34.75, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(147, 'GROC-4800016644801', '4800016644801', '4800016644801', NULL, NULL, 'PIATTOS CHEESE 40g', NULL, NULL, NULL, NULL, 2, 1, 16.75, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(148, 'GROC-4800016652035', '4800016652035', '4800016652035', NULL, NULL, 'MR CHIPS 24g', NULL, NULL, NULL, NULL, 2, 1, 6.25, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(149, 'GROC-4800016653094', '4800016653094', '4800016653094', NULL, NULL, 'MR CHIPS 98G', NULL, NULL, NULL, NULL, 2, 1, 24.75, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(150, 'GROC-4800016661099', '4800016661099', '4800016661099', NULL, NULL, 'ROOLER COASTER085g', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(151, 'GROC-4800016663505', '4800016663505', '4800016663505', NULL, NULL, 'NOVA 78g', NULL, NULL, NULL, NULL, 2, 1, 36.25, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(152, 'GROC-4800016663802', '4800016663802', '4800016663802', NULL, NULL, 'NOVA CHEDDAR 42g', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 21.00, 21.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(153, 'GROC-4800016665271', '4800016665271', '4800016665271', NULL, NULL, 'PIATTOS ROAST BEEF', NULL, NULL, NULL, NULL, 2, 1, 16.75, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(154, 'GROC-4800017901903', '4800017901903', '4800017901903', NULL, NULL, 'RAM TOMATO SAUCE 200g', NULL, NULL, NULL, NULL, 2, 1, 21.00, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(155, 'GROC-4800017907707', '4800017907707', '4800017907707', NULL, NULL, 'TOMATO  PASTE 70g', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 17.00, 17.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(156, 'GROC-4800017938107', '4800017938107', '4800017938107', NULL, NULL, 'RAM TOMATO  PASTE 150g', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(157, 'GROC-4800017984500', '4800017984500', '4800017984500', NULL, NULL, 'RAM TOMATO  SAUCE 115g', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(158, 'GROC-4800017998705', '4800017998705', '4800017998705', NULL, NULL, 'MITRA COOKING OIL 485ML', NULL, NULL, NULL, NULL, 2, 1, 74.80, 25.00, 78.00, 78.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(159, 'GROC-4800024555489', '4800024555489', '4800024555489', NULL, NULL, 'DEL MONTE ORIGINAL STYLE TOMATO SAUCE 115g', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(160, 'GROC-4800024558268', '4800024558268', '4800024558268', NULL, NULL, 'TODAYS  MIXED FRUITS 836G', NULL, NULL, NULL, NULL, 2, 1, 85.00, 25.00, 95.00, 95.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(161, 'GROC-4800024561015', '4800024561015', '4800024561015', NULL, NULL, 'RAM TOMATO PASTE 70g', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 21.00, 21.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(162, 'GROC-4800024574350', '4800024574350', '4800024574350', NULL, NULL, 'DEL MONTE PINEAPPLE CHUNKS 200g', NULL, NULL, NULL, NULL, 2, 1, 29.00, 25.00, 34.00, 34.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(163, 'GROC-4800024575487', '4800024575487', '4800024575487', NULL, NULL, 'DM FILLIPINO STYLE SPAG,SAUCE 250g', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(164, 'GROC-4800024582478', '4800024582478', '4800024582478', NULL, NULL, 'DEL MONTE HOT&SPICY KETCHUP 320g', NULL, NULL, NULL, NULL, 2, 1, 33.25, 25.00, 39.00, 39.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(165, 'GROC-4800024587442', '4800024587442', '4800024587442', NULL, NULL, 'MR. MILK BLUEBERRY', NULL, NULL, NULL, NULL, 2, 1, 11.00, 25.00, 13.00, 13.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(166, 'GROC-4800046000738', '4800046000738', '4800046000738', NULL, NULL, 'VIVALYTE APPLE 250ml', NULL, NULL, NULL, NULL, 2, 1, 55.00, 25.00, 60.00, 60.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(167, 'GROC-4800047840043', '4800047840043', '4800047840043', NULL, NULL, 'ZONROX ORIGINAL 100ML', NULL, NULL, NULL, NULL, 2, 1, 9.75, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(168, 'GROC-4800047840296', '4800047840296', '4800047840296', NULL, NULL, 'ZONROX LEMON 100ML', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(169, 'GROC-4800047840555', '4800047840555', '4800047840555', NULL, NULL, 'ZONROX FLORAL 250ML', NULL, NULL, NULL, NULL, 2, 1, 16.75, 25.00, 21.00, 21.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(170, 'GROC-4800047841378', '4800047841378', '4800047841378', NULL, NULL, 'DEL LAVANDER', NULL, NULL, NULL, NULL, 2, 1, 4.25, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(171, 'GROC-4800047841712', '4800047841712', '4800047841712', NULL, NULL, 'ZONROX COLORSAFE  BLOSSOM FRESH 450ML', NULL, NULL, NULL, NULL, 2, 1, 39.75, 25.00, 49.00, 49.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(172, 'GROC-4800047841729', '4800047841729', '4800047841729', NULL, NULL, 'ZONROX COLORSAFE 225ML', NULL, NULL, NULL, NULL, 2, 1, 26.00, 25.00, 32.00, 32.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(173, 'GROC-4800047841781', '4800047841781', '4800047841781', NULL, NULL, 'ZONROX COLORSAFE 95ML', NULL, NULL, NULL, NULL, 2, 1, 12.75, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(174, 'GROC-4800060008475', '4800060008475', '4800060008475', NULL, NULL, 'PURITY COTTON BALLS 50BALLS', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(175, 'GROC-4800064630023', '4800064630023', '4800064630023', NULL, NULL, 'LADY PILLS', NULL, NULL, NULL, NULL, 2, 1, 50.00, 25.00, 57.00, 57.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(176, 'GROC-4800064630108', '4800064630108', '4800064630108', NULL, NULL, 'DAPHNE PILLS', NULL, NULL, NULL, NULL, 2, 1, 150.00, 25.00, 170.00, 170.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(177, 'GROC-4800067113028', '4800067113028', '4800067113028', NULL, NULL, 'WIPE COTTON 45g', NULL, NULL, NULL, NULL, 2, 1, 23.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(178, 'GROC-4800067116449', '4800067116449', '4800067116449', NULL, NULL, 'CLEENE COTTON BALLS 50 BALLS', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(179, 'GROC-4800067450765', '4800067450765', '4800067450765', NULL, NULL, 'RHEA SUPERSCENT OIL 50ml', NULL, NULL, NULL, NULL, 2, 1, 48.00, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(180, 'GROC-4800067453513', '4800067453513', '4800067453513', NULL, NULL, 'RHEA HYDROGEN PEROXIDE 10 VOLUMES', NULL, NULL, NULL, NULL, 2, 1, 29.00, 25.00, 34.00, 34.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(181, 'GROC-4800067453544', '4800067453544', '4800067453544', NULL, NULL, 'RHEA HYDROGEN PEROXIDE 20 VOLUMES', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(182, 'GROC-4800086034670', '4800086034670', '4800086034670', NULL, NULL, 'CORNETTO COOKIES DREAM', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(183, 'GROC-4800086035943', '4800086035943', '4800086035943', NULL, NULL, 'SELECTA COFFEE CRAMBLE 1.25L', NULL, NULL, NULL, NULL, 2, 1, 225.00, 25.00, 280.00, 280.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(184, 'GROC-4800086040886', '4800086040886', '4800086040886', NULL, NULL, 'SELECTA ROCKY ROAD 750ML', NULL, NULL, NULL, NULL, 2, 1, 134.10, 25.00, 170.00, 170.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(185, 'GROC-4800086043306', '4800086043306', '4800086043306', NULL, NULL, 'CORNETTO VANILLA', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(186, 'GROC-4800086045973', '4800086045973', '4800086045973', NULL, NULL, 'SELECTA WATERMELON SLICE', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(187, 'GROC-4800086047717', '4800086047717', '4800086047717', NULL, NULL, 'SELECTA CHOCO-KESO-UBE-MANGO 1.25ML', NULL, NULL, NULL, NULL, 2, 1, 134.00, 25.00, 200.00, 200.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(188, 'GROC-4800086049674', '4800086049674', '4800086049674', NULL, NULL, 'SELECTA 3N1 CHOCO-KESO-UBE  750ML', NULL, NULL, NULL, NULL, 2, 1, 89.10, 25.00, 100.00, 100.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(189, 'GROC-4800086050328', '4800086050328', '4800086050328', NULL, NULL, 'SELECTA UBE-MANGO-AVOCADO 750ML', NULL, NULL, NULL, NULL, 2, 1, 89.10, 25.00, 100.00, 100.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(190, 'GROC-4800086050595', '4800086050595', '4800086050595', NULL, NULL, 'ICE POP', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(191, 'GROC-4800086050632', '4800086050632', '4800086050632', NULL, NULL, 'SELECTA RAINBOW POP', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(192, 'GROC-4800086134325', '4800086134325', '4800086134325', NULL, NULL, 'CORNETTO  CHOCO', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(193, 'GROC-4800092113338', '4800092113338', '4800092113338', NULL, NULL, 'REBISCO CRACKERS PER PC', NULL, NULL, NULL, NULL, 2, 1, 7.00, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(194, 'GROC-4800092550904', '4800092550904', '4800092550904', NULL, NULL, 'FUDGE BAR', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(195, 'GROC-4800110010304', '4800110010304', '4800110010304', NULL, NULL, 'BLUE BAY  MECHADO 155G', NULL, NULL, NULL, NULL, 2, 1, 32.00, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(196, 'GROC-4800110010335', '4800110010335', '4800110010335', NULL, NULL, 'BLUE BAY', NULL, NULL, NULL, NULL, 2, 1, 29.25, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(197, 'GROC-4800119213102', '4800119213102', '4800119213102', NULL, NULL, 'MAXIPEEL #2 15ML', NULL, NULL, NULL, NULL, 2, 1, 29.00, 25.00, 36.00, 36.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(198, 'GROC-4800119213119', '4800119213119', '4800119213119', NULL, NULL, 'MAXIPEEL #3 15ML', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(199, 'GROC-4800119214000', '4800119214000', '4800119214000', NULL, NULL, 'MAXI PEEL #1 15ML', NULL, NULL, NULL, NULL, 2, 1, 28.00, 25.00, 34.00, 34.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(200, 'GROC-4800135000311', '4800135000311', '4800135000311', NULL, NULL, 'MYRA E', NULL, NULL, NULL, NULL, 2, 1, 11.81, 25.00, 13.00, 13.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(201, 'GROC-4800135000328', '4800135000328', '4800135000328', NULL, NULL, 'MYRA E BOTTLE', NULL, NULL, NULL, NULL, 2, 1, 347.73, 25.00, 375.00, 375.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(202, 'GROC-4800135005200', '4800135005200', '4800135005200', NULL, NULL, 'GYNE PRO FEMININE WASH 60ML', NULL, NULL, NULL, NULL, 2, 1, 109.00, 25.00, 120.00, 120.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(203, 'GROC-4800140001082', '4800140001082', '4800140001082', NULL, NULL, 'BACTIDOL 60ML', NULL, NULL, NULL, NULL, 2, 1, 125.30, 25.00, 145.00, 145.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(204, 'GROC-4800147300102', '4800147300102', '4800147300102', NULL, NULL, 'CUTICLE TINT 30ml', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(205, 'GROC-4800147300355', '4800147300355', '4800147300355', NULL, NULL, 'NAIL CUTICLE REMOVER 60ml', NULL, NULL, NULL, NULL, 2, 1, 12.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(206, 'GROC-4800153151187', '4800153151187', '4800153151187', NULL, NULL, 'BONNA 0-6 MONTHS 150g', NULL, NULL, NULL, NULL, 2, 1, 115.00, 25.00, 130.00, 130.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(207, 'GROC-4800153151194', '4800153151194', '4800153151194', NULL, NULL, 'BONNA 6-12 MONTHS 150g', NULL, NULL, NULL, NULL, 2, 1, 115.00, 25.00, 135.00, 135.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(208, 'GROC-4800153151231', '4800153151231', '4800153151231', NULL, NULL, 'BONNA 0-6 MONTHS 350g', NULL, NULL, NULL, NULL, 2, 1, 260.00, 25.00, 290.00, 290.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(209, 'GROC-4800153151248', '4800153151248', '4800153151248', NULL, NULL, 'BONNA 6-12 MONTHS 350g', NULL, NULL, NULL, NULL, 2, 1, 264.00, 25.00, 289.00, 289.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(210, 'GROC-4800153151262', '4800153151262', '4800153151262', NULL, NULL, 'BONAKID 3+ 350g', NULL, NULL, NULL, NULL, 2, 1, 265.00, 25.00, 290.00, 290.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(211, 'GROC-4800194104982', '4800194104982', '4800194104982', NULL, NULL, 'ONION RINGS', NULL, NULL, NULL, NULL, 2, 1, 7.00, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(212, 'GROC-4800194116114', '4800194116114', '4800194116114', NULL, NULL, 'OLE', NULL, NULL, NULL, NULL, 2, 1, 7.00, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(213, 'GROC-4800194116619', '4800194116619', '4800194116619', NULL, NULL, 'FISH CRACKER 24G', NULL, NULL, NULL, NULL, 2, 1, 7.75, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(214, 'GROC-4800194152891', '4800194152891', '4800194152891', NULL, NULL, 'MARTYS 26g', NULL, NULL, NULL, NULL, 2, 1, 7.00, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(215, 'GROC-4800194177146', '4800194177146', '4800194177146', NULL, NULL, 'FOSH CRACKER 90g', NULL, NULL, NULL, NULL, 2, 1, 23.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(216, 'GROC-4800249005776', '4800249005776', '4800249005776', NULL, NULL, 'BINGO CORNED BEEF 150G', NULL, NULL, NULL, NULL, 2, 1, 21.00, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(217, 'GROC-4800249006636', '4800249006636', '4800249006636', NULL, NULL, 'SAN MARINO CHILI CORN TUNA 150G', NULL, NULL, NULL, NULL, 2, 1, 37.00, 25.00, 42.00, 42.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(218, 'GROC-4800261123717', '4800261123717', '4800261123717', NULL, NULL, 'KLONTAR(GENTAMICIN SULFATE)', NULL, NULL, NULL, NULL, 2, 1, 99.00, 25.00, 210.00, 210.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(219, 'GROC-4800274300020', '4800274300020', '4800274300020', NULL, NULL, 'QUAKER CHOCOLATE 500G', NULL, NULL, NULL, NULL, 2, 1, 129.00, 25.00, 140.00, 140.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(220, 'GROC-4800301905822', '4800301905822', '4800301905822', NULL, NULL, 'NUEROLEM PLUS', NULL, NULL, NULL, NULL, 2, 1, 2.10, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(221, 'GROC-4800308560857', '4800308560857', '4800308560857', NULL, NULL, 'ZYKAST(MONTELUKAST)', NULL, NULL, NULL, NULL, 2, 1, 28.30, 25.00, 36.00, 36.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(222, 'GROC-4800318001562', '4800318001562', '4800318001562', NULL, NULL, 'CENTRUM ADVANCE (MVM+MINERALS)', NULL, NULL, NULL, NULL, 2, 1, 10.04, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(223, 'GROC-4800318001609', '4800318001609', '4800318001609', NULL, NULL, 'CENTRUM SILVER ADVANCE(MVM+MINERALS)', NULL, NULL, NULL, NULL, 2, 1, 12.75, 25.00, 14.00, 14.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL);
INSERT INTO `products` (`id`, `sku`, `barcode`, `piece_barcode`, `pack_barcode`, `case_barcode`, `product_name`, `brand`, `default_supplier_id`, `product_size`, `image_url`, `category_id`, `unit_id`, `cost_price`, `retail_markup`, `sell_price`, `piece_price`, `discounted_retail_price`, `wholesale_price`, `wholesale_markup`, `case_price`, `pack_price`, `pieces_per_pack`, `pieces_per_case`, `min_wholesale_qty`, `vat_rate`, `is_medicine`, `is_rx`, `is_regulated`, `requires_batch`, `track_expiry`, `min_stock`, `reorder_level`, `expiry_date`, `is_active`, `created_at`, `updated_at`) VALUES
(224, 'GROC-4800318001890', '4800318001890', '4800318001890', NULL, NULL, 'RUBITUSSIN DM 60ml', NULL, NULL, NULL, NULL, 2, 1, 135.50, 25.00, 155.00, 155.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(225, 'GROC-4800318001951', '4800318001951', '4800318001951', NULL, NULL, 'STRESSTAB', NULL, NULL, NULL, NULL, 2, 1, 10.53, 25.00, 13.00, 13.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(226, 'GROC-4800318002415', '4800318002415', '4800318002415', NULL, NULL, 'CALTRATE ADVANCE(CHOLECALCIFEROL+MINERALS)', NULL, NULL, NULL, NULL, 2, 1, 8.72, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(227, 'GROC-4800318002422', '4800318002422', '4800318002422', NULL, NULL, 'CALTRATE SILVER ADVANCE(CHOLECALCIFEROL +MINERALS)', NULL, NULL, NULL, NULL, 2, 1, 10.55, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(228, 'GROC-4800344001420', '4800344001420', '4800344001420', NULL, NULL, 'SILVERS SWAN SOY SAUCE 385ML', NULL, NULL, NULL, NULL, 2, 1, 24.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(229, 'GROC-4800344001949', '4800344001949', '4800344001949', NULL, NULL, 'SILVERS SWAN SOY SAUCE 200ML', NULL, NULL, NULL, NULL, 2, 1, 9.75, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(230, 'GROC-4800344004421', '4800344004421', '4800344004421', NULL, NULL, 'SILVERA SWAN VINEGAR 385ML', NULL, NULL, NULL, NULL, 2, 1, 19.25, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(231, 'GROC-4800344004940', '4800344004940', '4800344004940', NULL, NULL, 'SILVERS SWAN VINEGAR 200ML', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(232, 'GROC-4800344009969', '4800344009969', '4800344009969', NULL, NULL, 'SILVER SWAN PATIS', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(233, 'GROC-4800361314053', '4800361314053', '4800361314053', NULL, NULL, 'BEARBRAND JUNIOR1+ 400g', NULL, NULL, NULL, NULL, 2, 1, 230.00, 25.00, 267.00, 267.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(234, 'GROC-4800361348607', '4800361348607', '4800361348607', NULL, NULL, 'NESTOGEN 0-6 MOS 340g', NULL, NULL, NULL, NULL, 2, 1, 187.42, 25.00, 213.00, 213.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(235, 'GROC-4800361348645', '4800361348645', '4800361348645', NULL, NULL, 'NESTOGEN 6-12 MONTHS 340g', NULL, NULL, NULL, NULL, 2, 1, 195.00, 25.00, 215.00, 215.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(236, 'GROC-4800361348706', '4800361348706', '4800361348706', NULL, NULL, 'NESTOGEN 1-3YRS 340g', NULL, NULL, NULL, NULL, 2, 1, 187.42, 25.00, 220.00, 220.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(237, 'GROC-4800361373500', '4800361373500', '4800361373500', NULL, NULL, 'NIDO SCHOOLAGE 5+ 370g', NULL, NULL, NULL, NULL, 2, 1, 250.00, 25.00, 270.00, 270.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(238, 'GROC-4800361373524', '4800361373524', '4800361373524', NULL, NULL, 'NIDO TODDLER 3+ 370g', NULL, NULL, NULL, NULL, 2, 1, 255.00, 25.00, 275.00, 275.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(239, 'GROC-4800361378376', '4800361378376', '4800361378376', NULL, NULL, 'NESTOGEN 0-6 MONTHS 135g', NULL, NULL, NULL, NULL, 2, 1, 77.00, 25.00, 86.00, 86.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(240, 'GROC-4800361378390', '4800361378390', '4800361378390', NULL, NULL, 'NESTOGEN 6-12 MONTHS 135g', NULL, NULL, NULL, NULL, 2, 1, 79.00, 25.00, 89.00, 89.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(241, 'GROC-4800361379373', '4800361379373', '4800361379373', NULL, NULL, 'ADULT PLUS BEAR BRAND 300G', NULL, NULL, NULL, NULL, 2, 1, 125.10, 25.00, 145.00, 145.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(242, 'GROC-4800361388047', '4800361388047', '4800361388047', NULL, NULL, 'BEARBRAND FORTIFIED  840g', NULL, NULL, NULL, NULL, 2, 1, 295.00, 25.00, 310.00, 310.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(243, 'GROC-4800361388313', '4800361388313', '4800361388313', NULL, NULL, 'CHUCKIE 180ML', NULL, NULL, NULL, NULL, 2, 1, 19.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(244, 'GROC-4800361388337', '4800361388337', '4800361388337', NULL, NULL, 'BEARBRAND 1210g', NULL, NULL, NULL, NULL, 2, 1, 440.00, 25.00, 465.00, 465.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(245, 'GROC-4800361388771', '4800361388771', '4800361388771', NULL, NULL, 'BEAR BRAND 680g', NULL, NULL, NULL, NULL, 2, 1, 237.00, 25.00, 275.00, 275.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(246, 'GROC-4800361393058', '4800361393058', '4800361393058', NULL, NULL, 'NIDO FORTIGROW 370g', NULL, NULL, NULL, NULL, 2, 1, 210.00, 25.00, 220.00, 220.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(247, 'GROC-4800361393492', '4800361393492', '4800361393492', NULL, NULL, 'BEAR BRAND CHOCO 300g', NULL, NULL, NULL, NULL, 2, 1, 105.08, 25.00, 130.00, 130.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(248, 'GROC-4800361410892', '4800361410892', '4800361410892', NULL, NULL, 'BEAR BRAND 300g', NULL, NULL, NULL, NULL, 2, 1, 120.00, 25.00, 125.00, 125.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(249, 'GROC-4800361410915', '4800361410915', '4800361410915', NULL, NULL, 'BEARBRAND JUNIOR1+', NULL, NULL, NULL, NULL, 2, 1, 350.00, 25.00, 380.00, 380.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(250, 'GROC-4800361418034', '4800361418034', '4800361418034', NULL, NULL, 'MILO 600G', NULL, NULL, NULL, NULL, 2, 1, 168.75, 25.00, 198.00, 198.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(251, 'GROC-4800361421959', '4800361421959', '4800361421959', NULL, NULL, 'MILO 150G', NULL, NULL, NULL, NULL, 2, 1, 45.25, 25.00, 58.00, 58.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(252, 'GROC-4800361428545', '4800361428545', '4800361428545', NULL, NULL, 'NESTOGEN CLASSIC 110g', NULL, NULL, NULL, NULL, 2, 1, 55.00, 25.00, 60.00, 60.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(253, 'GROC-4800365101208', '4800365101208', '4800365101208', NULL, NULL, 'SUPER CRUNCH', NULL, NULL, NULL, NULL, 2, 1, 10.25, 25.00, 13.00, 13.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(254, 'GROC-4800488011330', '4800488011330', '4800488011330', NULL, NULL, 'CHARMEE PANTYLINERS VIOLET', NULL, NULL, NULL, NULL, 2, 1, 25.25, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(255, 'GROC-4800488011415', '4800488011415', '4800488011415', NULL, NULL, 'CHARMEE YELLOW 8+1', NULL, NULL, NULL, NULL, 2, 1, 25.95, 25.00, 32.00, 32.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(256, 'GROC-4800488011484', '4800488011484', '4800488011484', NULL, NULL, 'CHARMEE PINK COTTONY', NULL, NULL, NULL, NULL, 2, 1, 25.15, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(257, 'GROC-4800488029922', '4800488029922', '4800488029922', NULL, NULL, 'EQ PLUS (ECONOMY) 4s', NULL, NULL, NULL, NULL, 2, 1, 26.50, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(258, 'GROC-4800488029939', '4800488029939', '4800488029939', NULL, NULL, 'EQ PLUS DIAPER 4s', NULL, NULL, NULL, NULL, 2, 1, 34.00, 25.00, 39.00, 39.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(259, 'GROC-4800488029946', '4800488029946', '4800488029946', NULL, NULL, 'EQ PLUS DIAPER XL 4s', NULL, NULL, NULL, NULL, 2, 1, 36.25, 25.00, 44.00, 44.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(260, 'GROC-4800488070016', '4800488070016', '4800488070016', NULL, NULL, 'CARESS MEDIUM ADULT DIAPER  10 PADS', NULL, NULL, NULL, NULL, 2, 1, 182.00, 25.00, 195.00, 195.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(261, 'GROC-4800488070023', '4800488070023', '4800488070023', NULL, NULL, 'CARESS MEDIUM 1 PAD', NULL, NULL, NULL, NULL, 2, 1, 17.80, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(262, 'GROC-4800488070030', '4800488070030', '4800488070030', NULL, NULL, 'CARESS  ADULT DIAPER 10 Pds', NULL, NULL, NULL, NULL, 2, 1, 198.75, 25.00, 225.00, 225.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(263, 'GROC-4800488070283', '4800488070283', '4800488070283', NULL, NULL, 'CARESS ADULT DIAPER XL 10 PADS', NULL, NULL, NULL, NULL, 2, 1, 298.75, 25.00, 329.00, 329.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(264, 'GROC-4800488070481', '4800488070481', '4800488070481', NULL, NULL, 'CHARMEE MENSTRUAL PADS  MED', NULL, NULL, NULL, NULL, 2, 1, 57.65, 25.00, 60.00, 60.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(265, 'GROC-4800488114772', '4800488114772', '4800488114772', NULL, NULL, 'CHARMEE PANTYLINERS 20+2', NULL, NULL, NULL, NULL, 2, 1, 19.75, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(266, 'GROC-4800488958147', '4800488958147', '4800488958147', NULL, NULL, 'NURSY BABY WIPES UNSCENTED 66 WIPES', NULL, NULL, NULL, NULL, 2, 1, 49.00, 25.00, 80.00, 80.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(267, 'GROC-4800488958604', '4800488958604', '4800488958604', NULL, NULL, 'CHARMEE GO GIRL PANTYLINER 8s', NULL, NULL, NULL, NULL, 2, 1, 9.75, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(268, 'GROC-4800488958994', '4800488958994', '4800488958994', NULL, NULL, 'EQ DRY XL 14s', NULL, NULL, NULL, NULL, 2, 1, 175.00, 25.00, 190.00, 190.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(269, 'GROC-4800488959236', '4800488959236', '4800488959236', NULL, NULL, 'CARESS LARGE 2 PAD', NULL, NULL, NULL, NULL, 2, 1, 39.75, 25.00, 53.00, 53.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(270, 'GROC-4800488960201', '4800488960201', '4800488960201', NULL, NULL, 'CHARMEE DRYNET 8+1 PADS', NULL, NULL, NULL, NULL, 2, 1, 27.75, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(271, 'GROC-4800488960294', '4800488960294', '4800488960294', NULL, NULL, 'EQ PANTS LARGE 10s', NULL, NULL, NULL, NULL, 2, 1, 84.50, 25.00, 110.00, 110.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(272, 'GROC-4800488960300', '4800488960300', '4800488960300', NULL, NULL, 'EQ PANTS XL 10s', NULL, NULL, NULL, NULL, 2, 1, 92.25, 25.00, 115.00, 115.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(273, 'GROC-4800488960775', '4800488960775', '4800488960775', NULL, NULL, 'CHARMEE MENSTRUAL PANTS LARGE', NULL, NULL, NULL, NULL, 2, 1, 61.00, 25.00, 69.00, 69.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(274, 'GROC-4800488961451', '4800488961451', '4800488961451', NULL, NULL, 'EQ PANTS MEDIUM 4s', NULL, NULL, NULL, NULL, 2, 1, 30.50, 25.00, 36.00, 36.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(275, 'GROC-4800488961468', '4800488961468', '4800488961468', NULL, NULL, 'EQ PANTS LARGE 4s', NULL, NULL, NULL, NULL, 2, 1, 34.50, 25.00, 39.00, 39.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(276, 'GROC-4800488961932', '4800488961932', '4800488961932', NULL, NULL, 'EQ PANTS XL 4s', NULL, NULL, NULL, NULL, 2, 1, 37.75, 25.00, 45.00, 45.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(277, 'GROC-4800488962236', '4800488962236', '4800488962236', NULL, NULL, 'CHARMEE PANTYLINERS 40+2', NULL, NULL, NULL, NULL, 2, 1, 34.75, 25.00, 39.00, 39.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(278, 'GROC-4800488964827', '4800488964827', '4800488964827', NULL, NULL, 'CHARMEE ULTRA THIN  6 PADS', NULL, NULL, NULL, NULL, 2, 1, 23.00, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(279, 'GROC-4800519181063', '4800519181063', '4800519181063', NULL, NULL, 'MARSMALLOW 40g', NULL, NULL, NULL, NULL, 2, 1, 11.25, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(280, 'GROC-4800519181810', '4800519181810', '4800519181810', NULL, NULL, 'MARSMALLOW  40G', NULL, NULL, NULL, NULL, 2, 1, 11.25, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(281, 'GROC-4800552888066', '4800552888066', '4800552888066', NULL, NULL, 'CHIPS DELIGHT CHOCO CHIPS 20g', NULL, NULL, NULL, NULL, 2, 1, 7.80, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(282, 'GROC-4800552888226', '4800552888226', '4800552888226', NULL, NULL, 'CHIPS DELIGHT BROWNIES 28g', NULL, NULL, NULL, NULL, 2, 1, 10.75, 25.00, 13.00, 13.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(283, 'GROC-4800552888615', '4800552888615', '4800552888615', NULL, NULL, 'CHIPS DELIGHT RAINBOW 20g', NULL, NULL, NULL, NULL, 2, 1, 8.11, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(284, 'GROC-4800557022014', '4800557022014', '4800557022014', NULL, NULL, 'CRAYOLA 16 COLOR', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(285, 'GROC-4800557022045', '4800557022045', '4800557022045', NULL, NULL, 'CRAYOLA 8COLORS', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(286, 'GROC-4800573050190', '4800573050190', '4800573050190', NULL, NULL, 'HIVENT (SALBUTAMOL)', NULL, NULL, NULL, NULL, 2, 1, 11.00, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(287, 'GROC-4800573055195', '4800573055195', '4800573055195', NULL, NULL, 'HIVENT PLUS(IPRATOPRIUM+SALBU)', NULL, NULL, NULL, NULL, 2, 1, 16.26, 25.00, 21.00, 21.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(288, 'GROC-4800575144293', '4800575144293', '4800575144293', NULL, NULL, 'ALASKA CREM ASADA 150ML', NULL, NULL, NULL, NULL, 2, 1, 24.25, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(289, 'GROC-4800575884007', '4800575884007', '4800575884007', NULL, NULL, 'ALPINE 360ML', NULL, NULL, NULL, NULL, 2, 1, 67.95, 25.00, 71.00, 71.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(290, 'GROC-4800575884502', '4800575884502', '4800575884502', NULL, NULL, 'ALPINE 140ML', NULL, NULL, NULL, NULL, 2, 1, 38.95, 25.00, 43.00, 43.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(291, 'GROC-4800602087937', '4800602087937', '4800602087937', NULL, NULL, 'WILKINS DISTILLED 1LITER', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(292, 'GROC-4800631000488', '4800631000488', '4800631000488', NULL, NULL, 'BOY BAWANG MIX NUTS GARLIC FLAVOR', NULL, NULL, NULL, NULL, 2, 1, 36.50, 25.00, 39.00, 39.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(293, 'GROC-4800631001867', '4800631001867', '4800631001867', NULL, NULL, 'BOY BAWANG SNACK MIX', NULL, NULL, NULL, NULL, 2, 1, 22.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(294, 'GROC-4800631001928', '4800631001928', '4800631001928', NULL, NULL, 'BOY  BAWANG ASSORTED NUTS 85g', NULL, NULL, NULL, NULL, 2, 1, 22.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(295, 'GROC-4800818806858', '4800818806858', '4800818806858', NULL, NULL, 'CHOCQUIK', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(296, 'GROC-4800888169709', '4800888169709', '4800888169709', NULL, NULL, 'SUNSILK GREEN', NULL, NULL, NULL, NULL, 2, 1, 6.20, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(297, 'GROC-4800888169716', '4800888169716', '4800888169716', NULL, NULL, 'SUNSILK PINK', NULL, NULL, NULL, NULL, 2, 1, 6.20, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(298, 'GROC-4800888218377', '4800888218377', '4800888218377', NULL, NULL, 'KNORR LIQUID SEASONING CHILI 130ml', NULL, NULL, NULL, NULL, 2, 1, 62.65, 25.00, 70.00, 70.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(299, 'GROC-4800888218544', '4800888218544', '4800888218544', NULL, NULL, 'SURF SUNFRESH', NULL, NULL, NULL, NULL, 2, 1, 6.80, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(300, 'GROC-4801010503224', '4801010503224', '4801010503224', NULL, NULL, 'JOHNSONS BABY OIL LITE 50ml', NULL, NULL, NULL, NULL, 2, 1, 55.00, 25.00, 62.00, 62.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(301, 'GROC-4801668100264', '4801668100264', '4801668100264', NULL, NULL, 'MANG TOMAS 325g', NULL, NULL, NULL, NULL, 2, 1, 39.00, 25.00, 49.00, 49.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(302, 'GROC-4801668100295', '4801668100295', '4801668100295', NULL, NULL, 'PAPA KETCHUP', NULL, NULL, NULL, NULL, 2, 1, 26.25, 25.00, 32.00, 32.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(303, 'GROC-4801668500286', '4801668500286', '4801668500286', NULL, NULL, 'DATU PUTI SOYSAUCE 385ML', NULL, NULL, NULL, NULL, 2, 1, 24.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(304, 'GROC-4801668600320', '4801668600320', '4801668600320', NULL, NULL, 'MANG TOMAS SACHET', NULL, NULL, NULL, NULL, 2, 1, 6.00, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(305, 'GROC-4801668600726', '4801668600726', '4801668600726', NULL, NULL, 'DATU PUTI SOY SAUCE 60ML', NULL, NULL, NULL, NULL, 2, 1, 6.25, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(306, 'GROC-4801668602027', '4801668602027', '4801668602027', NULL, NULL, 'DATU PUTI  VINEGAR 200ML', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(307, 'GROC-4801668602034', '4801668602034', '4801668602034', NULL, NULL, 'DATU PUTI SOY SAUCE 200ml', NULL, NULL, NULL, NULL, 2, 1, 10.55, 25.00, 14.00, 14.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(308, 'GROC-4801668606865', '4801668606865', '4801668606865', NULL, NULL, 'MAFRAN ALL PURPOSE DRESSING200g', NULL, NULL, NULL, NULL, 2, 1, 19.05, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(309, 'GROC-4801668607329', '4801668607329', '4801668607329', NULL, NULL, 'MAFRAN ALL PURPOSE DRESSING', NULL, NULL, NULL, NULL, 2, 1, 18.25, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(310, 'GROC-4801688103511', '4801688103511', '4801688103511', NULL, NULL, 'CHEESE RINGS 60g', NULL, NULL, NULL, NULL, 2, 1, 16.75, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(311, 'GROC-4801688103719', '4801688103719', '4801688103719', NULL, NULL, 'SWEET CORN25g', NULL, NULL, NULL, NULL, 2, 1, 7.25, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(312, 'GROC-4801688104112', '4801688104112', '4801688104112', NULL, NULL, 'CHEESE BALLS 25g', NULL, NULL, NULL, NULL, 2, 1, 7.25, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(313, 'GROC-4801688108356', '4801688108356', '4801688108356', NULL, NULL, 'REGENT TEMPURA', NULL, NULL, NULL, NULL, 2, 1, 8.25, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(314, 'GROC-4801981116072', '4801981116072', '4801981116072', NULL, NULL, 'COKE 1.5', NULL, NULL, NULL, NULL, 2, 1, 69.00, 25.00, 78.00, 78.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(315, 'GROC-4801981118502', '4801981118502', '4801981118502', NULL, NULL, 'MISMO COKE 290ML', NULL, NULL, NULL, NULL, 2, 1, 196.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(316, 'GROC-4801981118571', '4801981118571', '4801981118571', NULL, NULL, 'ROYAL MISMO', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(317, 'GROC-4801981118601', '4801981118601', '4801981118601', NULL, NULL, 'SPRITE MISMO', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(318, 'GROC-4801981119981', '4801981119981', '4801981119981', NULL, NULL, 'WILKINS PURE 1L', NULL, NULL, NULL, NULL, 2, 1, 191.00, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(319, 'GROC-4801981120147', '4801981120147', '4801981120147', NULL, NULL, 'MINUTE MAID 250ml', NULL, NULL, NULL, NULL, 2, 1, 14.33, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(320, 'GROC-4801981126866', '4801981126866', '4801981126866', NULL, NULL, 'WILKINS PURE 330ML', NULL, NULL, NULL, NULL, 2, 1, 216.00, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(321, 'GROC-4801981127177', '4801981127177', '4801981127177', NULL, NULL, 'SWAKTO COKE 190ML', NULL, NULL, NULL, NULL, 2, 1, 144.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(322, 'GROC-4801981127207', '4801981127207', '4801981127207', NULL, NULL, 'SWAKTO ROYAL 190ML', NULL, NULL, NULL, NULL, 2, 1, 144.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(323, 'GROC-4801981192700', '4801981192700', '4801981192700', NULL, NULL, 'LEMON DOU SIGNATURE LEMON DRINK 330ml', NULL, NULL, NULL, NULL, 2, 1, 59.50, 25.00, 69.00, 69.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(324, 'GROC-4801981192717', '4801981192717', '4801981192717', NULL, NULL, 'LEMON DOU DEVIL LEMON DRINK 330ml', NULL, NULL, NULL, NULL, 2, 1, 62.25, 25.00, 72.00, 72.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(325, 'GROC-4801981194803', '4801981194803', '4801981194803', NULL, NULL, 'ROOT BEER 190ML', NULL, NULL, NULL, NULL, 2, 1, 13.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(326, 'GROC-4802288100504', '4802288100504', '4802288100504', NULL, NULL, 'HAPPY COTTON BALLS 50 BALLS', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 17.00, 17.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(327, 'GROC-48031547', '48031547', '48031547', NULL, NULL, 'EFFICASCENT OIL 25ml', NULL, NULL, NULL, NULL, 2, 1, 25.50, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(328, 'GROC-48032803', '48032803', '48032803', NULL, NULL, 'JOHNSONS CLOGNE MORNING DEW 25ML', NULL, NULL, NULL, NULL, 2, 1, 29.25, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(329, 'GROC-48033053', '48033053', '48033053', NULL, NULL, 'MANZANILLA 25ML', NULL, NULL, NULL, NULL, 2, 1, 14.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(330, 'GROC-48033121', '48033121', '48033121', NULL, NULL, 'IPI SALICYLIC ACID 25ml', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 21.00, 21.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(331, 'GROC-48035156', '48035156', '48035156', NULL, NULL, 'EFFICASCENT EXTRA STRENGTH', NULL, NULL, NULL, NULL, 2, 1, 30.75, 25.00, 36.00, 36.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(332, 'GROC-48035880', '48035880', '48035880', NULL, NULL, 'BETADINE 2.5ml', NULL, NULL, NULL, NULL, 2, 1, 36.75, 25.00, 43.00, 43.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(333, 'GROC-48036207', '48036207', '48036207', NULL, NULL, 'ETHYL ALCOHOL REG.60ML', NULL, NULL, NULL, NULL, 2, 1, 23.75, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(334, 'GROC-48036214', '48036214', '48036214', NULL, NULL, 'STAR MARGARINE CLASSIC 100g', NULL, NULL, NULL, NULL, 2, 1, 28.25, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(335, 'GROC-48037389', '48037389', '48037389', NULL, NULL, 'RHEA SUPERSCENT OIL 25ml', NULL, NULL, NULL, NULL, 2, 1, 28.00, 25.00, 32.00, 32.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(336, 'GROC-48037433', '48037433', '48037433', NULL, NULL, 'STAR MARGARINE SWEET BLEND 100g', NULL, NULL, NULL, NULL, 2, 1, 35.75, 25.00, 42.00, 42.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(337, 'GROC-4803925033551', '4803925033551', '4803925033551', NULL, NULL, 'STING', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(338, 'GROC-4803925330001', '4803925330001', '4803925330001', NULL, NULL, 'PREMIER MINERAL WATER', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(339, 'GROC-4803925350054', '4803925350054', '4803925350054', NULL, NULL, 'GATORADE 350ML', NULL, NULL, NULL, NULL, 2, 1, 30.79, 25.00, 36.00, 36.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(340, 'GROC-48040525', '48040525', '48040525', NULL, NULL, 'JOHNSONS CLOGNE SLIDE  25ML', NULL, NULL, NULL, NULL, 2, 1, 29.25, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(341, 'GROC-4804888889018', '4804888889018', '4804888889018', NULL, NULL, 'QUICKCHOW CHICKEN  FLAVOR', NULL, NULL, NULL, NULL, 2, 1, 8.75, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(342, 'GROC-4804888889025', '4804888889025', '4804888889025', NULL, NULL, 'QUICKCHOW BEEF NOODLES 55g', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(343, 'GROC-4804888889049', '4804888889049', '4804888889049', NULL, NULL, 'QUICKCHOW CHICKEN HOT&SPICY', NULL, NULL, NULL, NULL, 2, 1, 8.75, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(344, 'GROC-4804888889056', '4804888889056', '4804888889056', NULL, NULL, 'QUICKCHOW BEEF FLAVOR', NULL, NULL, NULL, NULL, 2, 1, 8.75, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(345, 'GROC-4805358317031', '4805358317031', '4805358317031', NULL, NULL, 'MAGNOLIA CHEEZEE 160g', NULL, NULL, NULL, NULL, 2, 1, 47.25, 25.00, 52.00, 52.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(346, 'GROC-4805358324671', '4805358324671', '4805358324671', NULL, NULL, 'CHEEZEE SQUEEZE 115g cheddar', NULL, NULL, NULL, NULL, 2, 1, 41.85, 25.00, 49.00, 49.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(347, 'GROC-4805358327672', '4805358327672', '4805358327672', NULL, NULL, 'CHEEZEE SQUEEZE PIMIENTO 115g', NULL, NULL, NULL, NULL, 2, 1, 41.00, 25.00, 49.00, 49.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(348, 'GROC-4805358373037', '4805358373037', '4805358373037', NULL, NULL, 'DAILY QUEZO 160g', NULL, NULL, NULL, NULL, 2, 1, 37.25, 25.00, 49.00, 49.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(349, 'GROC-4806020440217', '4806020440217', '4806020440217', NULL, NULL, 'SPEED BABAD RED TWIN', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(350, 'GROC-4806020440576', '4806020440576', '4806020440576', NULL, NULL, 'SPEED SINGLE FABCON FRESH', NULL, NULL, NULL, NULL, 2, 1, 5.80, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(351, 'GROC-4806020456454', '4806020456454', '4806020456454', NULL, NULL, 'SPEED FABCON FRESH PINK TWIN', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(352, 'GROC-4806021520239', '4806021520239', '4806021520239', NULL, NULL, 'PAU LINIMENT 60ml', NULL, NULL, NULL, NULL, 2, 1, 120.00, 25.00, 135.00, 135.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(353, 'GROC-4806030205448', '4806030205448', '4806030205448', NULL, NULL, 'JOLLY MIXED  MUSHROOM 200g', NULL, NULL, NULL, NULL, 2, 1, 38.25, 25.00, 44.00, 44.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(354, 'GROC-4806035219105', '4806035219105', '4806035219105', NULL, NULL, 'SALBU+GUAI 60ML', NULL, NULL, NULL, NULL, 2, 1, 17.75, 25.00, 41.00, 41.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(355, 'GROC-4806502163917', '4806502163917', '4806502163917', NULL, NULL, 'SANICARE SANITIZE WIPES  15SHEETS LAVANDER', NULL, NULL, NULL, NULL, 2, 1, 27.25, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(356, 'GROC-4806502352397', '4806502352397', '4806502352397', NULL, NULL, 'SANICARE CLEANSIING WIPES 15 SHEETS', NULL, NULL, NULL, NULL, 2, 1, 27.25, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(357, 'GROC-4806502850022', '4806502850022', '4806502850022', NULL, NULL, 'SYMDEX-D 60ml', NULL, NULL, NULL, NULL, 2, 1, 48.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(358, 'GROC-4806503127987', '4806503127987', '4806503127987', NULL, NULL, 'IBUPROFEN(PENFRO)', NULL, NULL, NULL, NULL, 2, 1, 41.00, 25.00, 72.00, 72.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(359, 'GROC-4806504086139', '4806504086139', '4806504086139', NULL, NULL, 'FORALIVIT CAP', NULL, NULL, NULL, NULL, 2, 1, 2.05, 25.00, 5.00, 5.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(360, 'GROC-4806504710119', '4806504710119', '4806504710119', NULL, NULL, 'MEGA GREEN', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(361, 'GROC-4806504710126', '4806504710126', '4806504710126', NULL, NULL, 'MEGA RED', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(362, 'GROC-4806506315008', '4806506315008', '4806506315008', NULL, NULL, 'GRAND MEDIUM 2s', NULL, NULL, NULL, NULL, 2, 1, 36.25, 25.00, 42.00, 42.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(363, 'GROC-4806506315015', '4806506315015', '4806506315015', NULL, NULL, 'GRAND ADULT DIAPER 10 PADS MED', NULL, NULL, NULL, NULL, 2, 1, 182.75, 25.00, 192.00, 192.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(364, 'GROC-4806506315022', '4806506315022', '4806506315022', NULL, NULL, 'GRAND ADULT DIAPER LARGE 2s', NULL, NULL, NULL, NULL, 2, 1, 39.75, 25.00, 49.00, 49.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(365, 'GROC-4806506318764', '4806506318764', '4806506318764', NULL, NULL, 'SISTERS PANTYLINERS 36+4', NULL, NULL, NULL, NULL, 2, 1, 34.10, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(366, 'GROC-4806506318856', '4806506318856', '4806506318856', NULL, NULL, 'SISTER NIGHT PLUS 8 PADS BLUE', NULL, NULL, NULL, NULL, 2, 1, 29.00, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(367, 'GROC-4806506318863', '4806506318863', '4806506318863', NULL, NULL, 'SISTER NIGHT PLUS  8+1 VIOLET', NULL, NULL, NULL, NULL, 2, 1, 29.00, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(368, 'GROC-4806506319358', '4806506319358', '4806506319358', NULL, NULL, 'LAMPEIN XXL4s', NULL, NULL, NULL, NULL, 2, 1, 36.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(369, 'GROC-4806506319419', '4806506319419', '4806506319419', NULL, NULL, 'LAMPEIN XXL 15s', NULL, NULL, NULL, NULL, 2, 1, 115.25, 25.00, 123.00, 123.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(370, 'GROC-4806506319563', '4806506319563', '4806506319563', NULL, NULL, 'LAMPEIN LARGE 15s', NULL, NULL, NULL, NULL, 2, 1, 113.25, 25.00, 120.00, 120.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(371, 'GROC-4806506319617', '4806506319617', '4806506319617', NULL, NULL, 'LAMPEIN NB 12s', NULL, NULL, NULL, NULL, 2, 1, 74.75, 25.00, 82.00, 82.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(372, 'GROC-4806506319716', '4806506319716', '4806506319716', NULL, NULL, 'LAMPEIN NB 4s', NULL, NULL, NULL, NULL, 2, 1, 22.00, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(373, 'GROC-4806506319723', '4806506319723', '4806506319723', NULL, NULL, 'LAMPEIN MEDIUM 4s', NULL, NULL, NULL, NULL, 2, 1, 28.75, 25.00, 33.00, 33.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(374, 'GROC-4806506319747', '4806506319747', '4806506319747', NULL, NULL, 'LAMPEIN XL 4s', NULL, NULL, NULL, NULL, 2, 1, 34.25, 25.00, 39.00, 39.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(375, 'GROC-4806507831859', '4806507831859', '4806507831859', NULL, NULL, 'JUICY CLOGNE DREAMSICLE 50ML', NULL, NULL, NULL, NULL, 2, 1, 29.50, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(376, 'GROC-4806507831897', '4806507831897', '4806507831897', NULL, NULL, 'JUICY CLOGNE SWEET DLGHTS 50ML', NULL, NULL, NULL, NULL, 2, 1, 29.50, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(377, 'GROC-4806507831934', '4806507831934', '4806507831934', NULL, NULL, 'JUICY COLOGNE ANGEL B.25ML', NULL, NULL, NULL, NULL, 2, 1, 16.50, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(378, 'GROC-4806507831965', '4806507831965', '4806507831965', NULL, NULL, 'JUICY COLOGNE SWEET D.25ML', NULL, NULL, NULL, NULL, 2, 1, 16.50, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(379, 'GROC-4806507832214', '4806507832214', '4806507832214', NULL, NULL, 'SILKA  GREEN PAPAYA 65G', NULL, NULL, NULL, NULL, 2, 1, 18.50, 25.00, 24.00, 24.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(380, 'GROC-4806507835185', '4806507835185', '4806507835185', NULL, NULL, 'JUICY COLOGNE UP UP AWAY 25ML', NULL, NULL, NULL, NULL, 2, 1, 16.50, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(381, 'GROC-4806511010028', '4806511010028', '4806511010028', NULL, NULL, 'CORN BITS CORN SNACK', NULL, NULL, NULL, NULL, 2, 1, 13.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(382, 'GROC-4806514320285', '4806514320285', '4806514320285', NULL, NULL, 'FERROUS SULFATE', NULL, NULL, NULL, NULL, 2, 1, 1.25, 25.00, 4.00, 4.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(383, 'GROC-4806515160781', '4806515160781', '4806515160781', NULL, NULL, 'ALCO PLUS ALCOHOL 150ML', NULL, NULL, NULL, NULL, 2, 1, 32.00, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(384, 'GROC-4806515981010', '4806515981010', '4806515981010', NULL, NULL, 'ACETONE 15ml', NULL, NULL, NULL, NULL, 2, 1, 12.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(385, 'GROC-4806515983311', '4806515983311', '4806515983311', NULL, NULL, 'POVIDONE 15ml', NULL, NULL, NULL, NULL, 2, 1, 33.00, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(386, 'GROC-4806515985452', '4806515985452', '4806515985452', NULL, NULL, 'AP-AP SOLUTION 25ml', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(387, 'GROC-4806515986534', '4806515986534', '4806515986534', NULL, NULL, 'BENZELLIN 10mL(BENZALKONIUM CHLORIDE)', NULL, NULL, NULL, NULL, 2, 1, 12.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(388, 'GROC-4806515987814', '4806515987814', '4806515987814', NULL, NULL, 'LOVELY BELLE BABY OIL 25ml', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(389, 'GROC-4806515989016', '4806515989016', '4806515989016', NULL, NULL, 'LOVELY BELLE 25ml', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(390, 'GROC-4806518900391', '4806518900391', '4806518900391', NULL, NULL, 'ROBUST PLAIN', NULL, NULL, NULL, NULL, 2, 1, 75.00, 25.00, 105.00, 105.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(391, 'GROC-4806518900773', '4806518900773', '4806518900773', NULL, NULL, 'ROBUST EXTREME', NULL, NULL, NULL, NULL, 2, 1, 150.00, 25.00, 170.00, 170.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(392, 'GROC-4806521790750', '4806521790750', '4806521790750', NULL, NULL, 'TATTOOS', NULL, NULL, NULL, NULL, 2, 1, 9.75, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(393, 'GROC-4806523302197', '4806523302197', '4806523302197', NULL, NULL, 'MEFENAMIC  60ML', NULL, NULL, NULL, NULL, 2, 1, 19.75, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(394, 'GROC-4806525540924', '4806525540924', '4806525540924', NULL, NULL, 'TENDER LOVE WIPES PAPAYA 20 SHEETS', NULL, NULL, NULL, NULL, 2, 1, 24.75, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(395, 'GROC-4806525569017', '4806525569017', '4806525569017', NULL, NULL, 'BAGMAN GARBAGE BAG SMALL', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(396, 'GROC-4806525569048', '4806525569048', '4806525569048', NULL, NULL, 'BAGMAN GARBAGE BAG XL', NULL, NULL, NULL, NULL, 2, 1, 83.00, 25.00, 96.00, 96.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(397, 'GROC-4806525569055', '4806525569055', '4806525569055', NULL, NULL, 'BAGMAN GARBAGE BAG XXL', NULL, NULL, NULL, NULL, 2, 1, 105.00, 25.00, 121.00, 121.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(398, 'GROC-4806526294451', '4806526294451', '4806526294451', NULL, NULL, 'PREGNANCY TEST', NULL, NULL, NULL, NULL, 2, 1, 8.50, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(399, 'GROC-4806526296837', '4806526296837', '4806526296837', NULL, NULL, 'THERMOMETER', NULL, NULL, NULL, NULL, 2, 1, 73.00, 25.00, 120.00, 120.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(400, 'GROC-4806526298725', '4806526298725', '4806526298725', NULL, NULL, 'PARTNERS SURGICAL TAPE 1/2 INCH', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(401, 'GROC-4806526306796', '4806526306796', '4806526306796', NULL, NULL, 'GAUZE PAD 4X4', NULL, NULL, NULL, NULL, 2, 1, 2.80, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL);
INSERT INTO `products` (`id`, `sku`, `barcode`, `piece_barcode`, `pack_barcode`, `case_barcode`, `product_name`, `brand`, `default_supplier_id`, `product_size`, `image_url`, `category_id`, `unit_id`, `cost_price`, `retail_markup`, `sell_price`, `piece_price`, `discounted_retail_price`, `wholesale_price`, `wholesale_markup`, `case_price`, `pack_price`, `pieces_per_pack`, `pieces_per_case`, `min_wholesale_qty`, `vat_rate`, `is_medicine`, `is_rx`, `is_regulated`, `requires_batch`, `track_expiry`, `min_stock`, `reorder_level`, `expiry_date`, `is_active`, `created_at`, `updated_at`) VALUES
(402, 'GROC-4806527770275', '4806527770275', '4806527770275', NULL, NULL, 'POWER SIP+2', NULL, NULL, NULL, NULL, 2, 1, 8.86, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(403, 'GROC-4806527770282', '4806527770282', '4806527770282', NULL, NULL, 'POWER SIP +5', NULL, NULL, NULL, NULL, 2, 1, 13.64, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(404, 'GROC-4806532560243', '4806532560243', '4806532560243', NULL, NULL, 'MICROPIL', NULL, NULL, NULL, NULL, 2, 1, 75.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(405, 'GROC-4807770100406', '4807770100406', '4807770100406', NULL, NULL, 'EGGNOG COOKIES 130G', NULL, NULL, NULL, NULL, 2, 1, 34.00, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(406, 'GROC-4807770100703', '4807770100703', '4807770100703', NULL, NULL, 'BREAD STIX 20G', NULL, NULL, NULL, NULL, 2, 1, 6.85, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(407, 'GROC-4807770101694', '4807770101694', '4807770101694', NULL, NULL, 'BUTTER COCONUT 90G', NULL, NULL, NULL, NULL, 2, 1, 23.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(408, 'GROC-4807770101717', '4807770101717', '4807770101717', NULL, NULL, 'BREAD STIX 130G', NULL, NULL, NULL, NULL, 2, 1, 34.05, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(409, 'GROC-4807770101854', '4807770101854', '4807770101854', NULL, NULL, 'EGGNOG 18G', NULL, NULL, NULL, NULL, 2, 1, 6.95, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(410, 'GROC-4807770122644', '4807770122644', '4807770122644', NULL, NULL, 'NISSIN WAFER', NULL, NULL, NULL, NULL, 2, 1, 13.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(411, 'GROC-4807770270017', '4807770270017', '4807770270017', NULL, NULL, 'LUCKY ME BEEF', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(412, 'GROC-4807770270024', '4807770270024', '4807770270024', NULL, NULL, 'LUCKY ME CHICKEN', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(413, 'GROC-4807770270055', '4807770270055', '4807770270055', NULL, NULL, 'LUCKY ME PANCIT CANTON ORIGINAL 65g', NULL, NULL, NULL, NULL, 2, 1, 11.75, 25.00, 14.00, 14.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(414, 'GROC-4807770270123', '4807770270123', '4807770270123', NULL, NULL, 'PANCIT CANTON KALAMANSI', NULL, NULL, NULL, NULL, 2, 1, 10.25, 25.00, 14.00, 14.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(415, 'GROC-4807770270291', '4807770270291', '4807770270291', NULL, NULL, 'PANCIT CANTON CHILIMANSI', NULL, NULL, NULL, NULL, 2, 1, 10.25, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(416, 'GROC-4807770271229', '4807770271229', '4807770271229', NULL, NULL, 'PANCIT CANTON XTRA HOT', NULL, NULL, NULL, NULL, 2, 1, 10.25, 25.00, 14.00, 14.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(417, 'GROC-4807770271519', '4807770271519', '4807770271519', NULL, NULL, 'LUCKY ME SOTANGHON 28g', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(418, 'GROC-4807770272097', '4807770272097', '4807770272097', NULL, NULL, 'LUCKY ME SPICY LABUYO BROWN', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(419, 'GROC-4807770272554', '4807770272554', '4807770272554', NULL, NULL, 'PANCIT CANTON SWEET&SPICY', NULL, NULL, NULL, NULL, 2, 1, 10.25, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(420, 'GROC-4807770272820', '4807770272820', '4807770272820', NULL, NULL, 'LUCKY ME BULALO 55g', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(421, 'GROC-4807770273100', '4807770273100', '4807770273100', NULL, NULL, 'LUCKY ME JJAMPONG 55g', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(422, 'GROC-4807770273650', '4807770273650', '4807770273650', NULL, NULL, 'LUCKY ME SPICY LABUYO', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(423, 'GROC-4807770274275', '4807770274275', '4807770274275', NULL, NULL, 'LUCKY ME PANCIT CANTON KALAMANSI 120g', NULL, NULL, NULL, NULL, 2, 1, 19.25, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(424, 'GROC-4807770274480', '4807770274480', '4807770274480', NULL, NULL, 'LUCKY ME CHILIMANSI 120g', NULL, NULL, NULL, NULL, 2, 1, 19.25, 25.00, 23.00, 23.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(425, 'GROC-4807770274909', '4807770274909', '4807770274909', NULL, NULL, 'LUCKY ME CHILIMANSI', NULL, NULL, NULL, NULL, 2, 1, 10.00, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(426, 'GROC-4807788079466', '4807788079466', '4807788079466', NULL, NULL, 'KREMIL-S', NULL, NULL, NULL, NULL, 2, 1, 8.15, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(427, 'GROC-4807788551177', '4807788551177', '4807788551177', NULL, NULL, 'UH SUPRACID BOTTLE', NULL, NULL, NULL, NULL, 2, 1, 100.18, 25.00, 270.00, 270.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(428, 'GROC-4807788556158', '4807788556158', '4807788556158', NULL, NULL, 'ASCORBIC ACID 500mg', NULL, NULL, NULL, NULL, 2, 1, 1.50, 25.00, 4.00, 4.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(429, 'GROC-4807788556738', '4807788556738', '4807788556738', NULL, NULL, 'DECOLGEN FORTE', NULL, NULL, NULL, NULL, 2, 1, 7.05, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(430, 'GROC-4807788571373', '4807788571373', '4807788571373', NULL, NULL, 'REXIDOL FORTE', NULL, NULL, NULL, NULL, 2, 1, 6.00, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(431, 'GROC-4807788599247', '4807788599247', '4807788599247', NULL, NULL, 'DUAVENT NEB(IPRATROPIUM +SALBUTAMOL)', NULL, NULL, NULL, NULL, 2, 1, 45.24, 25.00, 53.00, 53.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(432, 'GROC-4807788676030', '4807788676030', '4807788676030', NULL, NULL, 'SOLMUX ADVANCE 60ml', NULL, NULL, NULL, NULL, 2, 1, 135.84, 25.00, 155.00, 155.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(433, 'GROC-4807788706003', '4807788706003', '4807788706003', NULL, NULL, 'ASMALIN NEB(SALBUTAMOL)', NULL, NULL, NULL, NULL, 2, 1, 32.56, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(434, 'GROC-4807788793959', '4807788793959', '4807788793959', NULL, NULL, 'ENERVON PLUS ZINC', NULL, NULL, NULL, NULL, 2, 1, 9.43, 25.00, 11.00, 11.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(435, 'GROC-4808680022017', '4808680022017', '4808680022017', NULL, NULL, 'LADY\'\'S CHOICE CHICKEN SPREAD 80ml', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(436, 'GROC-4808680022482', '4808680022482', '4808680022482', NULL, NULL, 'BF SANDWICH SPREAD  220ml', NULL, NULL, NULL, NULL, 2, 1, 69.25, 25.00, 80.00, 80.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(437, 'GROC-4808680022611', '4808680022611', '4808680022611', NULL, NULL, 'BF SALAD&SANDWICH MATE 220ml', NULL, NULL, NULL, NULL, 2, 1, 75.00, 25.00, 83.00, 83.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(438, 'GROC-4808680230764', '4808680230764', '4808680230764', NULL, NULL, 'KNORR LIQUID SEASONING ORIGINAL 130ml', NULL, NULL, NULL, NULL, 2, 1, 59.60, 25.00, 69.00, 69.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(439, 'GROC-4808680651026', '4808680651026', '4808680651026', NULL, NULL, 'LADY\'\'S CHOICE TUNA SPREAD 80ml', NULL, NULL, NULL, NULL, 2, 1, 34.00, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(440, 'GROC-4808887012415', '4808887012415', '4808887012415', NULL, NULL, 'BONGGA CARNE NORTE 150G', NULL, NULL, NULL, NULL, 2, 1, 20.75, 25.00, 26.00, 26.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(441, 'GROC-4809010332769', '4809010332769', '4809010332769', NULL, NULL, 'KATIALIS 5g', NULL, NULL, NULL, NULL, 2, 1, 24.50, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(442, 'GROC-4809010740038', '4809010740038', '4809010740038', NULL, NULL, 'RDL BABY FACE #2', NULL, NULL, NULL, NULL, 2, 1, 58.00, 25.00, 67.00, 67.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(443, 'GROC-4809010740052', '4809010740052', '4809010740052', NULL, NULL, 'RDL BABY FACE #1', NULL, NULL, NULL, NULL, 2, 1, 57.00, 25.00, 63.00, 63.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(444, 'GROC-4809011681095', '4809011681095', '4809011681095', NULL, NULL, 'BOY BAWANG ADOBO', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(445, 'GROC-4809011681378', '4809011681378', '4809011681378', NULL, NULL, 'BOY BAWANG GARLIC FLAVOR', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(446, 'GROC-4809011681392', '4809011681392', '4809011681392', NULL, NULL, 'BOY BAWANG CHILI CHEESE', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(447, 'GROC-4809011681507', '4809011681507', '4809011681507', NULL, NULL, 'BOY BAWANG BBQ FLAVOR', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(448, 'GROC-4809012345156', '4809012345156', '4809012345156', NULL, NULL, 'CLASSICAL ACETONE 60ml', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(449, 'GROC-4809012345163', '4809012345163', '4809012345163', NULL, NULL, 'CLASSICAL ACETONE 30ml', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 18.00, 18.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(450, 'GROC-4809012345613', '4809012345613', '4809012345613', NULL, NULL, 'CLASSICAL WINTERGREEN 30ml', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(451, 'GROC-4809012345620', '4809012345620', '4809012345620', NULL, NULL, 'CLASSICAL WINTERGREEN 60ml', NULL, NULL, NULL, NULL, 2, 1, 29.00, 25.00, 34.00, 34.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(452, 'GROC-4809012496254', '4809012496254', '4809012496254', NULL, NULL, 'KALAMANSI JUICE 250ML', NULL, NULL, NULL, NULL, 2, 1, 13.95, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(453, 'GROC-4809012817189', '4809012817189', '4809012817189', NULL, NULL, 'GENTIAN VIOLET 15ml', NULL, NULL, NULL, NULL, 2, 1, 14.00, 25.00, 17.00, 17.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(454, 'GROC-4809013625080', '4809013625080', '4809013625080', NULL, NULL, 'MX3 COFFEE', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(455, 'GROC-4809013913019', '4809013913019', '4809013913019', NULL, NULL, 'REFINED SUGAR WHITE 1/2', NULL, NULL, NULL, NULL, 2, 1, 34.65, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(456, 'GROC-4809013913156', '4809013913156', '4809013913156', NULL, NULL, 'RAW SUGAR BROWN 1/4', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(457, 'GROC-4809013913163', '4809013913163', '4809013913163', NULL, NULL, 'REFINED SUGR WHITE 1/4', NULL, NULL, NULL, NULL, 2, 1, 17.95, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(458, 'GROC-4809014128399', '4809014128399', '4809014128399', NULL, NULL, 'KOJIE SAN 45G', NULL, NULL, NULL, NULL, 2, 1, 30.00, 25.00, 36.00, 36.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(459, 'GROC-4809014209012', '4809014209012', '4809014209012', NULL, NULL, 'MANNA SPECIAL OTAP 200g', NULL, NULL, NULL, NULL, 2, 1, 53.81, 25.00, 60.00, 60.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(460, 'GROC-4809014209111', '4809014209111', '4809014209111', NULL, NULL, 'MANNA BISCOCHO 200g', NULL, NULL, NULL, NULL, 2, 1, 47.90, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(461, 'GROC-4809014209234', '4809014209234', '4809014209234', NULL, NULL, 'MANNA TOASTED MAMON 200g', NULL, NULL, NULL, NULL, 2, 1, 80.92, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(462, 'GROC-4809014209319', '4809014209319', '4809014209319', NULL, NULL, 'MANNA PATATAS 200g', NULL, NULL, NULL, NULL, 2, 1, 40.04, 25.00, 45.00, 45.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(463, 'GROC-4809014209616', '4809014209616', '4809014209616', NULL, NULL, 'MANNA CREAM BREAD', NULL, NULL, NULL, NULL, 2, 1, 60.00, 25.00, 75.00, 75.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(464, 'GROC-4809014836003', '4809014836003', '4809014836003', NULL, NULL, 'POWERCELL CAP', NULL, NULL, NULL, NULL, 2, 1, 16.60, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(465, 'GROC-4809014836072', '4809014836072', '4809014836072', NULL, NULL, 'NUTRI CLEANSE CAP', NULL, NULL, NULL, NULL, 2, 1, 17.25, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(466, 'GROC-4809014836119', '4809014836119', '4809014836119', NULL, NULL, 'POWERCELL SOYA COFFEE', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(467, 'GROC-4809014836287', '4809014836287', '4809014836287', NULL, NULL, 'GUARD-C PLUS CAP', NULL, NULL, NULL, NULL, 2, 1, 7.20, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(468, 'GROC-4809014836294', '4809014836294', '4809014836294', NULL, NULL, 'FAST RELAX', NULL, NULL, NULL, NULL, 2, 1, 7.35, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(469, 'GROC-4809014836669', '4809014836669', '4809014836669', NULL, NULL, 'DRIVEMAX COFFEE', NULL, NULL, NULL, NULL, 2, 1, 54.00, 25.00, 65.00, 65.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(470, 'GROC-4809014836683', '4809014836683', '4809014836683', NULL, NULL, 'YUMMY VIT 120ML', NULL, NULL, NULL, NULL, 2, 1, 145.00, 25.00, 170.00, 170.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(471, 'GROC-4809014836690', '4809014836690', '4809014836690', NULL, NULL, 'YUMMY VIT 60ML', NULL, NULL, NULL, NULL, 2, 1, 70.00, 25.00, 98.00, 98.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(472, 'GROC-4809030034247', '4809030034247', '4809030034247', NULL, NULL, 'PARTNERS SURGICAL TAPE', NULL, NULL, NULL, NULL, 2, 1, 20.41, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(473, 'GROC-4895600688149', '4895600688149', '4895600688149', NULL, NULL, 'SKIN FIGHTER 8g', NULL, NULL, NULL, NULL, 2, 1, 43.00, 25.00, 49.00, 49.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(474, 'GROC-4895600688170', '4895600688170', '4895600688170', NULL, NULL, 'SKIN FIGHTER 35g', NULL, NULL, NULL, NULL, 2, 1, 60.00, 25.00, 68.00, 68.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(475, 'GROC-4902430333597', '4902430333597', '4902430333597', NULL, NULL, 'HEAD&SHOULDER', NULL, NULL, NULL, NULL, 2, 1, 6.20, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(476, 'GROC-4902430790253', '4902430790253', '4902430790253', NULL, NULL, 'JOY DISHWASHING LIQUID LEMON 18.5ml', NULL, NULL, NULL, NULL, 2, 1, 5.00, 25.00, 7.50, 7.50, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(477, 'GROC-4902430790413', '4902430790413', '4902430790413', NULL, NULL, 'JOY DISHWASHING LIQUID ANTIBACK 18.5ml', NULL, NULL, NULL, NULL, 2, 1, 5.00, 25.00, 7.50, 7.50, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(478, 'GROC-490722237509', '490722237509', '490722237509', NULL, NULL, 'CENTURY TUNA FLAKES IN OIL 125G', NULL, NULL, NULL, NULL, 2, 1, 29.50, 25.00, 34.00, 34.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(479, 'GROC-4987176003423', '4987176003423', '4987176003423', NULL, NULL, 'VICKS FORMULA 44 54ml', NULL, NULL, NULL, NULL, 2, 1, 106.32, 25.00, 136.00, 136.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(480, 'GROC-4987176013491', '4987176013491', '4987176013491', NULL, NULL, 'VICKS INHALER', NULL, NULL, NULL, NULL, 2, 1, 99.00, 25.00, 120.00, 120.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(481, 'GROC-4987176194367', '4987176194367', '4987176194367', NULL, NULL, 'WHISPER LONG PROTECT 8 PADS', NULL, NULL, NULL, NULL, 2, 1, 47.00, 25.00, 53.00, 53.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(482, 'GROC-4987176600769', '4987176600769', '4987176600769', NULL, NULL, 'VICKS MINI PACK 5g', NULL, NULL, NULL, NULL, 2, 1, 30.00, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(483, 'GROC-4987176600776', '4987176600776', '4987176600776', NULL, NULL, 'VICKS POCKET PACK 10g', NULL, NULL, NULL, NULL, 2, 1, 60.00, 25.00, 65.00, 65.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(484, 'GROC-514123601650', '514123601650', '514123601650', NULL, NULL, 'MANNA PATATAS', NULL, NULL, NULL, NULL, 2, 1, 23.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(485, 'GROC-517705212527', '517705212527', '517705212527', NULL, NULL, 'SKELAN 550g', NULL, NULL, NULL, NULL, 2, 1, 19.12, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(486, 'GROC-518568168587', '518568168587', '518568168587', NULL, NULL, 'JUANDER HERBAL OIL 60ml', NULL, NULL, NULL, NULL, 2, 1, 159.00, 25.00, 170.00, 170.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(487, 'GROC-519686652873', '519686652873', '519686652873', NULL, NULL, 'MANG TOMAS 325g', NULL, NULL, NULL, NULL, 2, 1, 37.30, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(488, 'GROC-532209562091', '532209562091', '532209562091', NULL, NULL, 'SCOTCH TAPE YELLOW 1INCH', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 20.00, 20.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(489, 'GROC-572922608638', '572922608638', '572922608638', NULL, NULL, 'MANNA BUTTER TOAST', NULL, NULL, NULL, NULL, 2, 1, 23.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(490, 'GROC-609389025811', '609389025811', '609389025811', NULL, NULL, 'PAYLESS XTRABIG SWEET AND SPICY 130g', NULL, NULL, NULL, NULL, 2, 1, 18.25, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(491, 'GROC-611447779147', '611447779147', '611447779147', NULL, NULL, 'MANNA BISCOCHO', NULL, NULL, NULL, NULL, 2, 1, 26.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(492, 'GROC-619888651336', '619888651336', '619888651336', NULL, NULL, 'PIATTOS FUN SIZE', NULL, NULL, NULL, NULL, 2, 1, 8.20, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(493, 'GROC-621451583562', '621451583562', '621451583562', NULL, NULL, 'SOLMUX ADVANCE', NULL, NULL, NULL, NULL, 2, 1, 13.67, 25.00, 16.00, 16.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(494, 'GROC-624468894348', '624468894348', '624468894348', NULL, NULL, 'GLUE STICK SMALL', NULL, NULL, NULL, NULL, 2, 1, 5.00, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(495, 'GROC-635046367208', '635046367208', '635046367208', NULL, NULL, 'KANGNA WHITE GLUE 40g', NULL, NULL, NULL, NULL, 2, 1, 12.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(496, 'GROC-636860140381', '636860140381', '636860140381', NULL, NULL, 'SHERBY FEEDING BOTTLE 4oz', NULL, NULL, NULL, NULL, 2, 1, 70.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(497, 'GROC-639446516853', '639446516853', '639446516853', NULL, NULL, 'REVICON FORTE', NULL, NULL, NULL, NULL, 2, 1, 5.66, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(498, 'GROC-640565860420', '640565860420', '640565860420', NULL, NULL, 'KERATIN CON.W/ARGAN OIL 22ML', NULL, NULL, NULL, NULL, 2, 1, 7.50, 25.00, 9.00, 9.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(499, 'GROC-658420624124', '658420624124', '658420624124', NULL, NULL, 'ENERVON ACTIV', NULL, NULL, NULL, NULL, 2, 1, 13.43, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(500, 'GROC-665399686459', '665399686459', '665399686459', NULL, NULL, 'DECOLGEN NON-DROWSY', NULL, NULL, NULL, NULL, 2, 1, 7.74, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(501, 'GROC-671329921644', '671329921644', '671329921644', NULL, NULL, 'DIATAB ADVANCE', NULL, NULL, NULL, NULL, 2, 1, 16.98, 25.00, 19.00, 19.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(502, 'GROC-6902131112918', '6902131112918', '6902131112918', NULL, NULL, 'MALING 170g', NULL, NULL, NULL, NULL, 2, 1, 69.00, 25.00, 75.00, 75.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(503, 'GROC-6902131112925', '6902131112925', '6902131112925', NULL, NULL, 'MALING 397g', NULL, NULL, NULL, NULL, 2, 1, 121.80, 25.00, 130.00, 130.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(504, 'GROC-6920238091677', '6920238091677', '6920238091677', NULL, NULL, 'BEEF BULGOGI', NULL, NULL, NULL, NULL, 2, 1, 50.00, 25.00, 65.00, 65.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(505, 'GROC-6973388670346', '6973388670346', '6973388670346', NULL, NULL, 'BEAUTISKIES WIPES  80 SERIES', NULL, NULL, NULL, NULL, 2, 1, 18.78, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(506, 'GROC-710497439893', '710497439893', '710497439893', NULL, NULL, 'FOIL ROLL', NULL, NULL, NULL, NULL, 2, 1, 35.00, 25.00, 45.00, 45.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(507, 'GROCERY-715960067443', '715960067443', '715960067443', NULL, NULL, '1.5 COKE', NULL, NULL, NULL, NULL, 2, 1, 78.00, 20.46, 78.00, 78.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 20.00, 3.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(508, 'GROC-729461168158', '729461168158', '729461168158', NULL, NULL, 'CHEESE RINGS', NULL, NULL, NULL, NULL, 2, 1, 7.25, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(509, 'GROC-731126102049', '731126102049', '731126102049', NULL, NULL, 'NAGARAYA ADOBO', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 14.00, 14.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(510, 'GROC-731126103046', '731126103046', '731126103046', NULL, NULL, 'NAGARYA ORANGE', NULL, NULL, NULL, NULL, 2, 1, 9.00, 25.00, 14.00, 14.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(511, 'GROC-735814807261', '735814807261', '735814807261', NULL, NULL, 'BUSCOPAN PLAIN', NULL, NULL, NULL, NULL, 2, 1, 34.25, 25.00, 40.00, 40.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(512, 'GROC-736009387704', '736009387704', '736009387704', NULL, NULL, 'GATORADE 500ML', NULL, NULL, NULL, NULL, 2, 1, 42.00, 25.00, 48.00, 48.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(513, 'GROC-742469717777', '742469717777', '742469717777', NULL, NULL, 'SISTER OVERNYT DRY 4 PADS', NULL, NULL, NULL, NULL, 2, 1, 27.75, 25.00, 33.00, 33.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(514, 'GROC-748485150093', '748485150093', '748485150093', NULL, NULL, 'COCO MAMA 400ML', NULL, NULL, NULL, NULL, 2, 1, 65.00, 25.00, 72.00, 72.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(515, 'GROC-748485200668', '748485200668', '748485200668', NULL, NULL, '555 FRIED SARDINES 155g', NULL, NULL, NULL, NULL, 2, 1, 33.00, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(516, 'GROC-748485401645', '748485401645', '748485401645', NULL, NULL, 'BIRCH TREE CHOCO  290G', NULL, NULL, NULL, NULL, 2, 1, 95.00, 25.00, 105.00, 105.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(517, 'GROC-748485401751', '748485401751', '748485401751', NULL, NULL, 'BIRCH TREE ADULT BOOST 300G', NULL, NULL, NULL, NULL, 2, 1, 97.00, 25.00, 108.00, 108.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(518, 'GROC-748485800431', '748485800431', '748485800431', NULL, NULL, 'ARGENTINA  CORNED BEEF 150G', NULL, NULL, NULL, NULL, 2, 1, 32.10, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(519, 'GROC-748485800738', '748485800738', '748485800738', NULL, NULL, 'ARGENTINA BEEF LOAF 150G', NULL, NULL, NULL, NULL, 2, 1, 21.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(520, 'GROC-748485801803', '748485801803', '748485801803', NULL, NULL, 'ARGENTINA CORN  BEEF 100G', NULL, NULL, NULL, NULL, 2, 1, 26.25, 25.00, 29.00, 29.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(521, 'GROC-748485900032', '748485900032', '748485900032', NULL, NULL, 'FRESCA CALDERETA', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(522, 'GROC-7614500010013', '7614500010013', '7614500010013', NULL, NULL, 'TOBLERONE CHOCO 25g', NULL, NULL, NULL, NULL, 2, 1, 170.00, 25.00, 180.00, 180.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(523, 'GROC-7614500010310', '7614500010310', '7614500010310', NULL, NULL, 'TOBLERONE MILK 25g', NULL, NULL, NULL, NULL, 2, 1, 170.00, 25.00, 180.00, 180.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(524, 'GROC-76145759', '76145759', '76145759', NULL, NULL, 'TOBLERONE 35g', NULL, NULL, NULL, NULL, 2, 1, 50.00, 25.00, 58.00, 58.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(525, 'GROC-7622202272493', '7622202272493', '7622202272493', NULL, NULL, 'DAIRY MILK  CRISP-IT 32g', NULL, NULL, NULL, NULL, 2, 1, 40.00, 25.00, 45.00, 45.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(526, 'GROC-7622210086679', '7622210086679', '7622210086679', NULL, NULL, 'DAIRY MILK FRUIT&NUTS', NULL, NULL, NULL, NULL, 2, 1, 34.00, 25.00, 38.00, 38.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(527, 'GROC-7622300501549', '7622300501549', '7622300501549', NULL, NULL, 'CHEEZ WHIZ 105g', NULL, NULL, NULL, NULL, 2, 1, 44.25, 25.00, 50.00, 50.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(528, 'GROC-794724750227', '794724750227', '794724750227', NULL, NULL, 'BIRCH TREE FORTIFIED 300G', NULL, NULL, NULL, NULL, 2, 1, 87.00, 25.00, 97.00, 97.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(529, 'GROC-799027941525', '799027941525', '799027941525', NULL, NULL, 'ASSORTED CREATIONS 10g', NULL, NULL, NULL, NULL, 2, 1, 60.00, 25.00, 75.00, 75.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(530, 'GROC-808086236135', '808086236135', '808086236135', NULL, NULL, 'MAGGI KARI', NULL, NULL, NULL, NULL, 2, 1, 17.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(531, 'GROC-829196784040', '829196784040', '829196784040', NULL, NULL, 'KNORR LIQUID SEASONING 12ml', NULL, NULL, NULL, NULL, 2, 1, 6.00, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(532, 'GROC-830057205499', '830057205499', '830057205499', NULL, NULL, 'QUAKER BANANA/HONEY 500G', NULL, NULL, NULL, NULL, 2, 1, 129.00, 25.00, 140.00, 140.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(533, 'GROC-839847123234', '839847123234', '839847123234', NULL, NULL, 'KING CUP  RED', NULL, NULL, NULL, NULL, 2, 1, 20.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(534, 'GROC-840164518689', '840164518689', '840164518689', NULL, NULL, 'MARVELON28', NULL, NULL, NULL, NULL, 2, 1, 320.00, 25.00, 340.00, 340.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(535, 'GROC-869903993006', '869903993006', '869903993006', NULL, NULL, 'RESBISCO COMBI 10s', NULL, NULL, NULL, NULL, 2, 1, 64.00, 25.00, 79.00, 79.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(536, 'GROC-8712045021958', '8712045021958', '8712045021958', NULL, NULL, 'LACTUM 1-3 150g', NULL, NULL, NULL, NULL, 2, 1, 110.00, 25.00, 128.00, 128.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(537, 'GROC-8712045030394', '8712045030394', '8712045030394', NULL, NULL, 'LACTUM 6-12 150g', NULL, NULL, NULL, NULL, 2, 1, 115.00, 25.00, 139.00, 139.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(538, 'GROC-8801038200026', '8801038200026', '8801038200026', NULL, NULL, 'DORCO BLADE PER PC', NULL, NULL, NULL, NULL, 2, 1, 3.25, 25.00, 5.00, 5.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(539, 'GROC-8801043014809', '8801043014809', '8801043014809', NULL, NULL, 'SHIN RAMYUN', NULL, NULL, NULL, NULL, 2, 1, 55.00, 25.00, 65.00, 65.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(540, 'GROC-8801043015226', '8801043015226', '8801043015226', NULL, NULL, 'NONGSHIM RAMEN', NULL, NULL, NULL, NULL, 2, 1, 74.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(541, 'GROC-8801043018951', '8801043018951', '8801043018951', NULL, NULL, 'RAMEN TOOMBA', NULL, NULL, NULL, NULL, 2, 1, 55.00, 25.00, 65.00, 65.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(542, 'GROC-8801045520117', '8801045520117', '8801045520117', NULL, NULL, 'BTS RAMEN YELLOW', NULL, NULL, NULL, NULL, 2, 1, 75.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(543, 'GROC-8801045520124', '8801045520124', '8801045520124', NULL, NULL, 'BTS RAMEN 120g', NULL, NULL, NULL, NULL, 2, 1, 75.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(544, 'GROC-8801062267712', '8801062267712', '8801062267712', NULL, NULL, 'PEPERO ALMOND 32g', NULL, NULL, NULL, NULL, 2, 1, 45.00, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(545, 'GROC-8801062862535', '8801062862535', '8801062862535', NULL, NULL, 'PEPERO STRAWBERRY 32g', NULL, NULL, NULL, NULL, 2, 1, 45.00, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(546, 'GROC-8801073113312', '8801073113312', '8801073113312', NULL, NULL, 'BULDAK CHEESE', NULL, NULL, NULL, NULL, 2, 1, 97.00, 25.00, 100.00, 100.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(547, 'GROC-8801073115088', '8801073115088', '8801073115088', NULL, NULL, 'BULDAK QUATRO CHEESE', NULL, NULL, NULL, NULL, 2, 1, 97.00, 25.00, 100.00, 100.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(548, 'GROC-8801073116153', '8801073116153', '8801073116153', NULL, NULL, 'BULDAK VIOLET', NULL, NULL, NULL, NULL, 2, 1, 97.00, 25.00, 100.00, 100.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(549, 'GROC-8809054400864', '8809054400864', '8809054400864', NULL, NULL, 'YOPPOKI CHEESE', NULL, NULL, NULL, NULL, 2, 1, 85.00, 25.00, 92.00, 92.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(550, 'GROC-8809054400888', '8809054400888', '8809054400888', NULL, NULL, 'YOPOKKI SWEET&SPICY', NULL, NULL, NULL, NULL, 2, 1, 85.00, 25.00, 92.00, 92.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(551, 'GROC-8850006590355', '8850006590355', '8850006590355', NULL, NULL, 'TENDER CARE CLASSIC MILD 50G', NULL, NULL, NULL, NULL, 2, 1, 27.25, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(552, 'GROC-8850006593363', '8850006593363', '8850006593363', NULL, NULL, 'TENDER CARE SAKURA 50G', NULL, NULL, NULL, NULL, 2, 1, 31.50, 25.00, 37.00, 37.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(553, 'GROC-8850006946312', '8850006946312', '8850006946312', NULL, NULL, 'TENDER CARE 25G', NULL, NULL, NULL, NULL, 2, 1, 18.00, 25.00, 25.00, 25.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(554, 'GROC-8850007373261', '8850007373261', '8850007373261', NULL, NULL, 'MODESS  LONG', NULL, NULL, NULL, NULL, 2, 1, 53.00, 25.00, 57.00, 57.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(555, 'GROC-8850389100769', '8850389100769', '8850389100769', NULL, NULL, 'MOGU MOGU 320ML', NULL, NULL, NULL, NULL, 2, 1, 45.00, 25.00, 50.00, 50.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(556, 'GROC-8853133060593', '8853133060593', '8853133060593', NULL, NULL, 'MARSMALLOW', NULL, NULL, NULL, NULL, 2, 1, 4.00, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(557, 'GROC-8872062789429', '8872062789429', '8872062789429', NULL, NULL, 'SOUR CANDY', NULL, NULL, NULL, NULL, 2, 1, 4.00, 25.00, 8.00, 8.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(558, 'GROC-8888008109374', '8888008109374', '8888008109374', NULL, NULL, 'POLIDENT 20g', NULL, NULL, NULL, NULL, 2, 1, 130.00, 25.00, 149.00, 149.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(559, 'GROC-8904181519387', '8904181519387', '8904181519387', NULL, NULL, 'NOVAFLORA', NULL, NULL, NULL, NULL, 2, 1, 30.00, 25.00, 42.00, 42.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(560, 'GROC-8993175538145', '8993175538145', '8993175538145', NULL, NULL, 'RICHEESE WAFER', NULL, NULL, NULL, NULL, 2, 1, 11.05, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(561, 'GROC-8993175539241', '8993175539241', '8993175539241', NULL, NULL, 'RICHOCO', NULL, NULL, NULL, NULL, 2, 1, 11.05, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(562, 'GROC-8993175544511', '8993175544511', '8993175544511', NULL, NULL, 'NEXTAR SOFT COOKIE', NULL, NULL, NULL, NULL, 2, 1, 10.25, 25.00, 12.00, 12.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(563, 'GROC-8996001410226', '8996001410226', '8996001410226', NULL, NULL, 'KOPIKO BLACK SINGLE', NULL, NULL, NULL, NULL, 2, 1, 7.70, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(564, 'GROC-8996001414309', '8996001414309', '8996001414309', NULL, NULL, 'KOPIKO BLANCA SINGLE', NULL, NULL, NULL, NULL, 2, 1, 8.65, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(565, 'GROC-8996001600597', '8996001600597', '8996001600597', NULL, NULL, 'KOPIKO LUCKY DAY', NULL, NULL, NULL, NULL, 2, 1, 21.25, 25.00, 27.00, 27.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(566, 'GROC-8997035600027', '8997035600027', '8997035600027', NULL, NULL, 'POCARI SWEAT 500ML', NULL, NULL, NULL, NULL, 2, 1, 50.00, 25.00, 55.00, 55.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(567, 'GROC-8998666001726', '8998666001726', '8998666001726', NULL, NULL, 'KOPIKO BLANCA TWIN PACK', NULL, NULL, NULL, NULL, 2, 1, 13.22, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(568, 'GROC-8998866200301', '8998866200301', '8998866200301', NULL, NULL, 'MI SEDAAP', NULL, NULL, NULL, NULL, 2, 1, 25.00, 25.00, 28.00, 28.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(569, 'GROC-8998866610810', '8998866610810', '8998866610810', NULL, NULL, 'WINGS FLORAL FRESH', NULL, NULL, NULL, NULL, 2, 1, 6.50, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(570, 'GROC-8998866610926', '8998866610926', '8998866610926', NULL, NULL, 'WINGS KALAMANSI', NULL, NULL, NULL, NULL, 2, 1, 6.50, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(571, 'GROC-8998866622707', '8998866622707', '8998866622707', NULL, NULL, 'WINGS YELLOW', NULL, NULL, NULL, NULL, 2, 1, 6.50, 25.00, 7.00, 7.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(572, 'GROC-8998898337440', '8998898337440', '8998898337440', NULL, NULL, 'TOLAK HANGIN ROLL ON 10ML', NULL, NULL, NULL, NULL, 2, 1, 47.25, 25.00, 60.00, 60.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(573, 'GROC-904433525348', '904433525348', '904433525348', NULL, NULL, 'YAKULT', NULL, NULL, NULL, NULL, 2, 1, 11.00, 25.00, 13.00, 13.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(574, 'GROC-911617553196', '911617553196', '911617553196', NULL, NULL, 'MEGA  MACKAREL 155G', NULL, NULL, NULL, NULL, 2, 1, 27.75, 25.00, 32.00, 32.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(575, 'GROC-923446873529', '923446873529', '923446873529', NULL, NULL, 'ASSORTED CLAY', NULL, NULL, NULL, NULL, 2, 1, 8.00, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(576, 'GROC-929973113442', '929973113442', '929973113442', NULL, NULL, 'SCOTCH TAPE WHITE 1/4INCH', NULL, NULL, NULL, NULL, 2, 1, 12.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(577, 'GROC-931387738784', '931387738784', '931387738784', NULL, NULL, 'STAR CORN BEEF  150G', NULL, NULL, NULL, NULL, 2, 1, 37.75, 25.00, 42.00, 42.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(578, 'GROC-934270564804', '934270564804', '934270564804', NULL, NULL, 'BUSCOPAN VENUS', NULL, NULL, NULL, NULL, 2, 1, 40.00, 25.00, 45.00, 45.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(579, 'GROC-939333704470', '939333704470', '939333704470', NULL, NULL, 'FRESCA TUNA AFRITADA 175G', NULL, NULL, NULL, NULL, 2, 1, 26.00, 25.00, 31.00, 31.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(580, 'GROC-941118696108', '941118696108', '941118696108', NULL, NULL, 'CREATIONS RUB OIL 10ml', NULL, NULL, NULL, NULL, 2, 1, 80.00, 25.00, 90.00, 90.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(581, 'GROC-9415007002888', '9415007002888', '9415007002888', NULL, NULL, 'ANMUM PLAIN 180g', NULL, NULL, NULL, NULL, 2, 1, 195.00, 25.00, 215.00, 215.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL);
INSERT INTO `products` (`id`, `sku`, `barcode`, `piece_barcode`, `pack_barcode`, `case_barcode`, `product_name`, `brand`, `default_supplier_id`, `product_size`, `image_url`, `category_id`, `unit_id`, `cost_price`, `retail_markup`, `sell_price`, `piece_price`, `discounted_retail_price`, `wholesale_price`, `wholesale_markup`, `case_price`, `pack_price`, `pieces_per_pack`, `pieces_per_case`, `min_wholesale_qty`, `vat_rate`, `is_medicine`, `is_rx`, `is_regulated`, `requires_batch`, `track_expiry`, `min_stock`, `reorder_level`, `expiry_date`, `is_active`, `created_at`, `updated_at`) VALUES
(582, 'GROC-955078839215', '955078839215', '955078839215', NULL, NULL, 'UH SUPRACID PER PC', NULL, NULL, NULL, NULL, 2, 1, 1.00, 25.00, 3.00, 3.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(583, 'GROC-9556001132154', '9556001132154', '9556001132154', NULL, NULL, 'CERELAC MIXED FRUIT&SOYA 120g', NULL, NULL, NULL, NULL, 2, 1, 78.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(584, 'GROC-9556001132291', '9556001132291', '9556001132291', NULL, NULL, 'CERELAC RICE/SOYA 250g', NULL, NULL, NULL, NULL, 2, 1, 130.00, 25.00, 160.00, 160.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(585, 'GROC-9556001132468', '9556001132468', '9556001132468', NULL, NULL, 'CERELAC WHEAT BANANA/MILK 250g', NULL, NULL, NULL, NULL, 2, 1, 145.00, 25.00, 164.00, 164.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(586, 'GROC-9556001132499', '9556001132499', '9556001132499', NULL, NULL, 'CERELAC WHEATBNANA/MILK 120g', NULL, NULL, NULL, NULL, 2, 1, 78.00, 25.00, 85.00, 85.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(587, 'GROC-9556001210876', '9556001210876', '9556001210876', NULL, NULL, 'CERELAC 20g', NULL, NULL, NULL, NULL, 2, 1, 13.00, 25.00, 15.00, 15.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(588, 'GROC-9556182023234', '9556182023234', '9556182023234', NULL, NULL, 'DAIRY MILK PLAIN', NULL, NULL, NULL, NULL, 2, 1, 32.00, 25.00, 35.00, 35.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(589, 'GROC-9556182023258', '9556182023258', '9556182023258', NULL, NULL, 'DAIRY MILK PLAIN', NULL, NULL, NULL, NULL, 2, 1, 60.00, 25.00, 70.00, 70.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(590, 'GROC-959373315580', '959373315580', '959373315580', NULL, NULL, 'ASSORTED SHERBY NIPPLE', NULL, NULL, NULL, NULL, 2, 1, 19.00, 25.00, 30.00, 30.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(591, 'GROC-965501570417', '965501570417', '965501570417', NULL, NULL, 'SKY FLAKES CRACKERS 10s', NULL, NULL, NULL, NULL, 2, 1, 57.50, 25.00, 69.00, 69.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(592, 'GROC-981190629427', '981190629427', '981190629427', NULL, NULL, 'FITA CRACKERS 10s', NULL, NULL, NULL, NULL, 2, 1, 60.00, 25.00, 75.00, 75.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(593, 'GROC-985276102644', '985276102644', '985276102644', NULL, NULL, 'BONAMINE 12.5(MECLIZINE)', NULL, NULL, NULL, NULL, 2, 1, 15.00, 25.00, 18.00, 18.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(594, 'GROC-985460846521', '985460846521', '985460846521', NULL, NULL, 'GATORADE 230ML', NULL, NULL, NULL, NULL, 2, 1, 16.00, 25.00, 22.00, 22.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(595, 'GROC-990397077801', '990397077801', '990397077801', NULL, NULL, 'BIOFLU', NULL, NULL, NULL, NULL, 2, 1, 8.08, 25.00, 10.00, 10.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL),
(596, 'GROC-991490599320', '991490599320', '991490599320', NULL, NULL, 'MAXVIT', NULL, NULL, NULL, NULL, 2, 1, 14.83, 25.00, 17.00, 17.00, 0.00, 0.00, 10.00, 0.00, 0.00, 1.00, 1.00, 12.00, 0.00, 0, 0, 0, 0, 0, 0.00, 0.00, NULL, 1, '2026-07-22 20:10:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `po_no` varchar(40) DEFAULT NULL,
  `supplier_id` int(10) UNSIGNED NOT NULL,
  `purchase_date` date NOT NULL,
  `total_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('DRAFT','RECEIVED','CANCELLED') NOT NULL DEFAULT 'RECEIVED',
  `received_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `batch_no` varchar(80) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `qty` decimal(12,2) NOT NULL,
  `unit_cost` decimal(12,2) NOT NULL,
  `line_total` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL,
  `po_number` varchar(50) NOT NULL,
  `supplier_name` varchar(120) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Draft',
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_number`, `supplier_name`, `status`, `total_amount`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '122514', 'KCC Mall Zamboanga', 'Ordered', 5.00, 'Can Goods', 1, '2026-01-12 07:38:15', '2026-01-12 07:38:15'),
(4, '0214', 'Nature spring', 'Ordered', 50.00, NULL, 1, '2026-07-23 02:30:36', '2026-07-23 02:30:36');

-- --------------------------------------------------------

--
-- Table structure for table `restock_requests`
--

CREATE TABLE `restock_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `requested_qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `available_qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shortage_qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('PENDING','APPROVED','RESOLVED') NOT NULL DEFAULT 'PENDING',
  `requested_by` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `resolved_by` int(10) UNSIGNED DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `requested_at` datetime NOT NULL DEFAULT current_timestamp(),
  `approved_at` datetime DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `resolved_batch_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `return_date` date NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reason` varchar(200) NOT NULL,
  `refund_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `processed_by` varchar(80) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `role_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'admin'),
(2, 'cashier'),
(4, 'inventory'),
(3, 'pharmacist');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_no` varchar(40) NOT NULL,
  `sale_datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `transaction_type` enum('RETAIL','WHOLESALE','CREDIT') NOT NULL DEFAULT 'RETAIL',
  `due_date` date DEFAULT NULL,
  `prescription_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `vat_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('CASH','GCASH','MAYA','CARD','BANK_TRANSFER','MIXED','CREDIT') NOT NULL DEFAULT 'CASH',
  `payment_provider` varchar(20) DEFAULT NULL,
  `payment_ref` varchar(100) DEFAULT NULL,
  `cash_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cashless_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `change_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('OPEN','PAID','VOID','REFUNDED') NOT NULL DEFAULT 'PAID',
  `cashier_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `invoice_no`, `sale_datetime`, `customer_id`, `transaction_type`, `due_date`, `prescription_id`, `subtotal`, `discount_total`, `vat_total`, `grand_total`, `payment_method`, `payment_provider`, `payment_ref`, `cash_amount`, `cashless_amount`, `amount_paid`, `balance_due`, `change_amount`, `status`, `cashier_id`, `created_at`) VALUES
(19, 'INV20260120055247521', '2026-01-20 12:52:47', NULL, 'RETAIL', NULL, NULL, 1.90, 0.00, 0.00, 1.90, 'CASH', NULL, NULL, 0.00, 0.00, 1.90, 0.00, 0.00, 'PAID', 1, '2026-01-20 12:52:47'),
(20, 'INV20260120060005361', '2026-01-20 13:00:05', NULL, 'RETAIL', NULL, NULL, 7.60, 0.00, 0.00, 7.60, 'CASH', NULL, NULL, 0.00, 0.00, 7.60, 0.00, 0.00, 'PAID', 1, '2026-01-20 13:00:05'),
(23, 'INV20260719032152666', '2026-07-18 18:21:52', NULL, 'RETAIL', NULL, NULL, 56.00, 0.00, 0.00, 56.00, 'CASH', NULL, NULL, 56.00, 0.00, 56.00, 0.00, 0.00, 'PAID', 1, '2026-07-18 18:21:52'),
(27, 'INV20260722051701995', '2026-07-21 20:17:01', NULL, 'RETAIL', NULL, NULL, 550.00, 0.00, 0.00, 550.00, 'CASH', NULL, NULL, 550.00, 0.00, 550.00, 0.00, 0.00, 'PAID', 2, '2026-07-21 20:17:01'),
(29, 'INV20260722055404399', '2026-07-21 20:54:04', NULL, 'RETAIL', NULL, NULL, 117.50, 0.00, 0.00, 117.50, 'CASH', NULL, NULL, 117.50, 0.00, 117.50, 0.00, 0.00, 'PAID', 2, '2026-07-21 20:54:04'),
(30, 'INV20260723053601444', '2026-07-22 20:36:01', NULL, 'RETAIL', NULL, NULL, 78.00, 0.00, 0.00, 78.00, 'CASH', NULL, NULL, 500.00, 0.00, 500.00, 0.00, 422.00, 'PAID', 2, '2026-07-22 20:36:01'),
(31, 'INV20260723053959476', '2026-07-22 20:39:59', NULL, 'RETAIL', NULL, NULL, 390.00, 0.00, 0.00, 390.00, 'CASH', NULL, NULL, 500.00, 0.00, 500.00, 0.00, 110.00, 'PAID', 2, '2026-07-22 20:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `sale_approvals`
--

CREATE TABLE `sale_approvals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `approval_type` enum('RX_REQUIRED','REGULATED_ITEM','PRICE_OVERRIDE','VOID','REFUND') NOT NULL,
  `approved_by` int(10) UNSIGNED NOT NULL,
  `approval_note` varchar(255) DEFAULT NULL,
  `approved_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `qty` decimal(12,2) NOT NULL,
  `sale_unit` enum('PIECE','PACK','BOX','CASE') NOT NULL DEFAULT 'PIECE',
  `unit_multiplier` decimal(12,2) NOT NULL DEFAULT 1.00,
  `pricing_tier` enum('RETAIL','DISCOUNTED','WHOLESALE','CASE','MANUAL') NOT NULL DEFAULT 'RETAIL',
  `unit_price` decimal(12,2) NOT NULL,
  `cost_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL,
  `vat_amount` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `batch_id`, `qty`, `sale_unit`, `unit_multiplier`, `pricing_tier`, `unit_price`, `cost_price`, `discount`, `line_total`, `vat_amount`) VALUES
(6, 30, 507, 13, 1.00, 'CASE', 1.00, 'RETAIL', 78.00, 78.00, 0.00, 78.00, 0.00),
(7, 31, 507, 13, 5.00, 'PIECE', 1.00, 'RETAIL', 78.00, 78.00, 0.00, 390.00, 0.00);

--
-- Triggers `sale_items`
--
DELIMITER $$
CREATE TRIGGER `trg_sale_items_validate_batch` BEFORE INSERT ON `sale_items` FOR EACH ROW BEGIN
  DECLARE req_batch TINYINT(1);
  DECLARE track_exp TINYINT(1);
  DECLARE exp DATE;

  SELECT requires_batch, track_expiry INTO req_batch, track_exp
  FROM products WHERE id = NEW.product_id LIMIT 1;

  IF req_batch = 1 AND NEW.batch_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Batch is required for this product.';
  END IF;

  IF track_exp = 1 AND NEW.batch_id IS NOT NULL THEN
    SELECT expiry_date INTO exp FROM inventory_batches WHERE id=NEW.batch_id LIMIT 1;
    IF exp IS NOT NULL AND exp < CURDATE() THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot sell expired batch.';
    END IF;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `stock_adjustments`
--

CREATE TABLE `stock_adjustments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `system_qty` decimal(12,2) NOT NULL,
  `actual_qty` decimal(12,2) NOT NULL,
  `difference_qty` decimal(12,2) NOT NULL,
  `reason` enum('ENCODING_ERROR','COUNTING_CORRECTION','MISSING_STOCK','UNRECORDED_DAMAGE','WRONG_PACK_CONVERSION','OPENING_INVENTORY_CORRECTION','OTHER') NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `adjusted_by` int(10) UNSIGNED DEFAULT NULL,
  `adjusted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `movement_type` enum('PURCHASE','SALE','RETURN','ADJUSTMENT','WASTAGE','BO_HOLD','SUPPLIER_RETURN','REPLACEMENT_RECEIPT','MANUAL_STOCK_OUT','TRANSFER_IN','TRANSFER_OUT') NOT NULL,
  `qty_change` decimal(12,2) NOT NULL,
  `ref_table` varchar(30) DEFAULT NULL,
  `ref_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `performed_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `batch_id`, `movement_type`, `qty_change`, `ref_table`, `ref_id`, `notes`, `performed_by`, `created_at`) VALUES
(18, 507, 13, 'PURCHASE', 10.00, 'inventory_batches', 13, 'Stock-in', 1, '2026-07-22 20:33:18'),
(19, 507, 13, 'SALE', -1.00, 'sales', 30, 'INV20260723053601444', 2, '2026-07-22 20:36:01'),
(20, 507, 13, 'SALE', -5.00, 'sales', 31, 'INV20260723053959476', 2, '2026-07-22 20:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(10) UNSIGNED NOT NULL,
  `supplier_name` varchar(150) NOT NULL,
  `contact_person` varchar(120) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `contact_person`, `phone`, `email`, `address`, `is_active`, `created_at`) VALUES
(1, 'KCC Supermarket', NULL, NULL, NULL, NULL, 1, '2026-07-22 20:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_price_history`
--

CREATE TABLE `supplier_price_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `supplier_id` int(10) UNSIGNED DEFAULT NULL,
  `old_cost` decimal(12,2) DEFAULT NULL,
  `new_cost` decimal(12,2) NOT NULL,
  `source` varchar(40) NOT NULL DEFAULT 'PRODUCT',
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `changed_by` int(10) UNSIGNED DEFAULT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier_price_history`
--

INSERT INTO `supplier_price_history` (`id`, `product_id`, `supplier_id`, `old_cost`, `new_cost`, `source`, `reference_id`, `changed_by`, `changed_at`) VALUES
(1, 34, NULL, 125.00, 20.00, 'STOCK_IN', 6, 1, '2026-07-22 19:23:16'),
(2, 34, NULL, 20.00, 500.00, 'STOCK_IN', 9, 1, '2026-07-22 19:37:19'),
(3, 507, NULL, NULL, 78.00, 'STOCK_IN', 13, 1, '2026-07-22 20:33:18');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_returns`
--

CREATE TABLE `supplier_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` int(10) UNSIGNED NOT NULL,
  `entered_qty` decimal(12,2) NOT NULL,
  `unit_type` enum('PIECE','PACK') NOT NULL DEFAULT 'PIECE',
  `unit_multiplier` decimal(12,2) NOT NULL DEFAULT 1.00,
  `piece_qty` decimal(12,2) NOT NULL,
  `deduction_timing` enum('IMMEDIATE','ON_RETURN') NOT NULL DEFAULT 'IMMEDIATE',
  `status` enum('FOR_RETURN','AWAITING_SUPPLIER','RETURNED_TO_SUPPLIER','REPLACED','CREDITED','REFUNDED','REJECTED_BY_SUPPLIER') NOT NULL DEFAULT 'FOR_RETURN',
  `sellable_deducted` tinyint(1) NOT NULL DEFAULT 0,
  `holding_qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reference_no` varchar(100) DEFAULT NULL,
  `remarks` varchar(500) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier_return_status_history`
--

CREATE TABLE `supplier_return_status_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_return_id` bigint(20) UNSIGNED NOT NULL,
  `old_status` varchar(40) DEFAULT NULL,
  `new_status` varchar(40) NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `changed_by` int(10) UNSIGNED DEFAULT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` smallint(5) UNSIGNED NOT NULL,
  `unit_name` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `unit_name`) VALUES
(3, 'bottle'),
(2, 'box'),
(6, 'g'),
(5, 'kg'),
(7, 'ml'),
(8, 'pack'),
(1, 'pcs'),
(4, 'sachet');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` tinyint(3) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `contact_number`, `address`, `password_hash`, `role_id`, `is_active`, `created_at`, `last_login`) VALUES
(1, 'admin', 'Administrator', '09552274155', 'Zamboanga City', '$2y$10$.jFlFluFqALD3obsxq3RF.JZe4.lQq8DPEUcxvmEMxLiRCRfQfLsS', 1, 1, '2026-01-05 12:43:27', '2026-07-22 19:09:50'),
(2, 'cashier', 'Cashier', '5445521', 'Zamboanga City', '$2y$10$Hb22efCzC45UfFFW12CTueCt8YQL8aERU2FvgCIUIE.xpoduuD/hy', 2, 1, '2026-01-05 12:43:27', '2026-07-22 19:09:55'),
(3, 'pharma', 'Pharmacist', NULL, NULL, '$2y$10$f37xiIwfwR/UyO5SRp.L3.NTYyK..PUG.4E4r8acl6RiGL25uoa5u', 3, 1, '2026-01-05 12:43:27', '2026-01-13 12:59:35'),
(4, 'inventory', 'Inventory Staff', NULL, NULL, '$2y$10$MdTMNcS8Lb.o0VjD2GoU1u4df0nMuhEo5drgTVqK76uD0NaLdvNi.', 4, 1, '2026-01-05 12:43:27', '2026-01-13 13:00:10');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_stock_per_product`
-- (See below for the actual view)
--
CREATE TABLE `v_stock_per_product` (
`product_id` int(10) unsigned
,`sku` varchar(60)
,`product_name` varchar(200)
,`stock_on_hand` decimal(34,2)
);

-- --------------------------------------------------------

--
-- Structure for view `v_stock_per_product`
--
DROP TABLE IF EXISTS `v_stock_per_product`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_stock_per_product`  AS SELECT `p`.`id` AS `product_id`, `p`.`sku` AS `sku`, `p`.`product_name` AS `product_name`, coalesce(sum(`b`.`qty_on_hand`),0) AS `stock_on_hand` FROM (`products` `p` left join `inventory_batches` `b` on(`b`.`product_id` = `p`.`id`)) GROUP BY `p`.`id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_settings`
--
ALTER TABLE `app_settings`
  ADD PRIMARY KEY (`name`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_user_date` (`user_id`,`created_at`);

--
-- Indexes for table `bad_orders`
--
ALTER TABLE `bad_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bo_product` (`product_id`),
  ADD KEY `idx_bo_batch` (`batch_id`),
  ADD KEY `idx_bo_created` (`created_at`);

--
-- Indexes for table `banking_transactions`
--
ALTER TABLE `banking_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_shift_cashier` (`cashier_id`,`opened_at`);

--
-- Indexes for table `cash_movements`
--
ALTER TABLE `cash_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cash_movements_shift` (`shift_id`),
  ADD KEY `idx_cash_movements_cashier_date` (`cashier_id`,`created_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`),
  ADD KEY `fk_cat_parent` (`parent_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_customer_name` (`full_name`);

--
-- Indexes for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cp_customer` (`customer_id`),
  ADD KEY `idx_cp_sale` (`sale_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_batches`
--
ALTER TABLE `inventory_batches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_batch_product` (`product_id`),
  ADD KEY `idx_batch_expiry` (`expiry_date`),
  ADD KEY `idx_batch_onhand` (`qty_on_hand`),
  ADD KEY `fk_batch_supplier` (`supplier_id`);

--
-- Indexes for table `manual_stock_outs`
--
ALTER TABLE `manual_stock_outs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mso_product` (`product_id`),
  ADD KEY `idx_mso_batch` (`batch_id`),
  ADD KEY `idx_mso_date` (`created_at`);

--
-- Indexes for table `medicine_details`
--
ALTER TABLE `medicine_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `payroll_allowances`
--
ALTER TABLE `payroll_allowances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_allow_user` (`user_id`);

--
-- Indexes for table `payroll_deductions`
--
ALTER TABLE `payroll_deductions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_deduct_user` (`user_id`);

--
-- Indexes for table `payroll_employee_rates`
--
ALTER TABLE `payroll_employee_rates`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `payroll_payslips`
--
ALTER TABLE `payroll_payslips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payslip_user` (`user_id`),
  ADD KEY `idx_payslip_run` (`run_id`);

--
-- Indexes for table `payroll_periods`
--
ALTER TABLE `payroll_periods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_run_period` (`period_id`);

--
-- Indexes for table `payroll_settings`
--
ALTER TABLE `payroll_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_time_entries`
--
ALTER TABLE `payroll_time_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_time_user_date` (`user_id`,`work_date`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_rx_number` (`rx_number`),
  ADD KEY `fk_rx_customer` (`customer_id`),
  ADD KEY `fk_rx_user` (`created_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `barcode` (`barcode`),
  ADD UNIQUE KEY `uq_products_piece_barcode` (`piece_barcode`),
  ADD UNIQUE KEY `uq_products_pack_barcode` (`pack_barcode`),
  ADD UNIQUE KEY `uq_products_case_barcode` (`case_barcode`),
  ADD KEY `idx_products_name` (`product_name`),
  ADD KEY `fk_products_cat` (`category_id`),
  ADD KEY `fk_products_unit` (`unit_id`),
  ADD KEY `idx_products_default_supplier` (`default_supplier_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_purchases_date` (`purchase_date`),
  ADD KEY `fk_purchase_supplier` (`supplier_id`),
  ADD KEY `fk_purchase_user` (`received_by`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pi_purchase` (`purchase_id`),
  ADD KEY `fk_pi_product` (`product_id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_number` (`po_number`);

--
-- Indexes for table `restock_requests`
--
ALTER TABLE `restock_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_restock_status` (`status`),
  ADD KEY `idx_restock_product` (`product_id`),
  ADD KEY `idx_restock_requested_at` (`requested_at`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_no` (`invoice_no`),
  ADD KEY `idx_sales_date` (`sale_datetime`),
  ADD KEY `fk_sales_customer` (`customer_id`),
  ADD KEY `fk_sales_rx` (`prescription_id`),
  ADD KEY `fk_sales_cashier` (`cashier_id`);

--
-- Indexes for table `sale_approvals`
--
ALTER TABLE `sale_approvals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_approval_sale` (`sale_id`),
  ADD KEY `fk_approval_user` (`approved_by`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sale_items_sale` (`sale_id`),
  ADD KEY `idx_sale_items_product` (`product_id`),
  ADD KEY `fk_si_batch` (`batch_id`);

--
-- Indexes for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_adjustment_product` (`product_id`),
  ADD KEY `idx_adjustment_date` (`adjusted_at`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_move_product_date` (`product_id`,`created_at`),
  ADD KEY `fk_move_batch` (`batch_id`),
  ADD KEY `fk_move_user` (`performed_by`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_supplier_name` (`supplier_name`);

--
-- Indexes for table `supplier_price_history`
--
ALTER TABLE `supplier_price_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_price_history_product` (`product_id`),
  ADD KEY `idx_price_history_supplier` (`supplier_id`),
  ADD KEY `idx_price_history_changed` (`changed_at`);

--
-- Indexes for table `supplier_returns`
--
ALTER TABLE `supplier_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sr_status` (`status`),
  ADD KEY `idx_sr_product` (`product_id`),
  ADD KEY `idx_sr_supplier` (`supplier_id`),
  ADD KEY `idx_sr_batch` (`batch_id`);

--
-- Indexes for table `supplier_return_status_history`
--
ALTER TABLE `supplier_return_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sr_history_return` (`supplier_return_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_name` (`unit_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `bad_orders`
--
ALTER TABLE `bad_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `banking_transactions`
--
ALTER TABLE `banking_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cash_movements`
--
ALTER TABLE `cash_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_payments`
--
ALTER TABLE `customer_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inventory_batches`
--
ALTER TABLE `inventory_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `manual_stock_outs`
--
ALTER TABLE `manual_stock_outs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll_allowances`
--
ALTER TABLE `payroll_allowances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll_deductions`
--
ALTER TABLE `payroll_deductions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll_payslips`
--
ALTER TABLE `payroll_payslips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payroll_periods`
--
ALTER TABLE `payroll_periods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payroll_time_entries`
--
ALTER TABLE `payroll_time_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=597;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `restock_requests`
--
ALTER TABLE `restock_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `sale_approvals`
--
ALTER TABLE `sale_approvals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `supplier_price_history`
--
ALTER TABLE `supplier_price_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `supplier_returns`
--
ALTER TABLE `supplier_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier_return_status_history`
--
ALTER TABLE `supplier_return_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  ADD CONSTRAINT `fk_shift_user` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `cash_movements`
--
ALTER TABLE `cash_movements`
  ADD CONSTRAINT `fk_cash_movements_cashier` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cash_movements_shift` FOREIGN KEY (`shift_id`) REFERENCES `cashier_shifts` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_cat_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD CONSTRAINT `fk_cp_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cp_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inventory_batches`
--
ALTER TABLE `inventory_batches`
  ADD CONSTRAINT `fk_batch_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_batch_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `medicine_details`
--
ALTER TABLE `medicine_details`
  ADD CONSTRAINT `fk_med_prod` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payroll_allowances`
--
ALTER TABLE `payroll_allowances`
  ADD CONSTRAINT `fk_payroll_allow_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payroll_deductions`
--
ALTER TABLE `payroll_deductions`
  ADD CONSTRAINT `fk_payroll_deduct_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payroll_employee_rates`
--
ALTER TABLE `payroll_employee_rates`
  ADD CONSTRAINT `fk_payroll_rate_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payroll_payslips`
--
ALTER TABLE `payroll_payslips`
  ADD CONSTRAINT `fk_payslip_run` FOREIGN KEY (`run_id`) REFERENCES `payroll_runs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_payslip_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD CONSTRAINT `fk_payroll_run_period` FOREIGN KEY (`period_id`) REFERENCES `payroll_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payroll_time_entries`
--
ALTER TABLE `payroll_time_entries`
  ADD CONSTRAINT `fk_payroll_time_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `fk_rx_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rx_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_products_unit` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `fk_purchase_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_purchase_user` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `fk_pi_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pi_purchase` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_cashier` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sales_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sales_rx` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `sale_approvals`
--
ALTER TABLE `sale_approvals`
  ADD CONSTRAINT `fk_approval_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_approval_user` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `fk_si_batch` FOREIGN KEY (`batch_id`) REFERENCES `inventory_batches` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_si_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_si_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `fk_move_batch` FOREIGN KEY (`batch_id`) REFERENCES `inventory_batches` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_move_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_move_user` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
--
-- Database: `pos_pharmacy_grocery_orphaned_20260718`
--
CREATE DATABASE IF NOT EXISTS `pos_pharmacy_grocery_orphaned_20260718` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pos_pharmacy_grocery_orphaned_20260718`;
--
-- Database: `pps`
--
CREATE DATABASE IF NOT EXISTS `pps` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pps`;
--
-- Database: `salesandinventory`
--
CREATE DATABASE IF NOT EXISTS `salesandinventory` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `salesandinventory`;

-- --------------------------------------------------------

--
-- Table structure for table `tbladjustment`
--
-- Error reading structure for table salesandinventory.tbladjustment: #1932 - Table 'salesandinventory.tbladjustment' doesn't exist in engine
-- Error reading data for table salesandinventory.tbladjustment: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tbladjustment`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblaudit`
--
-- Error reading structure for table salesandinventory.tblaudit: #1932 - Table 'salesandinventory.tblaudit' doesn't exist in engine
-- Error reading data for table salesandinventory.tblaudit: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblaudit`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblcart`
--
-- Error reading structure for table salesandinventory.tblcart: #1932 - Table 'salesandinventory.tblcart' doesn't exist in engine
-- Error reading data for table salesandinventory.tblcart: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblcart`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblcashdrawer`
--
-- Error reading structure for table salesandinventory.tblcashdrawer: #1932 - Table 'salesandinventory.tblcashdrawer' doesn't exist in engine
-- Error reading data for table salesandinventory.tblcashdrawer: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblcashdrawer`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblcustomer`
--
-- Error reading structure for table salesandinventory.tblcustomer: #1932 - Table 'salesandinventory.tblcustomer' doesn't exist in engine
-- Error reading data for table salesandinventory.tblcustomer: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblcustomer`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblday`
--
-- Error reading structure for table salesandinventory.tblday: #1932 - Table 'salesandinventory.tblday' doesn't exist in engine
-- Error reading data for table salesandinventory.tblday: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblday`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tbldiscount`
--
-- Error reading structure for table salesandinventory.tbldiscount: #1932 - Table 'salesandinventory.tbldiscount' doesn't exist in engine
-- Error reading data for table salesandinventory.tbldiscount: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tbldiscount`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblexpenses`
--
-- Error reading structure for table salesandinventory.tblexpenses: #1932 - Table 'salesandinventory.tblexpenses' doesn't exist in engine
-- Error reading data for table salesandinventory.tblexpenses: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblexpenses`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tbllog`
--
-- Error reading structure for table salesandinventory.tbllog: #1932 - Table 'salesandinventory.tbllog' doesn't exist in engine
-- Error reading data for table salesandinventory.tbllog: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tbllog`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblpayment`
--
-- Error reading structure for table salesandinventory.tblpayment: #1932 - Table 'salesandinventory.tblpayment' doesn't exist in engine
-- Error reading data for table salesandinventory.tblpayment: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblpayment`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblproduct`
--
-- Error reading structure for table salesandinventory.tblproduct: #1932 - Table 'salesandinventory.tblproduct' doesn't exist in engine
-- Error reading data for table salesandinventory.tblproduct: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblproduct`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblstockin`
--
-- Error reading structure for table salesandinventory.tblstockin: #1932 - Table 'salesandinventory.tblstockin' doesn't exist in engine
-- Error reading data for table salesandinventory.tblstockin: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblstockin`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tbltitle`
--
-- Error reading structure for table salesandinventory.tbltitle: #1932 - Table 'salesandinventory.tbltitle' doesn't exist in engine
-- Error reading data for table salesandinventory.tbltitle: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tbltitle`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--
-- Error reading structure for table salesandinventory.tbluser: #1932 - Table 'salesandinventory.tbluser' doesn't exist in engine
-- Error reading data for table salesandinventory.tbluser: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tbluser`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblvat`
--
-- Error reading structure for table salesandinventory.tblvat: #1932 - Table 'salesandinventory.tblvat' doesn't exist in engine
-- Error reading data for table salesandinventory.tblvat: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblvat`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `tblvoid`
--
-- Error reading structure for table salesandinventory.tblvoid: #1932 - Table 'salesandinventory.tblvoid' doesn't exist in engine
-- Error reading data for table salesandinventory.tblvoid: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `salesandinventory`.`tblvoid`' at line 1
--
-- Database: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
--
-- Database: `water_refilling_pos_ultimate`
--
CREATE DATABASE IF NOT EXISTS `water_refilling_pos_ultimate` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `water_refilling_pos_ultimate`;

-- --------------------------------------------------------

--
-- Table structure for table `app_settings`
--
-- Error reading structure for table water_refilling_pos_ultimate.app_settings: #1932 - Table 'water_refilling_pos_ultimate.app_settings' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.app_settings: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`app_settings`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `booking_orders`
--
-- Error reading structure for table water_refilling_pos_ultimate.booking_orders: #1932 - Table 'water_refilling_pos_ultimate.booking_orders' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.booking_orders: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`booking_orders`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `container_catalog`
--
-- Error reading structure for table water_refilling_pos_ultimate.container_catalog: #1932 - Table 'water_refilling_pos_ultimate.container_catalog' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.container_catalog: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`container_catalog`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `container_tracking`
--
-- Error reading structure for table water_refilling_pos_ultimate.container_tracking: #1932 - Table 'water_refilling_pos_ultimate.container_tracking' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.container_tracking: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`container_tracking`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--
-- Error reading structure for table water_refilling_pos_ultimate.customers: #1932 - Table 'water_refilling_pos_ultimate.customers' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.customers: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`customers`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `customer_users`
--
-- Error reading structure for table water_refilling_pos_ultimate.customer_users: #1932 - Table 'water_refilling_pos_ultimate.customer_users' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.customer_users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`customer_users`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--
-- Error reading structure for table water_refilling_pos_ultimate.expenses: #1932 - Table 'water_refilling_pos_ultimate.expenses' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.expenses: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`expenses`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `products`
--
-- Error reading structure for table water_refilling_pos_ultimate.products: #1932 - Table 'water_refilling_pos_ultimate.products' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.products: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`products`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--
-- Error reading structure for table water_refilling_pos_ultimate.sales: #1932 - Table 'water_refilling_pos_ultimate.sales' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.sales: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`sales`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--
-- Error reading structure for table water_refilling_pos_ultimate.sale_items: #1932 - Table 'water_refilling_pos_ultimate.sale_items' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.sale_items: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`sale_items`' at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Error reading structure for table water_refilling_pos_ultimate.users: #1932 - Table 'water_refilling_pos_ultimate.users' doesn't exist in engine
-- Error reading data for table water_refilling_pos_ultimate.users: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `water_refilling_pos_ultimate`.`users`' at line 1
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
