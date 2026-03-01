-- Create database and tables for Cybotronix
CREATE DATABASE IF NOT EXISTS `cybotronix` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cybotronix`;

-- Users (admin)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Courses
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `duration` VARCHAR(100) DEFAULT '',
  `tools` TEXT,
  `outcomes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Internships
CREATE TABLE IF NOT EXISTS `internships` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `type` VARCHAR(100) DEFAULT '',
  `duration` VARCHAR(100) DEFAULT '',
  `eligibility` VARCHAR(200) DEFAULT '',
  `certification` VARCHAR(200) DEFAULT '',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Applications
CREATE TABLE IF NOT EXISTS `applications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(30) DEFAULT '',
  `program` VARCHAR(120) NOT NULL,
  `college` VARCHAR(200) DEFAULT '',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Gallery Images
CREATE TABLE IF NOT EXISTS `gallery_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `path` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) DEFAULT 'general',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Videos
CREATE TABLE IF NOT EXISTS `videos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `platform` VARCHAR(50) DEFAULT 'youtube',
  `url` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author` VARCHAR(120) NOT NULL,
  `role` VARCHAR(120) DEFAULT '',
  `content` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Contact Messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(30) DEFAULT '',
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Seed admin (email: admin@example.com, password: password)
INSERT INTO `users` (`name`,`email`,`password_hash`) VALUES
('Administrator','admin@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE email=email;

-- Sample courses
INSERT INTO `courses` (`title`,`description`,`duration`,`tools`,`outcomes`) VALUES
('Robotics Foundation','Kinematics, sensors, actuators, microcontrollers, basic control.','4 weeks','Arduino, Sensors','Robot assembly, motion control, sensor integration'),
('Embedded Systems','MCU programming, interfaces, real-time concepts.','6 weeks','STM32/AVR, C','Peripheral drivers, RT basics, PCB basics'),
('IoT Essentials','Connectivity, MQTT, cloud integration.','4 weeks','ESP32, MQTT','Device provisioning, cloud dashboards');

-- Sample internships
INSERT INTO `internships` (`title`,`type`,`duration`,`eligibility`,`certification`) VALUES
('Summer Internship - Robotics','Summer','6 weeks','UG/PG engineering','Completion certificate'),
('Winter Internship - IoT','Winter','4 weeks','UG/PG engineering','Completion certificate');

-- Sample testimonial
INSERT INTO `testimonials` (`author`,`role`,`content`) VALUES
('A. Kumar','Student','The hands-on sessions strengthened my fundamentals and confidence.');

-- Sample video
INSERT INTO `videos` (`title`,`platform`,`url`) VALUES
('Workshop Highlights','youtube','https://www.youtube.com/embed/dQw4w9WgXcQ');

-- Sample gallery image placeholder
INSERT INTO `gallery_images` (`path`,`category`) VALUES
('assets/images/banner.svg','workshops');
