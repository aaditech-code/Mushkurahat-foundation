
<?php
session_start();
// MySQL database credentials
$servername = "localhost";
$username = "root";
$password = " ";
$database = "test";

// Create connection
$conn = new mysqli('localhost', 'root', '', 'test');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define variables to store form data
$name = $email = $message = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate form data
    
    $dateofbirth = $_POST['dob'];
    $firstname = $_POST['name'];
    $hobby= $_POST['Hobby'];
    $lastname=$_POST['last'];
    $email = $_POST['email'];
    $password = $_POST['pass'];
    $instagram = $_POST['inst'];
    $mobile = $_POST['phone'];
    $facebook = $_POST['fb'];
    $address = $_POST['add'];

    // Prepare and execute SQL statement to insert data
    $stmt = $conn->prepare("INSERT INTO registration (dateofbirth, firstname, hobby, lastname, email, createpassword, instagram, mobile, facebook, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssss", $dateofbirth, $firstname, $hobby, $lastname, $email, $password, $instagram, $mobile, $facebook, $address);
$stmt->execute();

    if ($conn->query($stmt) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $stmt . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();

// Function to sanitize form data
 

?>

