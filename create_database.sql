-- Database Setup Script for Credit Card Fraud Detection System
-- This script creates the required database and tables

-- Create the database
CREATE DATABASE IF NOT EXISTS bank CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE bank;

-- Drop existing tables if they exist (for clean install)
DROP TABLE IF EXISTS `transactions`, `security`, `cd`, `user`, `admin`, `login`;

-- Table structure for `login`
CREATE TABLE `login` (
  `LoginID` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL, -- Will store hashed passwords
  `Type` tinyint(4) NOT NULL DEFAULT 1, -- 0 for admin, 1 for user
  `blocked` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`LoginID`),
  UNIQUE KEY `Username` (`Username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `user`
CREATE TABLE `user` (
  `UserID` int(11) NOT NULL AUTO_INCREMENT,
  `Firstname` varchar(255) NOT NULL,
  `Lastname` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `AverageWithdraw` decimal(10,2) NOT NULL,
  `Location` varchar(255) NOT NULL,
  `Login_id` int(11) NOT NULL,
  PRIMARY KEY (`UserID`),
  KEY `Login_id` (`Login_id`),
  CONSTRAINT `user_ibfk_1` FOREIGN KEY (`Login_id`) REFERENCES `login` (`LoginID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `admin`
CREATE TABLE `admin` (
  `AdminID` int(11) NOT NULL,
  `FirstName` varchar(255) NOT NULL,
  `LastName` varchar(255) NOT NULL,
  `Login_id` int(11) NOT NULL,
  `User_id` int(11) NOT NULL,
  PRIMARY KEY (`AdminID`),
  KEY `Login_id` (`Login_id`),
  CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`Login_id`) REFERENCES `login` (`LoginID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `cd` (Credit Cards)
CREATE TABLE `cd` (
  `CDnumber` varchar(16) NOT NULL,
  `CDpassword` varchar(255) NOT NULL, -- Will store hashed passwords
  `cvvNumber` varchar(3) NOT NULL,
  `expiryDate` varchar(4) NOT NULL, -- Format: YYYY
  `Balance` decimal(10,2) NOT NULL,
  `User_id` int(11) NOT NULL,
  PRIMARY KEY (`CDnumber`),
  KEY `User_id` (`User_id`),
  CONSTRAINT `cd_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `user` (`UserID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `security` (Security questions)
CREATE TABLE `security` (
  `Q1` varchar(255) NOT NULL,
  `Ans1` varchar(255) NOT NULL,
  `Q2` varchar(255) NOT NULL,
  `Ans2` varchar(255) NOT NULL,
  `Q3` varchar(255) NOT NULL,
  `Ans3` varchar(255) NOT NULL,
  `User_id` int(11) NOT NULL,
  PRIMARY KEY (`User_id`),
  CONSTRAINT `security_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `user` (`UserID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `transactions`
CREATE TABLE `transactions` (
  `TransactionID` int(11) NOT NULL AUTO_INCREMENT,
  `Date` datetime NOT NULL,
  `Type` varchar(50) NOT NULL, -- 'Deposit', 'Withdraw', etc.
  `Amount` decimal(10,2) NOT NULL,
  `Location` varchar(255) NOT NULL,
  `User_id` int(11) NOT NULL,
  PRIMARY KEY (`TransactionID`),
  KEY `User_id` (`User_id`),
  CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `user` (`UserID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create indexes for better performance
CREATE INDEX idx_transactions_date ON transactions(Date);
CREATE INDEX idx_transactions_user ON transactions(User_id);
CREATE INDEX idx_user_login ON user(Login_id);
CREATE INDEX idx_cd_user ON cd(User_id);

-- Insert default admin user with username 'admin' and password 'admin123'
-- The password 'admin123' is hashed using password_hash() with PASSWORD_DEFAULT
INSERT INTO `login` (`Username`, `Password`, `Type`, `blocked`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 0);

-- Insert the corresponding admin record (assuming AdminID and User_id are both 1 for the main admin)
INSERT INTO `admin` (`AdminID`, `FirstName`, `LastName`, `Login_id`, `User_id`) 
VALUES (1, 'System', 'Administrator', LAST_INSERT_ID(), 1);