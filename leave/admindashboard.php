<?php
session_start();

include("dbcon.php");

/* ADMIN PROTECTION */

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* DELETE EMPLOYEE */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $delete = "DELETE FROM employees WHERE id='$id'";

    mysqli_query($connection, $delete);

    header("Location: admindashboard.php");
    exit();
}

/* FETCH EMPLOYEES */

$query = "SELECT * FROM employees";
$result = mysqli_query($connection, $query);

/* COUNT PENDING REQUESTS */

$requestQuery = "SELECT * FROM leaves WHERE status='Pending'";
$requestResult = mysqli_query($connection, $requestQuery);

$requestCount = mysqli_num_rows($requestResult);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard</title>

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

        .nav-buttons{
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-buttons a{
            text-decoration: none;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            position: relative;
            transition: 0.3s;
        }

        .request-btn{
            background: #d71920;
        }

        .request-btn:hover{
            background: #a31218;
        }

        .logout-btn{
            background: #555;
        }

        .logout-btn:hover{
            background: #333;
        }

        /* NOTIFICATION BADGE */

        .badge{
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: white;
            font-size: 12px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        /* TABLE */

        .container{
            width: 92%;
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

        /* ACTION BUTTONS */

        .action-btn{
            text-decoration: none;
            color: white;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 13px;
            margin-right: 5px;
        }

        .edit{
            background: #007bff;
        }

        .delete{
            background: #dc3545;
        }

        .view{
            background: #28a745;
        }

        .edit:hover{
            background: #0056b3;
        }

        .delete:hover{
            background: #a71d2a;
        }

        .view:hover{
            background: #1e7e34;
        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            NTPC Admin Dashboard
        </div>

        <div class="nav-buttons">

            <a href="requests.php" class="request-btn">

                Requests

                <?php
                if($requestCount > 0){
                ?>

                <span class="badge">
                    <?php echo $requestCount; ?>
                </span>

                <?php
                }
                ?>

            </a>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </div>

    <!-- EMPLOYEE TABLE -->

    <div class="container">

        <h2>Employee Records</h2>

        <table>

            <tr>

                <th>Employee ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Leave Count</th>
                <th>Actions</th>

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

                <td>

                    <a href="edit.php?id=<?php echo $row['id']; ?>"
                       class="action-btn edit">
                       Edit
                    </a>

                    <a href="admindashboard.php?delete=<?php echo $row['id']; ?>"
                       class="action-btn delete"
                       onclick="return confirm('Delete this employee?')">
                       Delete
                    </a>

                    <a href="viewleave.php?emp_id=<?php echo $row['emp_id']; ?>"
                       class="action-btn view">
                       View
                    </a>

                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

</body>
</html>