<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'test');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['ff'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $rating = $_POST['rating'];
    $message = $_POST['message'];
    

    

    // Insert user
    $insert_query = "INSERT INTO feedback (name, email,rating, message) 
                     VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $insert_query);
    mysqli_stmt_bind_param($stmt, "ssis",$name, $email,$rating, $message);
    
      if ($stmt->execute()) {
        echo "<script>  window.location.href='feedbacksuccess.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
