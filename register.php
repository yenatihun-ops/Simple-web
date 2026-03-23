<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "drugmanagement");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


if(isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // encrypt password

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    
    if(mysqli_query($conn, $sql)) {
        echo "✅ Registration successful. <a href='login.html'>Login here</a>";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
} else {
    echo "Please fill in all fields.";
}
?>
