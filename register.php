<?php
   
include("connection.php");

if(isset($_POST['submit'])) {
    $username = $_POST['user'];
    $password = $_POST['pass'];
    $Fullname = $_POST['firstName'] . ' ' . $_POST['lastName'];
    // You should hash the password for security
    // $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // For demonstration, storing plain text (not recommended)
    $sql = "INSERT INTO login (username, password, Fullname) VALUES ('$username', '$password', '$Fullname')";
    if(mysqli_query($conn, $sql)) {
        echo '<script>
            alert("Registration successful!");
            window.location.href = "index.php";
        </script>';
    } else {
        echo '<script>
            alert("Registration failed. Try again.");
            window.location.href = "register.php";
        </script>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Registration</title>
</head>
<body>
    <form id="form" method="POST" action=""></br>
    <h2>Registration Form</h2>
    <label style="font-size: 20px;">Create your account</label></br></br>
        <input type="text" name="firstName" placeholder="FirstName" required></br>
        <input type="text" name="lastName" placeholder="LastName" required></br>
        <input type="text" name="user" placeholder="Username" required></br>
        <input type="password" name="pass" placeholder="Password" required></br>
        <button type="submit" name="submit">Register</button>
    </form>
</body>
</html>