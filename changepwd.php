<?php
session_start();
// Ensure user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location:index.php");
    exit();
}

// Database connection it will hold connection credentials
$host = 'localhost';
$dbname = 'registration';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $userId = trim($_POST['user_id']); //retrive it by name
       
      
        if($userId){            
            echo "<p style='color:red;'> $userId.</p>";
                     // if user id value set it will execute  
        }else{
            $userId = $_SESSION['userId'];
//if user id not set it will change password in logged in user
        }
        $oldpassword = trim($_POST['oldpassword']);
        $newpassword = trim($_POST['newpassword']);
        $cpassword = trim($_POST['cpassword']);

        if (empty($oldpassword) || empty($newpassword) || empty($cpassword)) {
            echo "<p style='color:red;'>All fields are required.</p>";
            exit();
        }

        if (strlen($newpassword) < 6) {
            echo "<p style='color:red;'>New password must be at least 6 characters long.</p>";
            exit();
        }

        if ($newpassword !== $cpassword) {
            echo "<p style='color:red;'>New passwords do not match.</p>";
            exit();
        }

        // Fetch current password from database

        $stmt = $conn->prepare("SELECT password FROM users WHERE userId = :userId ");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $sak =$user['password'];

        if ($oldpassword == $user['password']) {
            echo "<p style='color:green;'>new password and old password are same!</p>";
        }else{
            echo "<p style='color:red;'> $userId and $sak new password and old password must be same!</p>";
            exit();
        }


        $stmt = $conn->prepare("UPDATE users SET password = :newpassword WHERE userId = :userId ");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Password updated successfully!</p>";
            // header('location:admindashboard.php');
        } else {
            echo "<p style='color:red;'>Failed to update password. Please try again.</p>";
            header('location:admindashboard.php');
        }
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
