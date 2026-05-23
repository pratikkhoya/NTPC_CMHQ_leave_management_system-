<?php
session_start();

include("dbcon.php");

/* ADMIN PROTECTION */

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* GET EMPLOYEE ID */

$emp_id = $_GET['emp_id'];

/* FETCH LEAVE RECORDS */

$query = "SELECT * FROM leaves
          WHERE emp_id='$emp_id'
          ORDER BY id DESC";

$result = mysqli_query($connection, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>View Leave Requests</title>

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

        /* STATUS COLORS */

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

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            Employee Leave Details
        </div>

        <a href="admindashboard.php" class="back-btn">
            Back
        </a>

    </div>

    <!-- TABLE -->

    <div class="container">

        <h2>Leave Records of Employee ID:
            <?php echo $emp_id; ?>
        </h2>

        <table>

            <tr>

                <th>Leave Date</th>
                <th>Purpose</th>
                <th>Status</th>

            </tr>

            <?php

            while($row = mysqli_fetch_assoc($result)){

            ?>

            <tr>

                <td>
                    <?php echo $row['leave_date']; ?>
                </td>

                <td>
                    <?php echo $row['purpose']; ?>
                </td>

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

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

</body>
</html>