<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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

        .form-group input[type="file"] {
            border: none;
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

        .login-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .login-link a {
            color: #5563DE;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Sign Up</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" placeholder="Enter phone number" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="cpassword" placeholder="Confirm password" required>
            </div>
            <div class="form-group">
                <label>Profile Picture</label>
                <input type="file" name="img" >
            </div>
            <button type="submit" name="btn">Sign Up</button>
            <div class="login-link">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </form>
    </div>

</body>

</html>
<?php
if (isset($_POST['btn'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $img_name = $_FILES['img']['name'];
    $img_tmp = $_FILES['img']['tmp_name'];


    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    move_uploaded_file($img_tmp, "image/" . $img_name);
    $connect = mysqli_connect('sql306.infinityfree.com', 'if0_39669556', 'Tg7v49NiHFiLmLY', 'if0_39669556_chatgptclass1');

    $select = mysqli_query($connect, "SELECT * from  signup WHERE email='$email'");
    $chack = mysqli_num_rows($select);
    if ($chack > 0) {
        echo "<script>
    alert('⚠️ This email is already registered. Please try another.');
</script>";
    } else if (strlen($password) < 4 || strlen($password) > 8) {
        echo "<script>
    alert('⚠️ Password must be between 4 and 8 characters');
    </script>";
    } else if ($password !== $cpassword) {
        echo "<script>
    alert('❌ Password and Confirm Password do not match');
    </script>";
    } else {
        $insert = mysqli_query($connect, "INSERT INTO  signup (fullname,phone,email,password,iamge)VALUES('$name','$phone','$email','$password_hash','$img_name')");
        if ($insert) {
            header("location:login.php");
        }
    }
}
?>