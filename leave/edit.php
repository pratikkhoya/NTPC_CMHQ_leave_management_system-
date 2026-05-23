<?php
session_start();

include("dbcon.php");

/* ADMIN PROTECTION */

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* GET EMPLOYEE DATA */

$id = $_GET['id'];

$query = "SELECT * FROM employees WHERE id='$id'";

$result = mysqli_query($connection, $query);

$row = mysqli_fetch_assoc($result);

/* UPDATE EMPLOYEE */

if(isset($_POST['update'])){

    $emp_id = $_POST['emp_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $leave_count = $_POST['leave_count'];

    $update = "UPDATE employees
               SET
               emp_id='$emp_id',
               first_name='$first_name',
               last_name='$last_name',
               email='$email',
               leave_count='$leave_count'
               WHERE id='$id'";

    if(mysqli_query($connection, $update)){

        header("Location: admindashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Employee</title>

    <style>

        body{
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        /* NAVBAR */

        .navbar{
            background: #003366;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo{
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .back-btn{
            text-decoration: none;
            background: #d71920;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .back-btn:hover{
            background: #a31218;
        }

        /* FORM */

        .container{
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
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
            margin-top: 20px;
            background: #d71920;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover{
            background: #a31218;
        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            Edit Employee
        </div>

        <a href="admindashboard.php" class="back-btn">
            Back
        </a>

    </div>

    <!-- FORM -->

    <div class="container">

        <h2>Update Employee Details</h2>

        <form method="POST">

            <input type="text"
                   name="emp_id"
                   value="<?php echo $row['emp_id']; ?>"
                   placeholder="Employee ID"
                   required>

            <input type="text"
                   name="first_name"
                   value="<?php echo $row['first_name']; ?>"
                   placeholder="First Name"
                   required>

            <input type="text"
                   name="last_name"
                   value="<?php echo $row['last_name']; ?>"
                   placeholder="Last Name"
                   required>

            <input type="email"
                   name="email"
                   value="<?php echo $row['email']; ?>"
                   placeholder="Email"
                   required>

            <input type="number"
                   name="leave_count"
                   value="<?php echo $row['leave_count']; ?>"
                   placeholder="Leave Count"
                   required>

            <button type="submit" name="update">
                Update Employee
            </button>

        </form>

    </div>

</body>
</html>