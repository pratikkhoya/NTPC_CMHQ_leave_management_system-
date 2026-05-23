<?php
session_start();

include("dbcon.php");

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM employees";
$result = mysqli_query($connection, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Employee Dashboard</title>

    <style>

        body{
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        /* TOP NAVBAR */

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

        .nav-buttons a{
            text-decoration: none;
            margin-left: 15px;
            padding: 10px 18px;
            border-radius: 6px;
            color: white;
            font-size: 14px;
            transition: 0.3s;
        }

        .leave-btn{
            background: #d71920;
        }

        .leave-btn:hover{
            background: #a31218;
        }

        .logout-btn{
            background: #555;
        }

        .logout-btn:hover{
            background: #333;
        }

        /* TABLE SECTION */

        .container{
            width: 90%;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        h2{
            color: #003366;
            margin-bottom: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table th{
            background: #003366;
            color: white;
            padding: 14px;
            text-align: left;
        }

        table td{
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover{
            background: #f2f2f2;
        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            NTPC Leave Management
        </div>

        <div class="nav-buttons">

            <a href="request.php" class="leave-btn">
                Leave Request
            </a>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </div>


    <!-- TABLE -->

    <div class="container">

        <h2>Employee Records</h2>

        <table>

            <tr>
                <th>Employee ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Leave Count</th>
            </tr>

            <?php

            while($row = mysqli_fetch_assoc($result)){

            ?>

            <tr>

                <td><?php echo $row['emp_id']; ?></td>

                <td><?php echo $row['first_name']; ?></td>

                <td><?php echo $row['last_name']; ?></td>

                <td><?php echo $row['email']; ?></td>

                <td><?php echo $row['leave_count']; ?></td>

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

</body>
</html>