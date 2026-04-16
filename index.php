<?php
session_start();

// Database connection it will hold connection credentials
$host = 'localhost';
$dbname = 'registration';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        //($_SERVER['REQUEST_METHOD'] === 'POST') it will check weather form is submited using post method
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        // Basic Validation
        if (empty($email) || empty($password)) {
            echo "<script>alert('Email and password are required');</script>";
        } else {
            // Check if email exists
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            // Fetch the result
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $row = $stmt->fetch();

            //    password verify 
            if ($row) {
                $stored_password = $row['password'];
                $stored_role = $row['role'];

                $_SESSION['userId'] = $row['userId'];
            } else {
                echo ("incorrect password or user not found");
            }

            // Close the statement
            $stmt->closeCursor();

            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                // Verify password of the user in the database and password entered by the user
                if ($stored_password && $password === $stored_password) { 
                    
                    session_regenerate_id(true);


                    // Set session variable for logged-in user
                    $_SESSION['loggedin'] = true;

                    // Redirect to dashboard
                    if ($stored_role == 'admin') {

                        header("Location: admindashboard.php");
                    } elseif ($stored_role == 'user') {

                        header("Location: userdashboard.php");
                    }
                    exit();
                } else {
                    echo "<script>alert('Invalid password');</script>";
                }
            } else {
                echo "<script>alert('Email not registered');</script>";
            }
        }
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIS</title>
    <link rel="icon" href="logo.jpeg">
</head>
<style>
    body {
        background: linear-gradient(#42D89F, #50c5cc);
        font-family: 'Poppins', sans-serif;
    }


    .form {
        width: 20%;
        margin: 20vh auto 0 auto;
        padding: 20px;
        background-color: whitesmoke;
        border-radius: 2px;
        font-size: 12px;
        animation: bounceIn 1s ease-out, float 3s infinite ease-in-out;
        /* Bounce and float animation */
        border-radius: 5px;
        cursor: pointer;


    }

    /* Bounce-in effect */
    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: translateY(-100px) scale(0.8) rotate(-5deg);
        }

        50% {
            opacity: 0.7;
            transform: translateY(10px) scale(1.05) rotate(2deg);
        }

        100% {
            opacity: 1;
            transform: translateY(0) scale(1) rotate(0);
        }
    }

    /* Floating effect */
    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }



    .form h1 {
        color: #0f2027;
        text-align: center;
    }

    .button {
        padding: 10px;
        padding-right: 20px;
        padding-left: 20px;
        margin-top: 10px;
        width: 100%;
        border-radius: 50px;
        cursor: pointer;
        align-items: center;
        background: linear-gradient(#42D89F, #50c5cc);
        font-size: 16px;
        border: none;
        font-size: 18px;
        color: white;

    }


    .btn {
        padding-right: 20px;
        padding-left: 20px;
        font-size: 18px;

    }

    input {
        height: 40px;
        padding: 20px;
        width: 100%;
        border: none;
        padding-left: 15px;
        border-radius: 5px;
        border-bottom-width: 3px;
        /* transition: all 0.3s ease; */
        font-size: 15px;
        background: #F5FDFB;

    }

    .input-control input:focus {
        outline: 0;
    }

    .input-control.success input {
        border-color: #09c372;
    }

    .input-control.error input {
        border-color: #ff3860;
    }

    .input-control .error {
        color: #ff3860;
        font-size: 9px;
        height: 13px;
    }

    .company-logo {

        width: 150px;
        height: 70px;



    }

    .not-registered {
        font-size: 14px;

    }

    @media (max-width:800px) {
        .form {
            width: 60%;
            height: auto;
        }

    }

    .showpassword {
        margin-top: 10px;
        width: 40%;
        font-size: small;
    }

    .email {
        margin-top: 8px;
    }

    .pwd {
        margin-top: 8px;
    }
</style>

<body>

    <div class="container">

        <form action="#" class="form" method="POST">
            <h1>LOGIN</h1>
            <div class="input-control">
                <label for="email">Email:</label>
                <input id="email" class="email" name="email" type="text">
                <div class="error"></div>
            </div>

            <div class="input-control">
                <label for="password">Password:</label>
                <input id="password" class="pwd" name="password" type="password">
                <div class="error"></div>
            </div>

            <div class="btn">
                <!-- <button type="submit">Submit</button> -->
                <input type="Submit" class="button" onclick="showPopup(event)">
                          
            </div>
            <div>
                <p class="not-registered">Not registered? <a href="register.php">Register</a></p>
            </div>
            <img src="perennial logo1.png" class=company-logo>

        </form>

    </div>

    <script src="script.js"></script>
</body>

</html>