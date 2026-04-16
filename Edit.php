<?php
session_start();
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

    /*Get the userId from URL(it will set into login page 
                              elseif($stored_role == 'user') {
                              $_SESSION['userId'] = $stored_userId;
                        )*/

     //get user from database                   
    if (isset($_GET['userId'])) {
        $userId = ($_GET['userId']);
        
        // Fetch user details
        $stmt = $conn->prepare("SELECT * FROM users WHERE userId = :userId");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

       

        if (!$user) {
            die("User not found.");
        } 
    }

        //If form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $userId = ($_POST['userId']);
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $dob = $_POST['dob'];


            // Check if the email already exists 
            $stmt = $conn->prepare("SELECT userId FROM users WHERE email = :email AND userId != :userId");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowcount() > 0) {
                die("Error: Email already exists.");
            }

            // Update user data
            $stmt = $conn->prepare("UPDATE users SET email = :email, phone = :phone, dob = :dob WHERE userId = :userId");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':dob', $dob, PDO::PARAM_STR);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();

            echo "<script>alert('Email already registered. Please use a different email.');</script>";

            header("Location: admindashboard.php");
            exit();
        }
    
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
