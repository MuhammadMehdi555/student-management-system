<?php
session_start();

// Logout handling
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// Login check
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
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
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            margin: 50px auto;
        }

        h1 {
            margin-bottom: 20px;
            color: #007bff;
            text-align: center;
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

        button.update-btn {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #28a745;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button.update-btn:hover {
            background: #1e7e34;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="nav-left">
            <a href="dashboard.php">Dashboard</a>
            <a href="add student.php">Add Student</a>
            <a href="view student.php">View Students</a>
            <a href="delet student.php">Delete Student</a>
        </div>
        <form method="POST" style="margin:0;">
            <button type="submit" name="logout" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="container">
        <h1>Update Student</h1>
        <form method="POST">

            <label>Roll No</label>
            <input type="text" name="roll" placeholder="Enter Roll No">

            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter Full Name">

            <label>Father's Name</label>
            <input type="text" name="father" placeholder="Enter Father's Name">

            <label>Date of Birth</label>
            <input type="date" name="dob">

            <label>Mobile No</label>
            <input type="text" name="mobile" placeholder="Enter Mobile Number">

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email">

            <label>Gender</label>
            <select name="gender">
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label>City</label>
            <input type="text" name="city" placeholder="Enter City">

            <label>Address</label>
            <textarea name="address" placeholder="Enter Address" rows="3"></textarea>

            <button type="submit" name="update" class="update-btn">Update Student</button>
        </form>
    </div>

</body>

</html>
<?php
if (isset($_POST["update"])) {
    $id = $_GET["id"];
    $roll = $_POST["roll"];
    $name = $_POST["name"];
    $father = $_POST["father"];
    $dob = $_POST["dob"];
    $mobile = $_POST["mobile"];
    $email = $_POST["email"];
    $gender = $_POST["gender"];
    $city = $_POST["city"];
    $address = $_POST["address"];

    $connect = mysqli_connect('sql306.infinityfree.com', 'if0_39669556', 'Tg7v49NiHFiLmLY', 'if0_39669556_chatgptclass1');

    $select = mysqli_query($connect, "SELECT * FROM `data` WHERE `id`='$id'");
    $row = mysqli_fetch_assoc($select);
    if ($row > 0) {
        $roll = !empty($roll) ? $roll : $row["rollno"];
        $name = !empty($name) ? $name : $row['fullname'];
        $father = !empty($father) ? $father : $row['fathername'];
        $dob = !empty($dob) ? $dob : $row['dob'];
        $mobile = !empty($mobile) ? $mobile : $row['mobile'];
        $email = !empty($email) ? $email : $row['email'];
        $gender = !empty($gender) ? $gender : $row['gender'];
        $city = !empty($city) ? $city : $row['city'];
        $address = !empty($address) ? $address : $row['adress'];
        $update = mysqli_query($connect, "
        UPDATE `data` SET
        `rollno`='$roll',
        `fullname`='$name',
        `fathername`='$father',
        `dob`='$dob',
        `mobile`='$mobile',
        `email`='$email',
        `gender`='$gender',
        `city`='$city',
        `adress`='$address'
        WHERE `id` = '$id'
        ");
        if ($update) {
            echo "<script>alert('Record updated successfully.'); window.location.href='view student.php';</script>";
        } else {
            echo "<script>alert('Something went wrong!');window.location.href='view student.php';</script>";
        }
    } else {
        echo "<script>alert('Student ID not found.');</script>";
    }
}
?>