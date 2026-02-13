-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 15, 2026 at 01:29 PM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u307056987_ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `business`
--

CREATE TABLE `business` (
  `business_id` int(11) NOT NULL,
  `business_name` varchar(150) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `support_whatsapp` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gst_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `communication_logs`
--

CREATE TABLE `communication_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` enum('email','sms','whatsapp') DEFAULT NULL,
  `message` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `coupon_id` int(11) NOT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `owner_type` enum('admin','influencer') DEFAULT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `discount_type` enum('flat','percent') DEFAULT NULL,
  `discount_value` decimal(10,2) DEFAULT NULL,
  `min_order_value` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_zones`
--

CREATE TABLE `delivery_zones` (
  `zone_id` int(11) NOT NULL,
  `zone_name` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_zones`
--

INSERT INTO `delivery_zones` (`zone_id`, `zone_name`, `price`) VALUES
(1, 'Z1', 40.00),
(2, 'Z2', 60.00),
(3, 'Z3', 80.00),
(4, 'Z4', 120.00);

-- --------------------------------------------------------

--
-- Table structure for table `influencer_sales`
--

CREATE TABLE `influencer_sales` (
  `id` int(11) NOT NULL,
  `influencer_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `commission` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `address_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `delivery_charge` decimal(10,2) DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `payment_mode` enum('online','cod') DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `order_status` enum('placed','shipped','delivered','cancelled') DEFAULT 'placed',
  `tracking_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `gst_percent` decimal(5,2) DEFAULT NULL,
  `gst_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_status_logs`
--

CREATE TABLE `order_status_logs` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_verification`
--

CREATE TABLE `otp_verification` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `otp` varchar(6) DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `verified` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `gateway` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` enum('success','failed','pending') DEFAULT NULL,
  `response` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `return_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('requested','approved','rejected','completed') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `state_zone`
--

CREATE TABLE `state_zone` (
  `state_name` varchar(100) NOT NULL,
  `zone_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_logs`
--

CREATE TABLE `stock_logs` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `change_type` enum('add','remove','order','cancel') DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `issue` text DEFAULT NULL,
  `status` enum('open','in_progress','closed') DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer','influencer') DEFAULT 'customer',
  `status` enum('active','inactive','blocked') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `address_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address_line` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `is_default` tinyint(4) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `business`
--
ALTER TABLE `business`
  ADD PRIMARY KEY (`business_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `communication_logs`
--
ALTER TABLE `communication_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`coupon_id`),
  ADD UNIQUE KEY `coupon_code` (`coupon_code`);

--
-- Indexes for table `delivery_zones`
--
ALTER TABLE `delivery_zones`
  ADD PRIMARY KEY (`zone_id`);

--
-- Indexes for table `influencer_sales`
--
ALTER TABLE `influencer_sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `influencer_id` (`influencer_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `otp_verification`
--
ALTER TABLE `otp_verification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`return_id`);

--
-- Indexes for table `state_zone`
--
ALTER TABLE `state_zone`
  ADD PRIMARY KEY (`state_name`),
  ADD KEY `zone_id` (`zone_id`);

--
-- Indexes for table `stock_logs`
--
ALTER TABLE `stock_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`ticket_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `business`
--
ALTER TABLE `business`
  MODIFY `business_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `communication_logs`
--
ALTER TABLE `communication_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `coupon_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_zones`
--
ALTER TABLE `delivery_zones`
  MODIFY `zone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `influencer_sales`
--
ALTER TABLE `influencer_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otp_verification`
--
ALTER TABLE `otp_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `return_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_logs`
--
ALTER TABLE `stock_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `influencer_sales`
--
ALTER TABLE `influencer_sales`
  ADD CONSTRAINT `influencer_sales_ibfk_1` FOREIGN KEY (`influencer_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `influencer_sales_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `user_addresses` (`address_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  ADD CONSTRAINT `order_status_logs_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `state_zone`
--
ALTER TABLE `state_zone`
  ADD CONSTRAINT `state_zone_ibfk_1` FOREIGN KEY (`zone_id`) REFERENCES `delivery_zones` (`zone_id`);

--
-- Constraints for table `stock_logs`
--
ALTER TABLE `stock_logs`
  ADD CONSTRAINT `stock_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
// random records for testing
-- Insert Business Information
INSERT INTO `business` (`business_id`, `business_name`, `logo`, `contact_email`, `contact_phone`, `support_whatsapp`, `address`, `gst_number`) VALUES
(1, 'Shree Krishna Jewellers', 'logo.png', 'info@shreekrishnajewellers.com', '+91-9876543210', '+91-9876543210', 'Shop No. 45, Zaveri Bazaar, Mumbai, Maharashtra - 400002', '27AABCS1234F1Z5');

-- Insert Categories
INSERT INTO `categories` (`category_id`, `category_name`, `status`) VALUES
(1, 'Gold Necklaces', 1),
(2, 'Diamond Earrings', 1),
(3, 'Silver Anklets', 1),
(4, 'Gold Bangles', 1),
(5, 'Mangalsutra', 1),
(6, 'Nose Pins', 1),
(7, 'Bridal Sets', 1),
(8, 'Rings', 1),
(9, 'Temple Jewelry', 1),
(10, 'Kundan Jewelry', 1);

-- Insert State to Zone Mapping (Indian States)
INSERT INTO `state_zone` (`state_name`, `zone_id`) VALUES
('Maharashtra', 1),
('Gujarat', 1),
('Delhi', 1),
('Karnataka', 2),
('Tamil Nadu', 2),
('Telangana', 2),
('Uttar Pradesh', 2),
('West Bengal', 3),
('Rajasthan', 2),
('Punjab', 2),
('Haryana', 1),
('Madhya Pradesh', 3),
('Bihar', 3),
('Odisha', 3),
('Kerala', 3),
('Assam', 4),
('Jharkhand', 3),
('Uttarakhand', 3),
('Himachal Pradesh', 4),
('Chhattisgarh', 3),
('Goa', 2),
('Andhra Pradesh', 2),
('Jammu and Kashmir', 4),
('Manipur', 4),
('Meghalaya', 4),
('Tripura', 4),
('Mizoram', 4),
('Nagaland', 4),
('Sikkim', 4),
('Arunachal Pradesh', 4);

-- Insert Users (Mix of customers, admin, and influencers)
INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `password`, `role`, `status`) VALUES
(2, 'Priya Patel', 'priya.patel@gmail.com', '9845632178', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(3, 'Rahul Verma', 'rahul.verma@yahoo.com', '9123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(4, 'Sneha Reddy', 'sneha.reddy@gmail.com', '9988776655', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(5, 'Vikram Singh', 'vikram.singh@gmail.com', '9876512345', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'influencer', 'active'),
(6, 'Ananya Iyer', 'ananya.iyer@gmail.com', '9845123456', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(7, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '9765432198', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(8, 'Divya Nair', 'divya.nair@gmail.com', '9654321876', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(9, 'Karthik Menon', 'karthik.menon@gmail.com', '9543218765', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(10, 'Pooja Desai', 'pooja.desai@gmail.com', '9432187654', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'influencer', 'active'),
(11, 'Arjun Kapoor', 'arjun.kapoor@gmail.com', '9321876543', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(12, 'Neha Gupta', 'neha.gupta@gmail.com', '9218765432', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(13, 'Sanjay Joshi', 'sanjay.joshi@gmail.com', '9187654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(14, 'Kavya Krishnan', 'kavya.krishnan@gmail.com', '9876501234', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
(15, 'Manish Agarwal', 'manish.agarwal@gmail.com', '9765401234', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active');

-- Insert User Addresses
INSERT INTO `user_addresses` (`address_id`, `user_id`, `name`, `phone`, `address_line`, `city`, `state`, `pincode`, `is_default`) VALUES
(1, 2, 'Priya Patel', '9845632178', 'A-204, Safal Residency, Near City Mall, Satellite Road', 'Ahmedabad', 'Gujarat', '380015', 1),
(2, 3, 'Rahul Verma', '9123456789', 'B-56, Green Park Extension, Near Metro Station', 'New Delhi', 'Delhi', '110016', 1),
(3, 4, 'Sneha Reddy', '9988776655', 'Plot No. 123, Jubilee Hills, Road No. 45', 'Hyderabad', 'Telangana', '500033', 1),
(4, 6, 'Ananya Iyer', '9845123456', '12/A, TTK Road, Alwarpet, Near Music Academy', 'Chennai', 'Tamil Nadu', '600018', 1),
(5, 7, 'Rajesh Kumar', '9765432198', 'Flat 301, Tower B, Prestige Apartments, Whitefield', 'Bangalore', 'Karnataka', '560066', 1),
(6, 8, 'Divya Nair', '9654321876', 'TC 45/2341, Kowdiar, Near Medical College', 'Thiruvananthapuram', 'Kerala', '695003', 1),
(7, 9, 'Karthik Menon', '9543218765', '567, MG Road, Fort Kochi', 'Kochi', 'Kerala', '682001', 1),
(8, 11, 'Arjun Kapoor', '9321876543', 'D-89, Bandra West, Hill Road, Near Linking Road', 'Mumbai', 'Maharashtra', '400050', 1),
(9, 12, 'Neha Gupta', '9218765432', 'C-12/45, Sector 62, Near Golf Course', 'Noida', 'Uttar Pradesh', '201301', 1),
(10, 13, 'Sanjay Joshi', '9187654321', 'House No. 234, Civil Lines, Near Railway Station', 'Jaipur', 'Rajasthan', '302006', 1),
(11, 14, 'Kavya Krishnan', '9876501234', 'Villa 45, ECR Road, Neelankarai', 'Chennai', 'Tamil Nadu', '600041', 1),
(12, 15, 'Manish Agarwal', '9765401234', 'Shop No. 12, Johari Bazaar, Old City', 'Jaipur', 'Rajasthan', '302003', 1),
(13, 2, 'Priya Patel', '9845632178', '456, CG Road, Navrangpura, Near Ganesh Temple', 'Ahmedabad', 'Gujarat', '380009', 0),
(14, 4, 'Sneha Reddy', '9988776655', 'Flat 204, Gachibowli, Cyber Towers Road', 'Hyderabad', 'Telangana', '500032', 0);

-- Insert Products (Jewelry Items)
INSERT INTO `products` (`product_id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `status`) VALUES
(1, 1, '22K Gold Temple Necklace', 'Traditional 22 karat gold temple design necklace with Lakshmi pendant. Weight: 35 grams', 185000.00, 5, 'gold_temple_necklace.jpg', 1),
(2, 1, 'Gold Layered Necklace Set', 'Elegant layered necklace with antique finish. Perfect for weddings. Weight: 28 grams', 148000.00, 8, 'layered_necklace.jpg', 1),
(3, 2, 'Diamond Solitaire Earrings', '18K white gold earrings with 0.5 carat diamond each. IGI certified', 125000.00, 12, 'diamond_solitaire.jpg', 1),
(4, 2, 'Diamond Jhumka Earrings', 'Traditional jhumka design with diamonds and ruby stones. 22K gold', 95000.00, 6, 'diamond_jhumka.jpg', 1),
(5, 3, 'Silver Payal (Anklets)', 'Pure 925 sterling silver anklets with ghungroo. Weight: 45 grams per piece', 3500.00, 25, 'silver_payal.jpg', 1),
(6, 3, 'Oxidized Silver Anklets', 'Bohemian style oxidized silver anklets with intricate patterns', 2800.00, 30, 'oxidized_anklets.jpg', 1),
(7, 4, 'Gold Bangles Set (6 pieces)', '22K gold plain bangles set. Weight: 50 grams total', 265000.00, 4, 'gold_bangles_set.jpg', 1),
(8, 4, 'Kada Style Gold Bangle', 'Designer kada bangle with engraved patterns. 22K gold, 25 grams', 132000.00, 7, 'kada_bangle.jpg', 1),
(9, 5, 'Traditional Black Beads Mangalsutra', '22K gold mangalsutra with black beads and diamond pendant. Weight: 18 grams', 95000.00, 10, 'mangalsutra_traditional.jpg', 1),
(10, 5, 'Contemporary Diamond Mangalsutra', 'Modern design mangalsutra with diamond pendant in 18K gold', 78000.00, 8, 'mangalsutra_modern.jpg', 1),
(11, 6, 'Gold Nose Pin with Diamond', 'Delicate nose pin in 18K gold with small diamond. L-shaped', 12500.00, 35, 'nose_pin_diamond.jpg', 1),
(12, 6, 'Gold Nath (Bridal Nose Ring)', 'Traditional bridal nath with pearls and rubies. 22K gold', 45000.00, 5, 'bridal_nath.jpg', 1),
(13, 7, 'Complete Bridal Jewelry Set', 'Full set including necklace, earrings, maang tikka, bangles. 22K gold with stones', 850000.00, 2, 'bridal_set_complete.jpg', 1),
(14, 8, 'Diamond Engagement Ring', 'Solitaire diamond ring in platinum. 1 carat diamond. GIA certified', 385000.00, 8, 'engagement_ring.jpg', 1),
(15, 8, 'Gold Ring with Ruby', '22K gold ring with natural ruby stone. Weight: 8 grams', 42000.00, 15, 'ruby_ring.jpg', 1),
(16, 9, 'Temple Jewelry Full Set', 'South Indian temple jewelry with kemp stones. Gold plated', 35000.00, 6, 'temple_jewelry_set.jpg', 1),
(17, 9, 'Lakshmi Haar Temple Necklace', 'Traditional Lakshmi coin necklace. 22K gold. Weight: 45 grams', 238000.00, 3, 'lakshmi_haar.jpg', 1),
(18, 10, 'Kundan Choker Necklace', 'Rajasthani kundan work choker with meenakari. 22K gold base', 165000.00, 5, 'kundan_choker.jpg', 1),
(19, 10, 'Kundan Jhumka Earrings', 'Kundan jhumka with pearls and colored stones', 28000.00, 12, 'kundan_jhumka.jpg', 1),
(20, 1, 'Gold Chain (20 inches)', 'Simple gold chain for daily wear. 22K gold, 15 grams', 79000.00, 20, 'gold_chain.jpg', 1),
(21, 4, 'Rose Gold Bracelet', 'Trendy rose gold bracelet with heart design. 18K gold', 55000.00, 10, 'rose_gold_bracelet.jpg', 1),
(22, 8, 'Couple Rings Set', 'Matching couple rings in 18K gold with engraving', 48000.00, 8, 'couple_rings.jpg', 1),
(23, 2, 'Pearl Drop Earrings', 'Gold earrings with pearl drops. 22K gold with original pearls', 32000.00, 18, 'pearl_earrings.jpg', 1),
(24, 3, 'Silver Toe Rings (Bichiya)', '925 sterling silver toe rings set of 4', 1200.00, 50, 'toe_rings.jpg', 1),
(25, 7, 'Dulhan Set (Bride Set)', 'Complete bridal set with necklace, earrings, tikka, haath phool, payal', 1250000.00, 1, 'dulhan_set.jpg', 1);

-- Insert Coupons
INSERT INTO `coupons` (`coupon_id`, `coupon_code`, `owner_type`, `owner_id`, `discount_type`, `discount_value`, `min_order_value`, `usage_limit`, `used_count`, `start_date`, `end_date`, `status`) VALUES
(1, 'WELCOME500', 'admin', 1, 'flat', 500.00, 5000.00, 100, 12, '2026-01-01', '2026-12-31', 1),
(2, 'GOLD10', 'admin', 1, 'percent', 10.00, 50000.00, 50, 5, '2026-01-01', '2026-06-30', 1),
(3, 'BRIDAL2026', 'admin', 1, 'flat', 10000.00, 200000.00, 30, 3, '2026-01-01', '2026-12-31', 1),
(4, 'VIKRAM5', 'influencer', 5, 'percent', 5.00, 10000.00, 200, 25, '2026-01-15', '2026-12-31', 1),
(5, 'POOJA500', 'influencer', 10, 'flat', 500.00, 15000.00, 150, 8, '2026-02-01', '2026-12-31', 1),
(6, 'FESTIVAL15', 'admin', 1, 'percent', 15.00, 75000.00, 100, 0, '2026-10-01', '2026-11-15', 1),
(7, 'NEWYEAR2026', 'admin', 1, 'flat', 2000.00, 25000.00, 500, 45, '2026-01-01', '2026-01-31', 1);

-- Insert Orders
INSERT INTO `orders` (`order_id`, `user_id`, `address_id`, `total_amount`, `delivery_charge`, `coupon_code`, `payment_mode`, `payment_status`, `order_status`, `tracking_id`, `created_at`) VALUES
(1, 2, 1, 185540.00, 40.00, 'WELCOME500', 'online', 'paid', 'delivered', 'DTDC1234567890', '2026-01-10 10:30:00'),
(2, 3, 2, 148040.00, 40.00, NULL, 'cod', 'pending', 'shipped', 'BLUEDART9876543210', '2026-01-12 14:20:00'),
(3, 4, 3, 220000.00, 80.00, 'GOLD10', 'online', 'paid', 'delivered', 'FEDEX1122334455', '2026-01-08 09:15:00'),
(4, 6, 4, 3560.00, 60.00, NULL, 'online', 'paid', 'delivered', 'DTDC5566778899', '2026-01-15 16:45:00'),
(5, 7, 5, 132060.00, 60.00, NULL, 'cod', 'pending', 'placed', NULL, '2026-02-12 11:30:00'),
(6, 8, 6, 95080.00, 80.00, NULL, 'online', 'paid', 'shipped', 'BLUEDART3344556677', '2026-02-10 13:20:00'),
(7, 11, 8, 265040.00, 40.00, NULL, 'online', 'paid', 'delivered', 'DTDC7788990011', '2026-01-20 10:00:00'),
(8, 12, 9, 57500.00, 60.00, 'WELCOME500', 'cod', 'pending', 'placed', NULL, '2026-02-13 09:30:00'),
(9, 4, 3, 850080.00, 80.00, 'BRIDAL2026', 'online', 'paid', 'shipped', 'FEDEX2233445566', '2026-02-05 15:45:00'),
(10, 14, 11, 32060.00, 60.00, NULL, 'online', 'paid', 'delivered', 'BLUEDART4455667788', '2026-01-25 12:10:00');

-- Insert Order Items
INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `quantity`, `price`, `gst_percent`, `gst_amount`) VALUES
(1, 1, 1, 1, 185000.00, 3.00, 5550.00),
(2, 2, 2, 1, 148000.00, 3.00, 4440.00),
(3, 3, 3, 1, 125000.00, 3.00, 3750.00),
(4, 3, 15, 2, 42000.00, 3.00, 2520.00),
(5, 4, 5, 1, 3500.00, 3.00, 105.00),
(6, 5, 8, 1, 132000.00, 3.00, 3960.00),
(7, 6, 9, 1, 95000.00, 3.00, 2850.00),
(8, 7, 7, 1, 265000.00, 3.00, 7950.00),
(9, 8, 12, 1, 45000.00, 3.00, 1350.00),
(10, 8, 11, 1, 12500.00, 3.00, 375.00),
(11, 9, 13, 1, 850000.00, 3.00, 25500.00),
(12, 10, 23, 1, 32000.00, 3.00, 960.00);

-- Insert Order Status Logs
INSERT INTO `order_status_logs` (`id`, `order_id`, `status`, `note`, `created_at`) VALUES
(1, 1, 'placed', 'Order placed successfully', '2026-01-10 10:30:00'),
(2, 1, 'shipped', 'Order shipped via DTDC', '2026-01-11 09:00:00'),
(3, 1, 'delivered', 'Order delivered successfully', '2026-01-14 15:30:00'),
(4, 2, 'placed', 'Order placed successfully', '2026-01-12 14:20:00'),
(5, 2, 'shipped', 'Order shipped via Blue Dart', '2026-01-13 10:00:00'),
(6, 3, 'placed', 'Order placed successfully', '2026-01-08 09:15:00'),
(7, 3, 'shipped', 'Order shipped via FedEx', '2026-01-09 11:00:00'),
(8, 3, 'delivered', 'Order delivered successfully', '2026-01-12 16:45:00'),
(9, 4, 'placed', 'Order placed successfully', '2026-01-15 16:45:00'),
(10, 4, 'shipped', 'Order shipped via DTDC', '2026-01-16 10:00:00'),
(11, 4, 'delivered', 'Order delivered successfully', '2026-01-18 14:20:00'),
(12, 5, 'placed', 'Order placed successfully', '2026-02-12 11:30:00'),
(13, 6, 'placed', 'Order placed successfully', '2026-02-10 13:20:00'),
(14, 6, 'shipped', 'Order shipped via Blue Dart', '2026-02-11 09:00:00'),
(15, 7, 'placed', 'Order placed successfully', '2026-01-20 10:00:00'),
(16, 7, 'shipped', 'Order shipped via DTDC', '2026-01-21 11:00:00'),
(17, 7, 'delivered', 'Order delivered successfully', '2026-01-24 16:00:00'),
(18, 8, 'placed', 'Order placed successfully', '2026-02-13 09:30:00'),
(19, 9, 'placed', 'Order placed successfully', '2026-02-05 15:45:00'),
(20, 9, 'shipped', 'Bridal set shipped with special packaging', '2026-02-06 10:00:00'),
(21, 10, 'placed', 'Order placed successfully', '2026-01-25 12:10:00'),
(22, 10, 'shipped', 'Order shipped via Blue Dart', '2026-01-26 09:00:00'),
(23, 10, 'delivered', 'Order delivered successfully', '2026-01-28 15:30:00');

-- Insert Payments
INSERT INTO `payments` (`payment_id`, `order_id`, `transaction_id`, `gateway`, `amount`, `status`, `response`, `created_at`) VALUES
(1, 1, 'RZRPY123456789', 'Razorpay', 185540.00, 'success', '{"payment_id":"pay_123456789","order_id":"order_987654321"}', '2026-01-10 10:30:15'),
(2, 3, 'RZRPY234567890', 'Razorpay', 220000.00, 'success', '{"payment_id":"pay_234567890","order_id":"order_876543210"}', '2026-01-08 09:15:20'),
(3, 4, 'PAYTM345678901', 'Paytm', 3560.00, 'success', '{"txnid":"TXN345678901","status":"TXN_SUCCESS"}', '2026-01-15 16:45:10'),
(4, 6, 'RZRPY456789012', 'Razorpay', 95080.00, 'success', '{"payment_id":"pay_456789012","order_id":"order_765432109"}', '2026-02-10 13:20:30'),
(5, 7, 'PHONEPE567890123', 'PhonePe', 265040.00, 'success', '{"transactionId":"T567890123","status":"SUCCESS"}', '2026-01-20 10:00:25'),
(6, 9, 'RZRPY678901234', 'Razorpay', 850080.00, 'success', '{"payment_id":"pay_678901234","order_id":"order_654321098"}', '2026-02-05 15:45:40'),
(7, 10, 'GPAY789012345', 'GooglePay', 32060.00, 'success', '{"txnId":"GPY789012345","status":"SUCCESS"}', '2026-01-25 12:10:18');

-- Insert Stock Logs
INSERT INTO `stock_logs` (`id`, `product_id`, `change_type`, `quantity`, `note`, `created_at`) VALUES
(1, 1, 'add', 10, 'Initial stock', '2026-01-01 10:00:00'),
(2, 1, 'order', 1, 'Order #1', '2026-01-10 10:30:00'),
(3, 2, 'add', 10, 'Initial stock', '2026-01-01 10:05:00'),
(4, 2, 'order', 1, 'Order #2', '2026-01-12 14:20:00'),
(5, 3, 'add', 15, 'Initial stock', '2026-01-01 10:10:00'),
(6, 3, 'order', 1, 'Order #3', '2026-01-08 09:15:00'),
(7, 5, 'add', 30, 'Initial stock', '2026-01-01 10:15:00'),
(8, 5, 'order', 1, 'Order #4', '2026-01-15 16:45:00'),
(9, 7, 'add', 5, 'New arrival', '2026-01-01 10:20:00'),
(10, 7, 'order', 1, 'Order #7', '2026-01-20 10:00:00');

-- Insert Influencer Sales
INSERT INTO `influencer_sales` (`id`, `influencer_id`, `order_id`, `coupon_code`, `commission`, `payment_status`, `created_at`) VALUES
(1, 5, 8, 'VIKRAM5', 2875.00, 'pending', '2026-02-13 09:30:00');

-- Insert Support Tickets
INSERT INTO `support_tickets` (`ticket_id`, `user_id`, `order_id`, `issue`, `status`, `created_at`) VALUES
(1, 2, 1, 'Need certificate for the gold necklace purchased', 'closed', '2026-01-16 10:30:00'),
(2, 12, 8, 'Want to know the expected delivery date', 'open', '2026-02-13 14:20:00'),
(3, 6, 4, 'Received product but polish seems dull', 'in_progress', '2026-01-20 09:15:00');

-- Insert Communication Logs
INSERT INTO `communication_logs` (`id`, `user_id`, `type`, `message`, `sent_at`) VALUES
(1, 2, 'email', 'Order confirmation for Order #1', '2026-01-10 10:30:30'),
(2, 2, 'whatsapp', 'Your order has been shipped. Track: DTDC1234567890', '2026-01-11 09:01:00'),
(3, 2, 'sms', 'Your order has been delivered successfully', '2026-01-14 15:31:00'),
(4, 3, 'email', 'Order confirmation for Order #2', '2026-01-12 14:20:30'),
(5, 4, 'email', 'Order confirmation for Order #3', '2026-01-08 09:15:30'),
(6, 11, 'whatsapp', 'Your gold bangles set has been delivered', '2026-01-24 16:01:00'),
(7, 12, 'email', 'Order confirmation for Order #8', '2026-02-13 09:30:30');

-- Insert Returns
INSERT INTO `returns` (`return_id`, `order_id`, `reason`, `status`, `created_at`) VALUES
(1, 4, 'Size too big, need smaller size', 'completed', '2026-01-19 10:00:00');