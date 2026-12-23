-- ============================================================
-- Table: applications
-- Database: webs_db
-- ============================================================

CREATE TABLE IF NOT EXISTS `applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `father_name` VARCHAR(150) NOT NULL,
    `mother_name` VARCHAR(150) NOT NULL,
    `dob` DATE NOT NULL,
    `mobile` VARCHAR(20) NOT NULL,
    `ref_mobile_1` VARCHAR(150) NULL,
    `ref_mobile_2` VARCHAR(150) NULL,
    `email` VARCHAR(150) NOT NULL,
    `address` TEXT NOT NULL,

    -- Educational Qualification
    `edu_10_board` VARCHAR(150) NULL,
    `edu_10_year` VARCHAR(10) NULL,
    `edu_12_board` VARCHAR(150) NULL,
    `edu_12_year` VARCHAR(10) NULL,
    `edu_grad_degree` VARCHAR(100) NULL,
    `edu_grad_college` VARCHAR(180) NULL,
    `edu_grad_year` VARCHAR(10) NULL,
    `edu_pg_degree` VARCHAR(100) NULL,
    `edu_pg_college` VARCHAR(180) NULL,
    `edu_pg_year` VARCHAR(10) NULL,
    `other_certifications` TEXT NULL,

    -- Professional Qualification
    `professional_qualification` TEXT NULL,

    -- Identity / KYC Documents
    `aadhar_no` VARCHAR(12) NOT NULL,
    `pan_no` VARCHAR(10) NOT NULL,
    `voter_id` VARCHAR(30) NULL,
    `passport_no` VARCHAR(30) NULL,

    -- Account Details
    `account_no` VARCHAR(40) NULL,
    `account_name` VARCHAR(150) NULL,
    `account_type` ENUM('Saving', 'Current', 'Salary') DEFAULT 'Saving',
    `bank_name` VARCHAR(150) NULL,
    `bank_branch` VARCHAR(150) NULL,
    `ifsc_code` VARCHAR(20) NULL,

    -- Attachments & Location
    `qr_code_path` VARCHAR(255) NULL,
    `location_map` TEXT NULL,
    `passport_photo_path` VARCHAR(255) NULL,
    `full_size_photo_path` VARCHAR(255) NULL,

    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY `uniq_mobile` (`mobile`),
    UNIQUE KEY `uniq_email` (`email`),
    UNIQUE KEY `uniq_aadhar` (`aadhar_no`),
    UNIQUE KEY `uniq_pan` (`pan_no`),
    UNIQUE KEY `uniq_passport` (`passport_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
