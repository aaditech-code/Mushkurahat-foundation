<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'test');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['dd'])) {
    $fullname = trim($_POST['fullname']);
    $age = (int) $_POST['age'];
    $mobileno = preg_replace('/\D/', '', $_POST['mobile']);
    $address = trim($_POST['address']);
    $amount = floatval($_POST['amount']);

    if (isset($_FILES['payment_screenshot']) && $_FILES['payment_screenshot']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['payment_screenshot'];
        $filename = basename($file['name']);
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowedExtensions)) {
            echo "Invalid file type.";
            exit;
        }
        
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $targetFilePath = $targetDir . time() . "_" . $filename;

        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            $insert_query = "INSERT INTO donordetails (fullname, age, mobileno, address, amount,targetFilePath) 
                             VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $insert_query);
            mysqli_stmt_bind_param($stmt, "sissss", $fullname, $age, $mobileno, $address, $amount, $targetFilePath);
            
            if (mysqli_stmt_execute($stmt)) {
                header("Location: success.php");
                exit;
            } else {
                echo "Database error: " . mysqli_error($con);
            }
        } else {
            echo "Sorry, there was an error uploading the file.";
        }
    } else {
        echo "No file uploaded or upload error.";
    }
}
?>