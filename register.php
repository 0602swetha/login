<?php
session_start();

$host = 'localhost';
$dbname = 'registration';
$username = 'root';
$password = '';


try {
  $conn = new PDO("mysql:host=localhost;dbname=registration", "root", "");
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = trim($_POST['gender']);
    $country = trim($_POST['country']);
    $dob = $_POST['dob'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $address = $_POST['address'];

    // Basic Validation
    $errors = [];
    if (empty($fname) || empty($lname)) {
      $errors[] = "Name fields cannot be empty.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = "Invalid email format.";
    }
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
      $errors[] = "Phone number must be 10 digits.";
    }

    if (strlen($password) < 6) {
      $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $cpassword) {
      $errors[] = "Passwords do not match.";
      //  to Password confirmation check
    }
    // Stop execution if there are errors
    if (!empty($errors)) {

      // foreach is used to get information as one by one 
      foreach ($errors as $error) {
        echo "<script>alert('$error');</script>";
      }
    } else {
      // Hash password if we use hashed password it will encrypt the password and send it to database
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);


      // Check for duplicate email
      $stmt = $conn->prepare("SELECT email FROM users WHERE email = :email");
      $stmt->bindParam(':email', $email);
      $stmt->execute();

      if ($stmt->rowCount() > 0) {
        echo "<script>alert('Email already registered. Please use a different email.');</script>";
      } else {
        // Insert data into the database
        $stmt = $conn->prepare("INSERT INTO users (fname, lname, email, phone, gender, country, dob, password,address) 
                                VALUES (:fname, :lname, :email, :phone, :gender, :country, :dob, :password, :address)");
        $stmt->bindParam(':fname', $fname);
        $stmt->bindParam(':lname', $lname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':country', $country);
        $stmt->bindParam(':dob', $dob);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':address', $address);


        if ($stmt->execute()) {
          echo header('location:index.php');
        }
      }
    }
  }
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>registration form</title>
  <link rel="icon" href="logo.jpeg">
</head>

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
  }

  body {

    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px;
    background: linear-gradient(#42D89F, #50c5cc);
    position: relative;
  }


  .container {
    max-width: 700px;
    width: 100%;
    background-color: #fff;
    padding: 25px 30px;
    border-radius: 5px;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
    margin-top: 20px;

  }


  .container .title {
    font-size: 25px;
    font-weight: 500;
    position: relative;
  }

  .container .title::before {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    height: 4px;
    width: 30px;
    border-radius: 5px;
    background: linear-gradient(#42D89F, #50c5cc);
  }

  .content form .user-details {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin: 20px 0 12px 0;
  }

  .input-box {
    margin-bottom: 15px;
    width: calc(100% / 2 - 20px);
  }


  .details {
    display: contents;
    font-weight: 500;
    margin-bottom: 5px;
  }

  input {
    height: 40px;
    width: 100%;
    outline: none;
    font-size: 16px;
    border-radius: 5px;
    padding-left: 15px;
    /* border: 1px solid #ccc;
    border-bottom-width: 3px; */
    transition: all 0.3s ease;
    background: #F5FDFB;
    border: none;
  }

  .select {
    height: 40px;
    width: 100%;
    outline: none;
    font-size: 16px;
    border-radius: 5px;
    padding-left: 15px;
    border: 1px solid #ccc;
    border-bottom-width: 3px;
    transition: all 0.3s ease;
    background: #F5FDFB;
    border: none;
  }

  .button {
    height: 45px;
    margin: 30px 0
  }

  .button input {
    margin-left: 25%;
    height: 100%;
    width: 50%;
    border-radius: 50px;
    align-content: center;
    border: none;
    color: #fff;
    font-size: 18px;
    font-weight: 500;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: linear-gradient(#42D89F, #50c5cc);

  }

  form .button input:hover {
    background: linear-gradient(#50c5cc, #42D89F);
  }

  .company-logo {
    /* top: 80%;
    left: 55%; */
    width: 250px;
    height: 80px;
    /* position: absolute; */
    z-index: 1000;

  }

  .password-container {
    position: relative;
    display: flex;
    align-items: center;
  }

  .password-container input {
    padding-right: 30px;
    /* Space for icon */
  }

  .password-container ion-icon {
    position: absolute;
    right: 10px;
    cursor: pointer;
    font-size: 20px;
  }


  @media (max-width:700px) {
    body {
      padding: 20px;
      position: relative;
    }

    .content form .user-details {
      display: flex;
      flex-direction: column;
      align-items: center;

    }

    .details {
      display: contents;
      font-weight: 100;
      margin-bottom: 3px;

    }


    .company-logo {
      top: 90%;
      left: 55%;
      width: 250px;
      height: 80px;
      position: absolute;


    }

    @media (max-width:600px) {
      .company-logo {
        position: static;
      }

      .input-box {
        justify-items: center;
        width: 80%;

      }
    }

  }
</style>

<body>

  <div class="container">
    <img src="perennial logo1.png" class=company-logo>
    <div class="title">Registration Form</div>
    <div class="content">
      <form action="#" class="form" method="POST">
        <div class="user-details">
          <div class="input-box">
            <span class="details">First Name:</span>
            <input type="text" id="fname" name="fname">
          </div>

          <div class="input-box">
            <span class="details">Last Name:</span>
            <input type="text" id="lname" name="lname">
          </div>
          <div class="input-box">
            <span class="details">Email:</span>
            <input type="text" id="email" name="email" required="">
          </div>
          <div class="input-box">
            <span class="details">Phone:</span>
            <input type="tel" id="phone" name="phone" required="">
          </div>

          <div class="input-box">
            <span class="gender">Gender:</span>
            <select class="select" id="gender" name="gender" required>
              <option value="select">Select</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="input-box">
            <span class="details">Country:</span>
            <select class="select" id="country" name="country" required>
              <option value="select">Select</option>
              <option value="India">India</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="input-box">
            <span class="details">Date-Of-Birth:</span>
            <input type="date" id="dob" name="dob">
          </div>

          <div class="input-box">
            <span class="details">Password:</span>
            <div class="password-container">
              <input type="password" id="password" name="password" required>
              <ion-icon name="eye-outline" id="toggleIcon" onclick="togglePassword()"></ion-icon>
            </div>
          </div>

          <div class="input-box">
            <span class="details">Address:</span>
            <input type="address" id="address" name="address" required="">
          </div>


          <div class="input-box">
            <span class="details"> Confirm Password:</span>
            <div class="password-container">

              <input type="text" id="cpassword" name="cpassword" required="">
              <ion-icon name="eye-outline" id="toggleIcon1" onclick="togglePassword1()"></ion-icon>

            </div>


          </div>

        </div>
        <div class="button">
          <input type="submit" value="Register">

        </div>
        <p>Already have an account? <a href="index.php">login</a></p>
    </div>
  </div>
  <script>
    function togglePassword() {
      var passwordInput = document.getElementById("password");
      var icon = document.getElementById("toggleIcon");

      if (passwordInput.type === "password") {
        passwordInput.type = "text"; // Show password
        icon.setAttribute("name", "eye-off-outline"); // Change icon to hide
      } else {
        passwordInput.type = "password"; // Hide password
        icon.setAttribute("name", "eye-outline"); // Change icon to show
      }
    }
  </script>

  <!-- ionicons -->
  <!-- cdn link -->
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>