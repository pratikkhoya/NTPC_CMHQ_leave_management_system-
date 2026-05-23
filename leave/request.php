<?php
session_start();

include("dbcon.php");

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['submit_leave'])){

    $leave_date = $_POST['leave_date'];
    $purpose = $_POST['purpose'];

    // Get current logged-in user email
    $email = $_SESSION['email'];

    // Get employee data
    $userQuery = "SELECT * FROM employees WHERE email='$email'";
    $userResult = mysqli_query($connection, $userQuery);

    $user = mysqli_fetch_assoc($userResult);

    $emp_id = $user['emp_id'];

    // Insert leave request
    $insert = "INSERT INTO leaves(emp_id, leave_date, purpose)
               VALUES('$emp_id', '$leave_date', '$purpose')";

    if(mysqli_query($connection, $insert)){

        $message = "Leave Request Submitted Successfully!";
    }
    else{

        $message = "Failed to Submit Leave Request!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Leave Request</title>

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

        /* FORM BOX */

        .container{
            width: 450px;
            margin: 60px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            color: #003366;
            margin-bottom: 25px;
        }

        label{
            font-weight: bold;
            color: #333;
        }

        input, textarea{
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        textarea{
            resize: none;
            height: 120px;
        }

        button{
            width: 100%;
            padding: 12px;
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
            margin-top: 20px;
            color: green;
            font-weight: bold;
        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            NTPC Leave Management
        </div>

        <a href="dashboard.php" class="back-btn">
            Back
        </a>

    </div>

    <!-- FORM -->

    <div class="container">

        <h2>Leave Request Form</h2>

        <form method="POST">

            <label>Select Leave Date</label>

            <input type="date" name="leave_date" required>

            <label>Purpose of Leave</label>

            <textarea name="purpose" placeholder="Enter reason for leave..." required></textarea>

            <button type="submit" name="submit_leave">
                Submit Request
            </button>

        </form>

        <div class="message">

            <?php echo $message; ?>

        </div>

    </div>

</body>
</html>