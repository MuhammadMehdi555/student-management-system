<?php


session_start();
if (!isset($_SESSION['email'])) {
    header('location:login.php');
    exit();
}
if (isset($_POST['logout'])) {
    session_destroy();
    header("location:login.php");
    exit();
}


$connect = mysqli_connect('sql306.infinityfree.com', 'if0_39669556', 'Tg7v49NiHFiLmLY', 'if0_39669556_chatgptclass1');

$email = $_SESSION['email'];
$select = mysqli_query($connect, "SELECT * FROM signup WHERE email='$email'");
$user = mysqli_fetch_array($select);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: #007bff;
            padding: 15px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            font-size: 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-size: 14px;
        }

        /* Dashboard content */
        .dashboard {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 30px;
        }

        .card {
            background: white;
            width: 200px;
            height: 120px;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .card a {
            text-decoration: none;
            background: #007bff;
            padding: 8px 12px;
            color: white;
            border-radius: 5px;
            font-size: 14px;
            display: inline-block;
        }

        .card a:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>Student Management System</h1>
        <div>
            <form method="POST">
                <a href="logout.php"><button type="submit" name="logout">LogOut</button></a>
            </form>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="dashboard">
        <div class="card">
            <h3>Add Student</h3>
            <a href="add student.php">Open</a>
        </div>
        <div class="card">
            <h3>View Students</h3>
            <a href="view student.php">Open</a>
        </div>

    </div>
    <div class="dashboard">
        <div class="card">
            <h3><?php echo $user['fullname']; ?></h3>
        </div>
        <div class="card">
            <h3><?php echo $user['email']; ?></h3>

        </div>
        <div class="card">
            <img src="image/<?php echo $user['iamge']; ?>" alt="Profile Picture" style="width: 100%; height: 100%; object-fit: cover;">
        </div>

    </div>

</body>

</html>