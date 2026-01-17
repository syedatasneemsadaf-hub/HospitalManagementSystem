<?php
session_start();

/* Clear session */
$_SESSION = [];
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logged Out | Hospital Management System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-card {
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 16px;
            width: 380px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .logout-card i {
            font-size: 60px;
            color: #0288d1;
            margin-bottom: 20px;
        }

        .logout-card h2 {
            margin: 0;
            color: #0d47a1;
            font-weight: 600;
        }

        .logout-card p {
            color: #555;
            margin: 15px 0 25px;
            font-size: 15px;
        }

        .login-btn {
            display: inline-block;
            padding: 12px 28px;
            background: #0288d1;
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #01579b;
        }

        .footer-text {
            margin-top: 20px;
            font-size: 13px;
            color: #777;
        }
    </style>

    <!-- Auto redirect after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=login.html">
</head>

<body>

<div class="logout-card">
    <i class="fa-solid fa-hospital-user"></i>
    <h2>Successfully Logged Out</h2>
    <p>You have been safely logged out of the Hospital Management System.</p>

    <a href="login.html" class="login-btn">
        <i class="fa-solid fa-right-to-bracket"></i> Login Again
    </a>

    <div class="footer-text">
        Redirecting to login page in 3 seconds...
    </div>
</div>

</body>
</html>
