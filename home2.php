<?php
session_start();
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $email = $_POST['email']; 
    $password = $_POST['pass'];

    // Secure query using prepared statements
    $sql = "SELECT * FROM `registration` WHERE email =? AND createpassword = ?";
    $stmt = mysqli_prepare($con, $sql);
    
    // Bind parameters (string, string)
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    
    // Execute query
    mysqli_stmt_execute($stmt);
    
    // Get result
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {     
        die("Database access failed: " . mysqli_error($con));
    }
           
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['email'] = $email;  // Set session for logged-in user
        header("location: donation.php");  // Redirect to the donation page
        exit();
    } else {
        echo "<script>alert('Email or password is incorrect'); window.location.href='home.php';</script>";
    }
}
?>
