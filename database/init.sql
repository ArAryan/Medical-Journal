-- MEDICAL JOURNAL: CORE DATABASE INITIALIZATION
-- Engine: InnoDB | Character Set: utf8mb4 | "Cureus-Grade" Relational Spine

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- 1. UTILITIES & ROLES
CREATE TABLE `roles` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`role_name`) VALUES ('Author'), ('Reviewer'), ('Editor'), ('Admin');

-- 2. USERS & SPECIALTIES
CREATE TABLE `specialties` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `specialty_name` varchar(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `specialties` (`specialty_name`) VALUES 
('Cardiology'), ('Oncology'), ('Neurology'), ('Pediatrics'), 
('Public Health'), ('Surgery'), ('Infectious Diseases'), ('Emergency Medicine');

CREATE TABLE `users` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) DEFAULT 1,
  `specialty_id` int(11) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`),
  FOREIGN KEY (`specialty_id`) REFERENCES `specialties`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. MANUSCRIPTS & STATE MACHINE
CREATE TABLE `manuscripts` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `author_id` int(11) NOT NULL,
  `editor_id` int(11) DEFAULT NULL,
  `title` varchar(500) NOT NULL,
  `abstract` text NOT NULL,
  `content` longtext DEFAULT NULL,
  `current_status` enum('Draft','Submitted','Technical_Check','Under_Review','Decision_Pending','Accepted','Rejected','Published') DEFAULT 'Draft',
  `doi` varchar(100) DEFAULT NULL UNIQUE,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`editor_id`) REFERENCES `users`(`id`),
  FULLTEXT KEY `fts_manuscript` (`title`,`abstract`,`content`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. MANUSCRIPT VERSIONS & FILES
CREATE TABLE `manuscript_versions` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `manuscript_id` int(11) NOT NULL,
  `version_number` int(11) NOT NULL DEFAULT 1,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(100) NOT NULL, -- 'Manuscript', 'Figure', 'Table'
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`manuscript_id`) REFERENCES `manuscripts`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. PEER REVIEW ENGINE
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `manuscript_id` int(11) NOT NULL,
  `reviewer_id` int(11) NOT NULL,
  `score_originality` int(1) DEFAULT NULL,
  `score_methodology` int(1) DEFAULT NULL,
  `score_clarity` int(1) DEFAULT NULL,
  `comments_to_author` text DEFAULT NULL,
  `comments_to_editor` text DEFAULT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`manuscript_id`) REFERENCES `manuscripts`(`id`),
  FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. SIQ (SCHOLARLY IMPACT QUOTIENT)
CREATE TABLE `siq_votes` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `manuscript_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `score` decimal(3,2) NOT NULL,
  `weight` decimal(3,2) NOT NULL DEFAULT 1.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`manuscript_id`) REFERENCES `manuscripts`(`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. AUDIT TRAIL (CLINICAL INTEGRITY)
CREATE TABLE `audit_trail` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `manuscript_id` int(11) DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`manuscript_id`) REFERENCES `manuscripts`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
