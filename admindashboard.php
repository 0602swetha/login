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

    // Set pagination variables
    $limit = 5; // Number of records per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page = max($page, 1); // Ensure page is at least 1
    $offset = ($page - 1) * $limit;

    // Fetch users with pagination
    $stmt = $conn->prepare("SELECT userId, email, phone, role, dob FROM users WHERE role='user' LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // Count total users
    $countStmt = $conn->prepare("SELECT COUNT(*) AS total_users FROM users where role='user'");
    $countStmt->execute();
    $totalUsers = $countStmt->fetch(PDO::FETCH_ASSOC)['total_users'];

    $totalPages = ceil($totalUsers / $limit);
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
        transition: 0.1s ease-in;

    }


    .navigation.hide {
        width: 0px;
        overflow: hidden;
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
        font-size: 1.95rem;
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


    .main {
        position: absolute;
        width: calc(100% - 300px);
        left: 300px;
        min-height: 100vh;
        background: var(--white);
        transition: 0.5s ease-out;
        transition: 0.2s ease-in;


    }

    .main.expanded {
        width: 95%;
        left: 50px;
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
        width: 60px;
        height: 60px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        cursor: pointer;
        margin-top: 10px;
        margin-right: 50px;

    }





    .search {
        position: relative;
        width: 500px;
        margin: 0 10px;
        padding-top: 20px;

    }

    .search label {
        position: relative;
        width: 100%;


    }

    .search label input {
        width: 70%;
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
        width: 40px;
        height: 40px;
        border-radius: 60%;
        overflow: hidden;
        cursor: pointer;
        top: 0;
    }

    .user img {
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;

    }

    /* admin page */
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
        padding-top: 3%;
    }

    .container .content h3 {
        font-size: 30px;
        color: #333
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

    /* dashboard */
    table {
        width: 95%;
        border-collapse: collapse;
        margin-left: 25px;



    }

    table,
    th,
    td {
        border: 1px solid black;
        padding: 10px;
        text-align: center;
    }



    .dashboard-cards {
        margin: 35px;
        display: flex;
        gap: 20px;

    }


    .card1 {

        height: 40%;
        padding: 2rem 1.5rem;
        background: linear-gradient(#42D89F, #50c5cc);
        border-radius: 20px;
        margin-right: 10%;


    }

    .card2 {

        height: 40%;
        padding: 2rem 1.5rem;
        background: linear-gradient(#42D89F, #50c5cc);
        border-radius: 20px;
        margin-right: 10%;
    }

    .card3 {

        height: 40%;
        padding: 2rem 1.5rem;
        background: linear-gradient(#42D89F, #50c5cc);
        border-radius: 20px;
        margin-right: 10px;
    }

    .card4 {

        height: 40%;
        padding: 2rem 1.5rem;
        background: linear-gradient(#42D89F, #50c5cc);
        border-radius: 20px;
        margin-left: 10%;
    }


    h3 {
        padding-bottom: 10px;
        margin-left: 25px;
    }

    h1 span {
        color: blue;
    }

    h1 {
        margin-left: 25px;
    }

    .pagination {
        text-align: center;
        margin-top: 20px;
        position: relative;



    }

    .pagination a {
        display: inline-block;
        padding: 8px 16px;
        margin: 0 4px;
        border: 2px solid #ccc;
        text-decoration: none;
        color: black;
        background-color: grey;
        border-radius: 5px;
        font-size: 16px;
        /* transition: background-color 0.3s, border-color 0.3s; */
        /* position: relative; */
        position: relative;
    }

    .pagination a:hover {
        background-color: blue;
        border-color: grey;
        color: white;
    }

    .pagination a.active {
        background-color: green;
        color: white;
        border-color: grey;
    }

    .pagination a:focus {
        outline: none;
    }

    .pagination a.disabled {
        pointer-events: none;
        opacity: 0.5;
    }

    .user-container {
        position: relative;
        display: inline-block;
    }

    .dropdown-menu {
        position: absolute;
        right: 0;
        top: 55px;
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
        transition: 0.5s ease-out;
        transition: 0.5s ease-in;
    }




    #userDropdown2 {
        top: 95px;
        transition: 0.8s ease-out;
        transition: 0.8s ease-in;
    }

    .topbar {
        border-bottom: 2px solid grey;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    /* add user  */
    .modal {
        /* display: none; */
        /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;

    }


    .modal-content {
        background: white;
        padding: 20px;
        width: 50%;
        /* max-width: 600px; */
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    .close {
        position: absolute;
        right: 10px;
        top: 10px;
        font-size: 24px;
        cursor: pointer;

    }

    .form-container {
        display: flex;
        gap: 20px;
    }

    .left-column,
    .right-column {
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 15px;
    }

    input {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
        width: 90%;
        margin-bottom: 10px;

    }

    select {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
        width: 90%;
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;


    }


    h2 {
        padding-bottom: 10px;
        text-align: center;
    }


    .close:hover {
        color: red;

    }

    .form-container {
        display: flex;
        flex-wrap: wrap;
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


    .cancel {
        margin-left: 97px;
    }

    .btn button:hover {
        background-color: orange;
    }

    .modal1 {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content1 {
        background-color: white;
        margin: 10% auto;
        padding: 20px;
        width: 350px;
        border-radius: 8px;
    }

    .close1 {
        position: absolute;
        font-size: 24px;
        right: 41%;
        cursor: pointer;
    }

    .close1:hover {
        color: red;
    }

    .details {
        width: 95%;
    }

    .modal2 {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content2 {
        background-color: white;
        margin: 10% auto;
        padding: 20px;
        width: 350px;
        border-radius: 8px;
    }

    .close2 {
        position: absolute;
        font-size: 24px;
        right: 41%;
        cursor: pointer;
    }

    .close2:hover {
        color: red;
    }


    .dropbtn {
        background-color: #3498db;
        color: white;
        padding: 8px;
        font-size: 14px;
        border: none;
        cursor: pointer;
        border-radius: 4px;
        justify-items: center;

    }

    .dropdown {
        position: relative;
        display: inline-block;
        justify-items: center;

    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: grey;
        width: 80px;
        z-index: 1;
        border-radius: 5px;
      
    }

    .dropdown-content a {
        color: black;
        padding: 8px 8px;
        text-decoration: none;
        display: block;


    }

    .dropdown-content a:hover {
        background-color: white;
    }

    /* Show the Dropdown */
    .dropdown:hover .dropdown-content {
        display: block;
    }

    .password-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-container input {
        padding-right: 25px;
        /* Space for the icon */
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

    .edit {
        border-radius: 7px;

    }

    .delete {
        border-radius: 7px;
    }

    .cpwd {
        border-radius: 7px;
    }



    @media (max-width:1024px) {



        .navigation {
            width: 300px;
            left: -300px;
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


        main {
            position: fixed;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            /* Two columns */
            gap: 20px;
            /* Space between cards */



        }

        .card1 {

            height: 100%;
            width: 200px;
            background: linear-gradient(#42D89F, #50c5cc);
            border-radius: 20px;
          margin-left: 20%;

           
        }

        .card2 {
            height: 100%;
            width: 200px;
            background: linear-gradient(#42D89F, #50c5cc);
            border-radius: 20px;
          
        }

        .card3 {
            height: 100%;
            width: 200px;
            background: linear-gradient(#42D89F, #50c5cc);
            border-radius: 20px;
            margin-right: 10px;
            gap: 10px;
            margin-left: 20%;
        }

        .card4 {
            height: 100%;
            width: 200px;
            background: linear-gradient(#42D89F, #50c5cc);
            border-radius: 20px;
            margin-left: 0;
        }

        .c4 {
            margin-left: 20px;
            font-size: 13px;
        }

        .user-container {

            top: 10px;
            left: 8px;
        }

        .table-container {
            overflow: scroll;
        }

        table {

            border-collapse: collapse;
            margin-left: 25px;

        }

        .pagination {
            position: fixed;
            margin-left: 20px;
        }
    }

    @media (max-width:400px) {

        .navigation {
            width: 200px;
        }

        img {
            width: 200px;
        }

        .topbar {
            width: 400px;


        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            /* Two columns */
            gap: 5px;
            /* Space between cards */


        }

        .card1 {

            border-radius: 15px;
            height: 80%;
            width: 150px;
            margin-left:2px;
            padding-top: 20px;

        }

        .card2 {

          
            height: 80%;
            width: 150px;
            margin-left:2px;
            padding-top: 20px;
            border-radius: 15px;
            
        }

        .card3 {
            border-radius: 15px;
            padding-top: 20px;
            height: 80%;
            width: 150px;
            margin-left:2px;
        }

        .card4 {
            border-radius: 15px;
            padding-top: 20px;
            height: 80%;
            width: 150px;
            margin-left:2px;
        }

        table {
            width: 100%;
            overflow-x: auto;
        }
        .c4{
            left: 5px;
        }

        .close2 {

            right: 25%;

        }

        .modal-content {
            background: white;
            padding: 20px;
            width: 80%;
            /* height: 60%; */
            /* max-width: 600px; */
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .close {

            right: 20px;
            top: 20px;

        }

        h2 {

            font-size: 13px;
          
        }

        .left-column,
        .right-column {

            gap: 0;
        }

        label {
            font-size: 10px;
        }

        input {
            padding: 6px;

            border-radius: 4px;
            font-size: 10px;

        }

        select {

            font-size: 10px;
        }

        .btn button {
            padding: 10px 20px;
            border: none;

            /* font-size: 16px; */
            cursor: pointer;

        }

        .modal-content2 {

            width:60%;

        }

        h2 {

            font-size: 13px;
            padding-bottom: 0;
        }

        .close1 {
   
    right:15%;
    top:50px;
   
}


       
    }


    @media (max-width:600px) {
        .close2 {

            right: 25%;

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
                    <a href="#" onclick="openModal()">
                        <span class="icon">
                            <ion-icon name="people-outline"></ion-icon>
                        </span>

                        <span class="title">Add New User</span>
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
    </div>

    <div id="addUserModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Add New User</h2>

            <form id="addUserForm" action="adduser.php" method="post">

                <div class="form-container" action>

                    <div class="left-column">

                        <div class="input">
                            <label for="fname">First Name:</label>
                            <input type="text" class="detail" id="fname" name="fname" required>
                        </div>

                        <div class="input">
                            <label for="lname">Last Name:</label>
                            <input type="text" id="lname" name="lname" required>
                        </div>

                        <div class="input">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="input">
                            <label for="phone">Phone:</label>
                            <input type="phone" id="phone" name="phone" required>
                        </div>

                        <div class="input">
                            <label for="gender">Gender:</label>
                            <select class="select" id="gender" name="gender" required>
                                <option value="select">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="right-column">

                        <div class="input">
                            <label for="country">Country:</label>
                            <select class="select" id="country" name="country" required>
                                <option value="select">Select</option>
                                <option value="India">India</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="input">
                            <label for="dob">Date-Of-Birth:</label>
                            <input type="date" id="dob" name="dob">
                        </div>

                        <div class="input">
                            <label for="address">Address:</span>
                                <input type="address" id="address" name="address" required="">
                        </div>

                        <div class="input">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                    </div>

                </div>

                <div class="btn">
                    <button type="submit">Add User</button>
                </div>

            </form>
        </div>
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
                    <a href="#" class="cpwd" onclick="openChangepasswordMo()">change password</a>
                </div>


                <div id="changepasswordModal" class="modal2">
                    <div class="modal-content2">
                        <span class="close2" onclick="closeModal2()">&times;</span>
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








            </div>
        </div>

        <!--  create table to retrive data from database and show it in dashboard -->

        <h1>Welcome <span>Admin!</span></h1>

        <div class="div">

            <div class="dashboard-cards">
                <div class="card1">
                    <div>
                        <h2>REGISTER</h2>
                        <span class="c4">Total users: <?= htmlspecialchars($totalUsers); ?></span>
                    </div>
                </div>

                <div class="card2">
                    <div>
                        <h2>REGISTER</h2>
                        <span class="c4">Total users: </span>
                    </div>
                </div>

                <div class="card3">
                    <div>
                        <h2>REGISTER</h2>
                        <span class="c4">Total users:</span>
                    </div>
                </div>

                <div class="card4">
                    <div>
                        <h2>REGISTER</h2>
                        <span class="c4">Total users:</span>
                    </div>
                </div>



            </div>

        </div>

        <h3>List of Users</h3>

        <div class="table-container">

            <table>

                <tr>

                    <th>S.no</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>DOB</th>
                    <th>Action</th>

                </tr>

                <tbody>

                    <?php
                    $index = ($page - 1) * $limit + 1;
                    foreach ($users as $user):
                    ?>

                        <tr>
                            <td><?= $index++; ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['phone']) ?></td>
                            <td><?= htmlspecialchars($user['role']) ?></td>
                            <td><?= htmlspecialchars($user['dob']) ?></td>
                            <td>

                                <div class="dropdown">
                                    <button class="dropbtn">Actions </button>
                                    <div class="dropdown-content">
                                        <a href="#?userId=<?= htmlspecialchars($user['userId']); ?>" class="edit"
                                            data-id="<?= $user['userId'] ?>"
                                            data-email="<?= htmlspecialchars($user['email']) ?>"
                                            data-phone="<?= htmlspecialchars($user['phone']) ?>"
                                            data-dob="<?= htmlspecialchars($user['dob']) ?>"
                                            onclick="openEditModal(this)">Edit</a>



                                        <a href="Delete .php?email=<?= $user['email']; ?>" class="delete" name="delete_user"
                                            onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>

                                        <a href="#" class="cpwd" data-id="<?= htmlspecialchars($user['userId']); ?>"
                                            onclick="openChangepasswordModal(this)">Change Password</a>

                                    </div>
                                </div>
                            </td>


                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <div id="editUserModal" class="modal1">
            <div class="modal-content1">
                <span class="close1" onclick="closeModal1()">&times;</span>
                <h2>Edit User</h2>

                <form id="editUserForm" action="edit.php" method="post">
                    <div class="input">
                        <label for="userid">UserID:</label>
                        <input type="text" class="details" id="userId" name="userId">
                    </div>

                    <div class="input">
                        <label for="email">Email :</label>
                        <input type="text" class="details" id="email" name="email">

                    </div>

                    <div class="input">
                        <label for="phone">Phone:</label>
                        <input type="text" class="details" id="phone" name="phone">
                    </div>

                    <div class="input">
                        <label for="dob">DOB:</label>
                        <input type="date" class="details" id="dob" name="dob">
                    </div>

                    <div class="btn">
                        <button type="submit">Update</button>
                        <button type="button" onclick="closeModal1()" class="cancel">Cancel</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Pagination Links -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1; ?>" class="pre">Previous</a>

            <?php else: ?>
                <!--  if page on first it will Disable  -->
                <a href="#" class="disabled">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i; ?>" class="<?= $i == $page ? 'active' : ''; ?>"><?= $i; ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1; ?>">Next</a>
            <?php else: ?>
                <a href="#" class="disabled">Next</a> <!-- Disable if on the last page -->
            <?php endif; ?>
        </div>

        <script>
            // for menu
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

            document.addEventListener('click', function(event) {

                if (event.target.classList.contains('edit')) {

                    // Find the closest <tr>
                    const row = event.target.closest('tr');

                    const inputField = row.querySelector('[name="UserIDTbl"]');
                    if (!inputField) {
                        console.error("User ID input field not found.");
                        return;
                    }

                    const userId = inputField.value;

                }
            });



            // Open Modal
            function openModal() {
                document.getElementById("addUserModal").style.removeProperty("display", "none");
            }

            // Close Modal
            function closeModal() {
                document.getElementById("addUserModal").style.display = "none";
            }

            // Close if clicked outside modal
            window.onclick = function(event) {
                if (event.target === document.getElementById("addUserModal")) {
                    document.getElementById("addUserModal").style.display = "none";
                }
            };




            function closeModal1() {
                document.getElementById("editUserModal").style.display = "none";
            }







            // Close if clicked outside modal
            window.onclick = function(event) {
                if (event.target === document.getElementById("editUserModal")) {
                    document.getElementById("editUserModal").style.display = "none";
                }
            };

            // Close modal after clicking submit
            document.getElementById("editUserForm").addEventListener("submit", function(event) {
                closeModal();
            });

            function openEditModal(button) {
                // Retrieve data attributes from the clicked button
                const userId = button.getAttribute("data-id");
                const email = button.getAttribute("data-email");
                const phone = button.getAttribute("data-phone");
                const dob = button.getAttribute("data-dob");

                // Set values in the modal form
                document.querySelector("#editUserForm input[name='userId']").value = userId;
                document.querySelector("#editUserForm input[name='email']").value = email;
                document.querySelector("#editUserForm input[name='phone']").value = phone;
                document.querySelector("#editUserForm input[name='dob']").value = dob;


                // Show the modal
                document.getElementById("editUserModal").style.display = "block";
            }

            // Function to close the modal
            function closeModal1() {
                document.getElementById("editUserModal").style.display = "none";
            }

            // Close the modal when clicking outside of it
            window.onclick = function(event) {
                let modal = document.getElementById("editUserModal");
                if (event.target === modal) {
                    modal.style.display = "none";
                }
            };

            //this is for admin cpwd

            function openChangepasswordMo() {

                document.getElementById("changepasswordModal").style.display = "block"; // Show the modal
            }

            function openChangepasswordModal(button) {
                const userId = button.getAttribute("data-id"); // Get user ID from the clicked button
                document.getElementById("userId").value = userId; // Set the user ID in the input field
                document.getElementById("changepasswordModal").style.display = "block"; // Show the modal
            }


            // Function to close the modal
            function closeModal2() {
                document.getElementById("changepasswordform").reset();
                document.getElementById("changepasswordModal").style.display = "none";
            }

            // Close modal after clicking submit
            document.getElementById("changepasswordModal").addEventListener("submit", function(event) {
                closeModal();
            });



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
        </script>



        <!-- ionicons -->
        <!-- cdn link -->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>

</html>