<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "drugmanagement");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


if(isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if($row && password_verify($password, $row['password'])) {
        $_SESSION['username'] = $row['username'];
        header("Location: about.html.html"); // redirect to dashboard
        exit();
    } else {
        echo "❌ Invalid username or password. <a href='login.html'>Try again</a>";
    }
} else {
    echo "Please fill in all fields.";
}
?>
