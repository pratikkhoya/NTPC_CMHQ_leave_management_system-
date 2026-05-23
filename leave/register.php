<?php
session_start();

include("dbcon.php");

$message = "";

if(isset($_POST['register'])){

    $first_name      = $_POST['first_name'];
    $last_name       = $_POST['last_name'];
    $emp_id          = $_POST['emp_id'];
    $email           = $_POST['email'];
    $password        = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Password Match Check
    if($password != $confirmPassword){

        $message = "Passwords do not match!";
    }
    else{

        // Check Existing Email
        $check = "SELECT * FROM employees WHERE email='$email'";
        $result = mysqli_query($connection, $check);

        if(mysqli_num_rows($result) > 0){

            $message = "Email already registered!";
        }
        else{

            $insert = "INSERT INTO employees(emp_id, first_name, last_name, email, password, leave_count)
                       VALUES('$emp_id', '$first_name', '$last_name', '$email', '$password', 0)";

            if(mysqli_query($connection, $insert)){

                header("Location: login.php");
                exit();
            }
            else{

                $message = "Registration Failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Employee Register</title>
    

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

        .register-box{
            width: 400px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0px 0px 25px rgba(0,0,0,0.3);
        }

        h2{
            text-align: center;
            color: #003366;
            margin-bottom: 25px;
        }

        .row{
            display: flex;
            gap: 10px;
        }

        input{
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        input:focus{
            outline: none;
            border-color: #00509e;
            box-shadow: 0 0 5px rgba(0,80,158,0.4);
        }

        button{
            width: 100%;
            padding: 12px;
            margin-top: 20px;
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

        .message{
            text-align: center;
            color: red;
            margin-top: 15px;
            font-size: 14px;
        }

        .login-link{
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .login-link a{
            color: #d71920;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover{
            text-decoration: underline;
        }

    </style>

</head>

<body>

<div class="register-box">

    <h2>Employee Register</h2>

    <form method="POST">

        <div class="row">

            <input type="text" name="first_name" placeholder="First Name" required>

            <input type="text" name="last_name" placeholder="Last Name" required>

        </div>

        <input type="text" name="emp_id" placeholder="Employee ID" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <div class="message">
        <?php echo $message; ?>
    </div>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>