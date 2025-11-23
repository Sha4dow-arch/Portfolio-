<?php
    include("connection.php");
    ?>
<!DOCTYPE html>
<html lang ="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div id = "form">
                <h1>Login Form</h1>
                <form name = "form" action = "login.php" onsubmit="return isvalid()" method = "POST">
                    <label>Username:</label>
                    <input type = "text" id = "user, full" name = "user, full"></br></br>
                    <label>Password:</label>
            <input type = "password" id = "pass" name = "pass"></br></br>
            <input type = "submit" id = "btn"  value = "Login" name = "submit"/><br></br>
            <label>sign up</label>
            <a href = "register.php">Register</a></br></br>
            <a href = "forgot.php">Forgot Password</a>
        </form>
    </div>
    <script>
        function isvalid(){
            var user = document.form.user.value;
            var pass = document.form.pass.value;
            if(user.length == "" && pass.length == ""){
                alert("Username and Password is empty!!!");
                return false;
            }
            else if(user.length == ""){
                alert("Username is empty!!!");
                return false;
            }
            else if(pass.length == ""){
                alert("Password is empty!!!");
                return false;
            }

        }   
    </script>
</body>
</html>