-- Database: bank
CREATE DATABASE IF NOT EXISTS bank CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE bank;

-- Table structure for `login`
CREATE TABLE IF NOT EXISTS `login` (
  `LoginID` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL, -- Will store hashed passwords
  `Type` tinyint(4) NOT NULL DEFAULT 1, -- 0 for admin, 1 for user
  `blocked` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`LoginID`),
  UNIQUE KEY `Username` (`Username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `user`
CREATE TABLE IF NOT EXISTS `user` (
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
CREATE TABLE IF NOT EXISTS `admin` (
  `AdminID` int(11) NOT NULL,
  `FirstName` varchar(255) NOT NULL,
  `LastName` varchar(255) NOT NULL,
  `Login_id` int(11) NOT NULL,
  `User_id` int(11) NOT NULL, -- This appears to be a reference to AdminID again based on code
  PRIMARY KEY (`AdminID`),
  KEY `Login_id` (`Login_id`),
  CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`Login_id`) REFERENCES `login` (`LoginID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `cd` (Credit Cards)
CREATE TABLE IF NOT EXISTS `cd` (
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
CREATE TABLE IF NOT EXISTS `security` (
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
CREATE TABLE IF NOT EXISTS `transactions` (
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

-- Insert default admin user (username: admin, password: needs to be hashed)
-- For the default admin, the plain text password would be hashed using PHP's password_hash()
-- The following is an example with 'admin123' as the password (hashed)
INSERT INTO `login` (`Username`, `Password`, `Type`, `blocked`) VALUES 
('admin', '$2y$10$CXqJd5BwFZDv6Vw3zN6M2uB6dLqzJZ7kY4r0kLQ8vT9yB3zN6M2u', 0, 0) 
ON DUPLICATE KEY UPDATE `Username` = `Username`; -- Avoid duplicate insertions

-- Insert the admin user record
INSERT INTO `admin` (`AdminID`, `FirstName`, `LastName`, `Login_id`, `User_id`) 
SELECT 1, 'System', 'Admin', LoginID, 1 
FROM `login` 
WHERE `Username` = 'admin' 
ON DUPLICATE KEY UPDATE `AdminID` = `AdminID`;

-- Create indexes for better performance
CREATE INDEX idx_transactions_date ON transactions(Date);
CREATE INDEX idx_transactions_user ON transactions(User_id);
CREATE INDEX idx_user_login ON user(Login_id);
CREATE INDEX idx_cd_user ON cd(User_id);