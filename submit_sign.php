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
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Securely hash the password
$mobile = $_POST['mobile'];
$gender = $_POST['gender'];
$address = $_POST['address'];


// Insert data into the database
$sql = "INSERT INTO login (first_name, last_name, email, password, mobile, gender, address)
        VALUES ('$first_name','$last_name','$email','$password','$mobile','$gender','$address')";

if($conn->query($sql)=== TRUE){
     echo "Registration successfully";
     header("Location: login.html");
}else{
    echo "Error.".$sql."<br>".$conn->error;
}
   
// $stmt = $conn->prepare($sql);
// $stmt->bind_param( $first_name, $last_name, $email, $password, $mobile, $gender,$address);

// if ($stmt->execute()) {
//     echo "Registration successful!";
// } else {
//     echo "Error: " . $stmt->error;
// }

// // Close the connection
// $stmt->close();
$conn->close();
?>
