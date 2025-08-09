<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('location:login.php');
    exit();
}
if (isset($_POST['logout'])) {
    session_destroy();
    session_unset();
    header("location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 0;
        }

        /* Navbar Styling */
        .navbar {
            width: 100%;
            background: #007bff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .nav-left {
            display: flex;
            gap: 15px;
        }

        .nav-left a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            padding: 5px 10px;
        }

        .nav-left a:hover {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
        }

        .logout-btn {
            background: #dc3545;
            font-size: 14px;
            padding: 6px 12px;
            border: none;
            border-radius: 3px;
            color: white;
            cursor: pointer;
        }

        .logout-btn:hover {
            opacity: 0.85;
        }

        /* Table Styling */
        h1 {
            text-align: center;
            margin: 20px 0;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        thead {
            background: #007bff;
            color: white;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 14px;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .btn {
            padding: 5px 10px;
            border: none;
            color: white;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
        }

        .edit {
            background: #28a745;
        }

        .delete {
            background: #dc3545;
        }

        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="nav-left">
            <a href="dashboard.php">Dashboard</a>
            <a href="add student.php">Add Student</a>

        </div>
        <form method="POST" style="margin:0;">
            <button type="submit" name="logout" class="logout-btn">Logout</button>
        </form>
    </div>

    <h1>View Students</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Roll No</th>
                <th>Name</th>
                <th>Father Name</th>
                <th>Date of Birth</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Gender</th>
                <th>City</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $user_email = $_SESSION["email"];

            $connect = mysqli_connect('sql306.infinityfree.com', 'if0_39669556', 'Tg7v49NiHFiLmLY', 'if0_39669556_chatgptclass1');

            $select = "SELECT * FROM `data` WHERE `user_email`='$user_email'";
            $result = mysqli_query($connect, $select);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['rollno'] . "</td>";
                echo "<td>" . $row['fullname'] . "</td>";
                echo "<td>" . $row['fathername'] . "</td>";
                echo "<td>" . $row['dob'] . "</td>";
                echo "<td>" . $row['mobile'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['gender'] . "</td>";
                echo "<td>" . $row['city'] . "</td>";
                echo "<td>" . $row['adress'] . "</td>";
                echo "<td>
            <a href='update student data.php?id=" . $row['id'] . "'><button class='btn edit'>Edit</button></a>
            <a href='delet student.php?id=" . $row['id'] . "'><button class='btn delete'>Delete</button></a>
          </td>";
                echo "</tr>";
            }

            ?>

        </tbody>
    </table>

</body>

</html>