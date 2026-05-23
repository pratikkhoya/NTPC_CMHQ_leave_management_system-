<?php
session_start();

include("dbcon.php");

$message = "";

/* USER LOGIN */
if(isset($_POST['user_login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM employees WHERE email='$email' AND password='$password'";

    $result = mysqli_query($connection, $query);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['email'] = $email;

        header("Location: dashboard.php");
        exit();
    }
    else{
        $message = "Invalid User Login!";
    }
}


/* ADMIN LOGIN */
if(isset($_POST['admin_login'])){

    $admin_username = $_POST['admin_username'];
    $admin_password = $_POST['admin_password'];

    if($admin_username == "LNsir" && $admin_password == "LN@123"){

        $_SESSION['admin'] = $admin_username;

        header("Location: admindashboard.php");
        exit();
    }
    else{
        $message = "Invalid Admin Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NTPC CMHQ Leave Management System</title>

    <style>

        body{
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #003366, #00509e);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .main-box{
            width: 850px;
            background: white;
            border-radius: 15px;
            display: flex;
            overflow: hidden;
            box-shadow: 0px 0px 25px rgba(0,0,0,0.3);
        }

        .left{
            width: 50%;
            padding: 40px;
            background: #f8f9fa;
        }

        .right{
            width: 50%;
            padding: 40px;
            background: white;
        }

        h2{
            text-align: center;
            color: #003366;
            margin-bottom: 25px;
        }

        input{
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button{
            width: 100%;
            padding: 12px;
            margin-top: 18px;
            background: #d71920;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background: #a31218;
        }

        .divider{
            width: 2px;
            background: #ddd;
        }

        .register{
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .register a{
            text-decoration: none;
            color: #d71920;
            font-weight: bold;
        }

        .logo{
            text-align: center;
            color: white;
            position: absolute;
            top: 30px;
            font-size: 28px;
            font-weight: bold;
        }

        .message{
            text-align: center;
            color: red;
            margin-top: 15px;
        }

    </style>

</head>

<body>

<div class="logo">
    NTPC CMHQ Leave Management System
</div>

<div class="main-box">

    <!-- USER LOGIN -->

    <div class="left">

        <h2>User Login</h2>

        <form method="POST">

            <input type="email" name="email" placeholder="Enter Email" required>

            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit" name="user_login">Login</button>

        </form>

        <div class="register">
            New User?
            <a href="register.php">Register</a>
        </div>

    </div>

    <div class="divider"></div>

    <!-- ADMIN LOGIN -->

    <div class="right">

        <h2>Admin Login</h2>

        <form method="POST">

            <input type="text" name="admin_username" placeholder="Admin Username" required>

            <input type="password" name="admin_password" placeholder="Admin Password" required>

            <button type="submit" name="admin_login">Login</button>

        </form>

    </div>

</div>

<div class="message">
    <?php echo $message; ?>
</div>

</body>
</html>