
<?php
$host = "localhost";
$dbname = "registration";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fname = trim($_POST['fname']);
        $lname = trim($_POST['lname']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $gender = trim($_POST['gender']);
        $country = trim($_POST['country']);
        $dob = $_POST['dob'];
        $password = $_POST['password'];
        $address = $_POST['address'];

        $stmt = $conn->prepare("INSERT INTO users (fname,lname, email,phone,gender,country,dob, password, address)
                               VALUES (:fname,:lname,:email,:phone,:gender,:country,:dob, :password,:address)");
        $stmt->bindParam(":fname", $fname);
        $stmt->bindParam(":lname", $lname);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":gender", $gender);
        $stmt->bindParam(":country", $country);
        $stmt->bindParam(":dob", $dob);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":address", $address);
        $stmt->execute();

        // Redirect back to the dashboard after submission
        header("Location: admindashboard.php");
        exit();
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
