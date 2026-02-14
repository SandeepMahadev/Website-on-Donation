<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $amount = $conn->real_escape_string($_POST['amount']);
    $item_type = $conn->real_escape_string($_POST['item_type']);
    $item_description = $conn->real_escape_string($_POST['item_description']);

    $sql = "INSERT INTO donations (name, email, mobile, amount, item_type, item_description)
            VALUES ('$name', '$email', '$mobile', '$amount', '$item_type', '$item_description')";

    if ($conn->query($sql) === TRUE) {
        echo "Donation saved successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
if ($stmt->execute()) {
    echo "Thank you for your donation!";
} else {
    echo "Error: " . $stmt->error;
}

// Close connection
$conn->close();
?>
