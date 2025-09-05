<?php session_start(); ?>
<html>
<head>
    <title>Login</title>
    <style>
        * {
            margin: 0px;
            padding: 0px;
        }

        body {
            background-image:url(login_bg2.jpg);
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .wrapper {
            box-shadow: rgba(0, 0, 0, 0.2) 0px 10px 8px;
            border: 2px solid rgba(255,255,255,.2);
            background: transparent;
            backdrop-filter: blur(25px);
            border-radius: 25px;
            padding: 20px;
            width: 500px;
        }

        .wrapper h1 {
            font-family: 'Lucida Sans', sans-serif;
            font-size: 40px;
            text-align: center;
            color: black;
        }

        .input-box {
            width: 370px;
            padding: 15px;
        }

        .input-box input {
            background-color: lightseagreen;
            width: 100%;
            height: 40px;
            padding: 20px;
            border-radius: 40px;
            font-size: 20px;
            margin-left: 50px;
            color: white;
            border: none;
        }

        .input-box input::placeholder {
            font-size: 20px;
            color: white;
        }

        .input-box2 {
            font-size: 20px;
            border-radius: 25px;
            width: 100%;
            padding: 10px;
            background-color: orange;
            border: none;
            cursor: pointer;
        }

        .wrapper h1:hover {
            position: relative;
            background-color: darkorange;
            border-radius: 20px;
        }

        .input-box2:hover {
            background-color: purple;
            color: white;
        }

        h2 {
            padding: 20px;
              
        }

        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <form method="POST" action="home2.php">
            <h1><u>Login OR Signup</u></h1>
            <div class="input-box">
                <input type="email" placeholder="Enter your email" name="email" required>
            </div>
            <div class="input-box">
                <input type="password" placeholder="Enter your password" name="pass" required>
            </div>
            <input class="input-box2" type="submit" name="login" value="Login">
        </form>
        <h2><a href="donation.php">I am not a volunteer</a></h2>
        <h2><a href="volunteer.html">Don't have an account! Signup</a></h2>
        <?php if (isset($_GET['error'])): ?>
            <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
