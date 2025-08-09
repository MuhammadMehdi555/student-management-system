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
    <title>Delete Student</title>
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

        /* Form Container */
        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
            margin: 50px auto;
        }

        h1 {
            margin-bottom: 20px;
            color: #dc3545;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
        }

        button.delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }

        button.delete-btn:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>


</body>

</html>
<?php
$id = $_GET["id"];
$connect = mysqli_connect('sql306.infinityfree.com', 'if0_39669556', 'Tg7v49NiHFiLmLY', 'if0_39669556_chatgptclass1');

$select = mysqli_query($connect, "SELECT * FROM `data` WHERE `id`='$id'");
$row = mysqli_fetch_array($select);
if ($row > 0) {
    $delete = mysqli_query($connect, "DELETE FROM `data` WHERE `id`='$id'");
    if ($delete) {
        echo "<script>alert('Record deleted successfully.'); window.location.href='view student.php';</script>";
    }
} else {
    echo "<script>
        alert('No record found with this ID.');
        window.location.href = 'view student.php';
    </script>";
}

?>