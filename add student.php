<?php

use Dom\Mysql;

use function PHPSTORM_META\map;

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
    <title>Add Student</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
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

        /* Form Container */
        .container {
            background: #fff;
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
            color: #555;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #007bff;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="nav-left">
            <a href="dashboard.php">Dashboard</a>
            <a href="view student.php">View Students</a>

        </div>
        <form method="POST" style="margin:0;">
            <button type="submit" name="logout" class="logout-btn">Logout</button>
        </form>
    </div>

    <!-- Add Student Form -->
    <div class="container">
        <h2>Add Student</h2>
        <form method="POST">
            <label>Roll No</label>
            <input type="text" name="roll" placeholder="Enter Roll No" required>

            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter Full Name" required>

            <label>Father's Name</label>
            <input type="text" name="father" placeholder="Enter Father's Name" required>

            <label>Date of Birth</label>
            <input type="date" name="dob" required>

            <label>Mobile No</label>
            <input type="text" name="mobile" placeholder="Enter Mobile Number" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email" required>

            <label>Gender</label>
            <select name="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label>City</label>
            <input type="text" name="city" placeholder="Enter City" required>

            <label>Address</label>
            <textarea name="address" placeholder="Enter Address" rows="3"></textarea>

            <button type="submit" name="btn">Add Student</button>
        </form>
    </div>

</body>

</html>
<?php
if (isset($_POST['btn'])) {
    $roll = trim($_POST['roll']);
    $name = $_POST['name'];
    $father = $_POST['father'];
    $dob = $_POST['dob'];
    $mobil = $_POST['mobile'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $user_email = $_SESSION['email'];
    $connect = mysqli_connect('sql306.infinityfree.com', 'if0_39669556', 'Tg7v49NiHFiLmLY', 'if0_39669556_chatgptclass1');

    $select = mysqli_query($connect, "SELECT * FROM `data` WHERE rollno='$roll' AND user_email='$user_email'");

    if (!$select) {
        die("Select query failed: " . mysqli_error($connect));
    }

    if (mysqli_num_rows($select) > 0) {
        echo "<script>alert('⚠️ This Roll NO is already registered under your account. Please try another.');</script>";
    } else {
        $insert_query = "INSERT INTO data (rollno, fullname, fathername, dob, mobile, email, gender, city, adress, user_email) VALUES ('$roll', '$name', '$father', '$dob', '$mobil', '$email', '$gender', '$city', '$address', '$user_email')";

        $insert = mysqli_query($connect, $insert_query);

        if (!$insert) {
            die("Insert failed: " . mysqli_error($connect));
        } else {
            echo "<script>alert('Student added successfully');</script>";
        }
    }
}
?>