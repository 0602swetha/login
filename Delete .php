<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit();
}

// Database connection
$host = 'localhost';
$dbname = 'registration';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if 'email' is provided in URL
    if (!isset($_GET['email']) || empty($_GET['email'])) {
        die("Error: Email parameter is missing.");
    }

    // Sanitize email input
    $email = filter_var($_GET['email'], FILTER_SANITIZE_EMAIL);

    // Prepare and execute DELETE query securely
    $stmt = $conn->prepare("DELETE FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();


    /* 
    it will give continous userId it does not skip the userid after deleting record
    
            eg.delete record -> userIds - 12467 it will skip the number 
            by using this code it will give ordered userId like 123456

    */
        $conn->exec("SET @count = 0");  
    $conn->exec("UPDATE users SET userId = (@count := @count + 1) ORDER BY userId");  
    $conn->exec("ALTER TABLE users AUTO_INCREMENT = 1");

    echo "User deleted and IDs reordered successfully!";
    // Redirect back to admin dashboard
    header("Location: admindashboard.php");
    exit();

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

