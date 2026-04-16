<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location:index.php");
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

    $userId = $_SESSION['userId'];
    // userid stored in session after user login ,create variable $userId store userId in created variable



    // Fetch user details
    $stmt = $conn->prepare("SELECT * FROM users WHERE userId = :userId and role='user'");
    $stmt->execute([':userId' => $userId]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection or query failed: " . $e->getMessage());
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIS</title>
    <link rel="icon" href="logo.jpeg">
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'poppins', sans-serif;

    }

    body {
        height: 100vh;
        overflow-x: hidden;



    }

    .side-bar {
        position: relative;
        width: 100%;

    }

    img {

        width: 300px;
        margin-bottom: 40px;
    }

    .navigation {
        position: fixed;
        width: 300px;
        height: 100%;
        border-left: 5px solid lightgray;
        background: linear-gradient(#50c5cc, #42D89F);
        transition: 0.9s ease-out;
        transition: 0.1s ease-out;

    }



    .navigation ul {
        position: absolute;
        width: 100%;
    }

    .navigation ul li {
        position: relative;
        width: 100%;
        /* list style it will remove the dot */
        list-style: none;
        border-top-left-radius: 40px;
        border-bottom-left-radius: 40px;
    }

    .navigation ul li:hover,
    .navigation ul li.hoverd {
        background-color: white;
    }

    .navigation ul li a {
        position: relative;
        display: block;
        width: 100%;
        display: flex;
        text-decoration: none;
        color: black;
    }

    .navigation ul li:hover a,
    .navigation ul li:hover a {
        color: blue;
    }

    .icon {
        position: relative;
        display: block;
        min-width: 50px;
        height: 50px;
        line-height: 60px;
        text-align: center;
        font-size: 30px;
    }

    .icon ion-icon {
        font: size 1.95rem;
    }

    .title {
        position: relative;
        display: block;
        padding: 0 10px 0 10px;
        height: 60px;
        line-height: 60px;
        text-align: start;
        white-space: nowrap;
    }

    /* main */
    .main {
        position: absolute;
        width: calc(100% - 300px);
        left: 300px;
        min-height: 100vh;
        background: var(--white);
        transition: 0.3s ease-in-out;
        ;
    }

    .main.expanded {
        width: 95%;
        left: 80px;

    }



    .topbar {
        width: 100%;
        height: 60px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 10px;
    }

    .toggle {
        position: relative;
        top: 12px;
        font-size: 2.5rem;
        cursor: pointer;
        display: block;
    }

    .search {
        position: relative;
        width: 400px;
        margin: 0 10px;
        top: 5px;
    }

    .search label {
        position: relative;
        width: 100%;

    }

    .search label input {
        width: 100%;
        height: 40px;
        border-radius: 40px;
        padding: 10px 20px;
        padding-left: 35px;
        font-size: 18px;

    }

    .search label ion-icon {
        position: absolute;
        top: 0;
        left: 10px;
    }

    .user {
        position: relative;
        width: 50px;
        height: 40px;
        border-radius: 60%;
        overflow: hidden;
        cursor: pointer;
        top: 5px;
    }

    .user img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }


    .container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        padding-bottom: 60px;
    }

    .container .content {
        text-align: center;
    }

    .container .content h3 {
        font-size: 30px;
        color: #333;
    }

    .container .content h3 span {
        background: linear-gradient(#42D89F, #50c5cc);
    }

    .container .content p {
        font-size: 25px;
        margin-bottom: 20px;
    }

    .container .content .btn {
        display: inline-block;
        padding: 10px 30px;
        font-size: 20px;
        background: #333;
        color: #fff;
        margin: 0 5px;
        text-transform: capitalize;
        text-decoration: none;

    }

    .container .content .btn:hover {
        background: linear-gradient(#42D89F, #50c5cc);
    }

    table {
        width: 60%;
        border-collapse: collapse;
        margin-left: 5%;

    }

    table,
    th,
    td {
        border: 1px solid black;
    }

    th,
    td {
        padding: 10px;
    }

    td {
        padding-left: 50px;
    }

    h3 {
        padding-bottom: 10px;
        margin-left: 13px;
    }

    h1 span {
        color: blue;
    }

    h1 {
        margin: 10px;
    }

    .user-container {
        position: relative;
        display: inline-block;
    }

    .dropdown-menu {
        position: absolute;
        right: 0;
        top: 50px;
        background: white;
        border: 1px solid #ccc;

        border-radius: 5px;
        width: 100px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        display: none;
        z-index: 1000;
    }

    .dropdown-menu a {
        display: block;
        padding: 8px;
        text-decoration: none;
        color: black;
        font-size: large;


    }

    .logout {
        margin-left: 10px;
    }


    #userDropdown1 {
        top: 50px;

    }

    #userDropdown2 {
        top: 90px;
    }

    .topbar {
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;

    }


    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: white;
        margin: 10% auto;
        padding: 20px;
        width: 350px;
        border-radius: 8px;
    }

    .close {
        position: absolute;
        font-size: 24px;
        right: 41%;
        cursor: pointer;
    }

    .close:hover {
        color: red;
    }

    h2 {
        padding-bottom: 10px;
        text-align: center;
    }

    input {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
        width: 90%;
        margin-bottom: 10px;

    }

    .close {
        position: absolute;
        font-size: 24px;
        right: 41%;
        cursor: pointer;
    }

    .btn {
        display: flex;
        justify-content: center;
        padding-top: 10px;
    }

    .btn button {
        padding: 10px 20px;
        border: none;
        background-color: #007BFF;
        color: white;
        font-size: 16px;
        cursor: pointer;
        border-radius: 5px;
        margin-right: 18px;
    }

    .password-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-container input {
        padding-right: 25px;
        width: 100%;
    }

    .password-container ion-icon {
        position: absolute;
        right: 10px;
        cursor: pointer;
        font-size: 20px;
        color: gray;
        margin-bottom: 10px;
    }

    @media(max-width:768px) {
        .navigation {
            width: 250px;

        }

        img {
            width: 250px;

        }

        .main {

            width: calc(100% - 250px);
            left: 250px;
        }

        .topbar {
            padding: 15px;
        }

        .search {
            position: relative;
            width: 170px;
            margin-left: 0;
        }

        h1 {
            font-size: 25px;
        }

        table {
            width: 95%;
            border-collapse: collapse;
            margin-left: 15px;
            height: 70vh;
        }

        h3 {
            margin-left: 15px;
        }


        .dropdown-menu {

            top: 53px;
            width: 80px;

        }

        .dropdown-menu a {

            font-size: 15px;
        }



        @media(max-width:600px) {

            .navigation {
                width: 250px;
                position: fixed;
                left: -250px;
                top: 0;
                height: 100%;
                background: linear-gradient(#42D89F, #50c5cc);
                transition: left 0.3s ease-in-out;
                z-index: 1;


            }

            .navigation.active {
                left: 0;
            }



            .main {
                width: 100%;
                left: 0;

            }

            .toggle {
                display: block;
                top: 5px;
                font-size: 30px;
                margin-left: 5px;

            }

        }

        .close {

            right: 20%;

        }


    }
</style>

<body>
    <div class="side-bar">
        <div class="navigation">
            <div class="logo">
                <img src="perennial logo1.png">
            </div>

            <ul>

                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="home-outline"></ion-icon>
                        </span>

                        <span class="title">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="time-outline"></ion-icon>
                        </span>

                        <span class="title">Attendance</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="layers-outline"></ion-icon>
                        </span>

                        <span class="title">Project</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="create-outline"></ion-icon>
                        </span>

                        <span class="title">Task</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="help-circle-outline"></ion-icon>
                        </span>

                        <span class="title">Helpdesk</span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="settings-outline"></ion-icon>
                        </span>

                        <span class="title">Settings</span>
                    </a>
                </li>


            </ul>
        </div>
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

                <div class="search">
                    <label>
                        <input type="text" placeholder="search here">
                        <ion-icon name="search-outline"></ion-icon>
                    </label>
                </div>
                <div class="user-container">
                    <div class="user" onclick="toggleDropdown()">
                        <img src="download.png" alt="user">
                    </div>

                    <div class="dropdown-menu" id="userDropdown">
                        <a href="logout.php" class="logout">Logout</a>

                    </div>

                    <div class="dropdown-menu" id="userDropdown2">
                        <a href="#" onclick="openChangepasswordMo()" class="cpwd">change password</a>

                    </div>

                </div>
            </div>
            <div id="changepasswordModal" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Change Password</h2>

                    <form id="changepasswordform" action="changepwd.php" method="post">


                        <input type="hidden" id="userId" name="user_id" readonly>


                        <div class="input">
                            <label for="oldpassword">Old Password:</label>
                            <div class="password-container">
                                <input type="password" class="details" id="oldpassword" name="oldpassword" required>
                                <ion-icon name="eye-outline" onclick="togglePassword('oldpassword', this)"></ion-icon>
                            </div>
                        </div>

                        <div class="input">
                            <label for="newpassword">New Password:</label>
                            <div class="password-container">
                                <input type="password" class="details" id="newpassword" name="newpassword" required>
                                <ion-icon name="eye-outline" onclick="togglePassword('newpassword', this)"></ion-icon>
                            </div>
                        </div>

                        <div class="input">
                            <label for="confirmpassword">Confirm Password:</label>
                            <div class="password-container">
                                <input type="password" class="details" id="cpassword" name="cpassword" required>
                                <ion-icon name="eye-outline" onclick="togglePassword('cpassword', this)"></ion-icon>
                            </div>
                        </div>

                        <div class="btn">
                            <button type="submit">Update</button>

                        </div>
                    </form>
                </div>
            </div>

            <!--  create table to retrive data from database and show it in dashboard -->

            <h1>Welcome, <span><?php echo htmlspecialchars($user['fname']) ?>!<span></h1>
            <h3>user details</h3>
            <table>
                <tbody>

                    <tr>
                        <th>First Name</th>
                        <td><?php echo htmlspecialchars($user['fname']); ?></td>
                    </tr>

                    <tr>
                        <th>Last Name</th>
                        <td><?php echo htmlspecialchars($user['lname']); ?></td>
                    </tr>


                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    </tr>

                    <tr>
                        <th>Gender</th>
                        <td><?php echo htmlspecialchars($user['gender']); ?></td>
                    </tr>

                    <tr>
                        <th>Country</th>
                        <td><?php echo htmlspecialchars($user['country']); ?></td>
                    </tr>

                    <tr>
                        <th>Address</th>
                        <td><?php echo htmlspecialchars($user['address']); ?></td>
                    </tr>

                    <tr>
                        <th>Role</th>
                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                    </tr>
                    <tr>
                        <th>DOB</th>
                        <td><?php echo htmlspecialchars($user['dob']); ?></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <script>
           



            document.addEventListener("DOMContentLoaded", function() {
                const toggle = document.querySelector('.toggle');
                const navigation = document.querySelector('.navigation');

                toggle.addEventListener('click', function() {
                    navigation.classList.toggle('active');
                });

                // Close the menu if the user clicks outside of it
                document.addEventListener("click", function(event) {
                    if (!toggle.contains(event.target) && !navigation.contains(event.target)) {
                        navigation.classList.remove('active');
                    }
                });
            });


            function openChangepasswordMo() {

                document.getElementById("changepasswordModal").style.display = "block"; // Show the modal
            }

            function togglePassword(fieldId, icon) {
                var passwordInput = document.getElementById(fieldId);

                if (passwordInput.type === "password") {
                    passwordInput.type = "text"; // Show password
                    icon.setAttribute("name", "eye-off-outline"); // Change icon
                } else {
                    passwordInput.type = "password"; // Hide password
                    icon.setAttribute("name", "eye-outline"); // Change icon
                }
            }

            // Function to close the modal
            // function closeModal() {
            //     document.getElementById("changepasswordform").reset();
            //     document.getElementById("changepasswordModal").style.display = "none";
            // }

            // document.getElementByClassName("modal").addEventListener("click", function() {
            //    this.closest(".modal").style.display="none";
            // });


            document.querySelector(".close").addEventListener("click", function() {
                this.closest(".modal").style.display = "none";
            });




            // profile dropdown
            function toggleDropdown() {
                const dropdown1 = document.getElementById("userDropdown");
                const dropdown2 = document.getElementById("userDropdown2");

                // Close all dropdowns
                document.querySelectorAll(".dropdown-menu").forEach(menu => {
                    menu.style.display = "none";
                });

                dropdown1.style.display = dropdown1.style.display === "block" ? "none" : "block";
                dropdown2.style.display = dropdown2.style.display === "block" ? "none" : "block";
            }

            // Close dropdown when clicking outside
            document.addEventListener("click", function(event) {
                let userContainer = document.querySelector(".user-container");


                if (!userContainer.contains(event.target)) {
                    document.querySelectorAll(".dropdown-menu").forEach(menu => {
                        menu.style.display = "none";
                    });
                }
            });

            //  });
        </script>


        <!-- ionicons -->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>

</html>