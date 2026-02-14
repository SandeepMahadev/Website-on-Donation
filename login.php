<?php
// Database connection settings
$host = "localhost";  // Replace with your server name
$username = "root";         // Replace with your database username
$password = "";             // Replace with your database password
$dbname = "loginn";     // Replace with your database name

// Create a connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Securely hash the password

// Insert data into the database
$sql = "SELECT email,password FROM login WHERE email='$email' AND password= '$password'";

// 
// $result=$conn->query($sql);
// if($result->num_rows>0){
//     echo "login successfully";
// }else{
//     echo "Error:";
// }
   
$stmt = $conn->prepare($sql);
// $stmt->bind_param( $first_name, $last_name, $email, $password, $mobile, $gender, $dob, $address);

if ($stmt->execute()) {
    // echo "Login successful!";
    //echo "<script type='text/javascript'>Window.location.href=index.html;</script>";
    header("Location: home.html");
} else {
    echo "Error: " . $stmt->error;
}

// // Close the connection
// $stmt->close();
$conn->close();
?>
