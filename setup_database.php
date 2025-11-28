<?php
// Database setup script for Credit Card Fraud Detection System
// This script creates the database and sets up the initial admin account

// Database connection parameters
$host = "localhost";
$username = "root";
$password = "root"; // Default empty password for XAMPP/WAMP
$dbname = "bank";

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create the database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    
    echo "Database '$dbname' created successfully or already exists.\n";
    
    // Select the database
    $pdo->exec("USE `$dbname`");
    
    // SQL to create tables
    $sqlTables = "
    -- Drop existing tables if they exist (for clean install)
    DROP TABLE IF EXISTS `transactions`, `security`, `cd`, `user`, `admin`, `login`;

    -- Table structure for `login`
    CREATE TABLE `login` (
      `LoginID` int(11) NOT NULL AUTO_INCREMENT,
      `Username` varchar(255) NOT NULL,
      `Password` varchar(255) NOT NULL,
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
      `CDpassword` varchar(255) NOT NULL,
      `cvvNumber` varchar(3) NOT NULL,
      `expiryDate` varchar(4) NOT NULL,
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
      `Type` varchar(50) NOT NULL,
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
    ";
    
    // Execute the table creation
    $pdo->exec($sqlTables);
    echo "Tables created successfully.\n";
    
    // Hash the default admin password
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Insert the default admin user
    $sqlAdmin = "INSERT INTO `login` (`Username`, `Password`, `Type`, `blocked`) VALUES (?, ?, 0, 0)";
    $stmt = $pdo->prepare($sqlAdmin);
    $stmt->execute(['admin', $adminPassword]);
    
    // Get the login ID of the newly inserted admin
    $loginId = $pdo->lastInsertId();
    
    // Insert the admin record
    $sqlAdminRecord = "INSERT INTO `admin` (`AdminID`, `FirstName`, `LastName`, `Login_id`, `User_id`) VALUES (1, 'System', 'Administrator', ?, 1)";
    $stmt = $pdo->prepare($sqlAdminRecord);
    $stmt->execute([$loginId]);
    
    echo "Default admin user created successfully (username: admin, password: admin123).\n";
    echo "Database setup completed successfully!\n";
    
} catch(PDOException $e) {
    die("Error creating database: " . $e->getMessage());
}
?>