<?php session_start(); ?>
<?php
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Profile - Mushkurahat Foundation</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #e0f7fa, #ffffff);
      color: #333;
    }

    .container {
      max-width: 700px;
      margin: 60px auto;
      padding: 30px;
      background: #ffffff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      border-radius: 20px;
      text-align: center;
      position: relative;
    }

    .welcome-banner {
      background-color: #00bfa5;
      color: white;
      padding: 20px;
      border-radius: 15px 15px 0 0;
      font-size: 1.3rem;
      font-weight: 600;
    }

    .profile-icon {
      font-size: 80px;
      margin-top: 30px;
      color: #00bfa5;
    }

    .profile-title {
      font-size: 2.2rem;
      font-weight: bold;
      margin: 15px 0;
    }

    .username {
      margin-top: 30px;
      font-size: 1.2rem;
      background-color: white;
      color: #555;
      border: 2px solid black;
      display: inline-block;
      padding: 10px 20px;
      border-radius: 10px;
    }

    .logout-btn {
      display: inline-block;
      margin-top: 30px;
      padding: 12px 25px;
      font-size: 1rem;
      color: white;
      background-color: #00bfa5;
      border: none;
      border-radius: 30px;
      text-decoration: none;
      transition: background-color 0.3s ease, transform 0.2s ease;
      font-weight: bold;
    }

    .logout-btn:hover {
      background-color: #009688;
      transform: translateY(-2px);
      cursor: pointer;
    }

    .back-arrow {
      position: absolute;
      top: 20px;
      left: 30px;
      font-size: 50px;
      color: #00bfa5;
      text-decoration: none;
    }

    @media screen and (max-width: 600px) {
      .container {
        margin: 20px;
        padding: 20px;
      }

      .profile-title {
        font-size: 1.8rem;
      }

      .back-arrow {
        font-size: 35px;
        top: 15px;
        left: 20px;
      }

      .logout-btn {
        padding: 10px 20px;
        font-size: 0.95rem;
      }
    }
  </style>
</head>
<body>

  <a href="donation.php" class="back-arrow">&#8592;</a>

  <div class="container">
    <div class="welcome-banner">
      WELCOME!!<br>
      You are now a volunteer of our foundation.
    </div>

    <div class="profile-icon">🙋‍♂️</div>
    <div class="profile-title">YOUR PROFILE</div>
    
    <div class="username">
      Your volunteer username = <strong><?php echo $_SESSION['email']; ?></strong>
    </div>

    <br>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>

</body>
</html>
