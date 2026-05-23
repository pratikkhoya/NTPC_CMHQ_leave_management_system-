<?php
session_start();

include("dbcon.php");

/* ADMIN PROTECTION */

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* APPROVE REQUEST */

if(isset($_GET['approve'])){

    $leave_id = $_GET['approve'];

    /* GET LEAVE DATA */

    $leaveQuery = "SELECT * FROM leaves WHERE id='$leave_id'";
    $leaveResult = mysqli_query($connection, $leaveQuery);

    $leaveData = mysqli_fetch_assoc($leaveResult);

    $emp_id = $leaveData['emp_id'];

    /* UPDATE STATUS */

    $updateStatus = "UPDATE leaves
                     SET status='Approved'
                     WHERE id='$leave_id'";

    mysqli_query($connection, $updateStatus);

    /* INCREASE LEAVE COUNT */

    $increaseLeave = "UPDATE employees
                      SET leave_count = leave_count + 1
                      WHERE emp_id='$emp_id'";

    mysqli_query($connection, $increaseLeave);

    header("Location: requests.php");
    exit();
}

/* REJECT REQUEST */

if(isset($_GET['reject'])){

    $leave_id = $_GET['reject'];

    $reject = "UPDATE leaves
               SET status='Rejected'
               WHERE id='$leave_id'";

    mysqli_query($connection, $reject);

    header("Location: requests.php");
    exit();
}

/* FETCH REQUESTS */

$query = "SELECT * FROM leaves ORDER BY id DESC";
$result = mysqli_query($connection, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Leave Requests</title>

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

        /* STATUS */

        .pending{
            color: orange;
            font-weight: bold;
        }

        .approved{
            color: green;
            font-weight: bold;
        }

        .rejected{
            color: red;
            font-weight: bold;
        }

        /* BUTTONS */

        .action-btn{
            text-decoration: none;
            color: white;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 13px;
            margin-right: 5px;
        }

        .approve{
            background: #28a745;
        }

        .reject{
            background: #dc3545;
        }

        .approve:hover{
            background: #1e7e34;
        }

        .reject:hover{
            background: #a71d2a;
        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            Leave Requests
        </div>

        <a href="admindashboard.php" class="back-btn">
            Back
        </a>

    </div>

    <!-- TABLE -->

    <div class="container">

        <h2>Employee Leave Requests</h2>

        <table>

            <tr>

                <th>Employee ID</th>
                <th>Leave Date</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Actions</th>

            </tr>

            <?php

            while($row = mysqli_fetch_assoc($result)){

            ?>

            <tr>

                <td><?php echo $row['emp_id']; ?></td>

                <td><?php echo $row['leave_date']; ?></td>

                <td><?php echo $row['purpose']; ?></td>

                <td>

                    <?php

                    if($row['status'] == "Pending"){
                        echo "<span class='pending'>Pending</span>";
                    }
                    elseif($row['status'] == "Approved"){
                        echo "<span class='approved'>Approved</span>";
                    }
                    else{
                        echo "<span class='rejected'>Rejected</span>";
                    }

                    ?>

                </td>

                <td>

                    <?php
                    if($row['status'] == "Pending"){
                    ?>

                    <a href="requests.php?approve=<?php echo $row['id']; ?>"
                       class="action-btn approve">
                       Approve
                    </a>

                    <a href="requests.php?reject=<?php echo $row['id']; ?>"
                       class="action-btn reject">
                       Reject
                    </a>

                    <?php
                    }
                    else{
                        echo "-";
                    }
                    ?>

                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

</body>
</html>