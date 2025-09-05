<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'test');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['sb'])) {
    $dateofbirth = $_POST['dob'];
    $firstname = $_POST['name'];
    $hobby = $_POST['Hobby'];
    $lastname = $_POST['last'];
    $email = $_POST['email'];
    $password = $_POST['pass'];
    $instagram = $_POST['inst'];
    $mobile = $_POST['phone'];
    $facebook = $_POST['fb'];
    $address = $_POST['add'];

    // Check if email or mobile already exists
    $check_query = "SELECT * FROM registration WHERE email = ? OR mobile = ?";
    $stmt = mysqli_prepare($con, $check_query);
    mysqli_stmt_bind_param($stmt, "ss", $email, $mobile);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email or Mobile already exists.'); window.location.href='volunteer.html';</script>";
        exit();
    }

    // Insert user
    $insert_query = "INSERT INTO registration (dateofbirth, firstname, hobby, lastname, email, createpassword, instagram, mobile, facebook, address) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $insert_query);
    mysqli_stmt_bind_param($stmt, "ssssssssss", $dateofbirth, $firstname, $hobby, $lastname, $email, $password, $instagram, $mobile, $facebook, $address);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['email'] = $email;
        $_SESSION['pass'] = $password;
        header("Location: donation.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
