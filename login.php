<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
        }

        .container {
            background: white;
            padding: 30px 25px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
        }

        .container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-size: 14px;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #5563DE;
            box-shadow: 0 0 5px rgba(85, 99, 222, 0.5);
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: #5563DE;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #4050c5;
        }

        .signup-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .signup-link a {
            color: #5563DE;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Login</h2>
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="btn">Login</button>
            <div class="signup-link">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>
        </form>
    </div>

</body>

</html>
<?php
session_start();
if (isset($_POST['btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];





    $connect = mysqli_connect('sql306.infinityfree.com', 'if0_39669556', 'Tg7v49NiHFiLmLY', 'if0_39669556_chatgptclass1');

    $select = mysqli_query($connect, "SELECT * from signup WHERE email='$email'");
    $result = mysqli_num_rows($select);

    if ($result > 0) {
        $row = mysqli_fetch_array($select);
        if (password_verify($password, $row['password'])) {
            $_SESSION['email'] = $row['email'];
            header("location:dashboard.php");
            exit();
        } else {
            echo "<script>alert('❌ Incorrect password');</script>";
        }
    } else {
        echo "<script>alert('⚠️ Email not found');</script>";
    }
}
?>