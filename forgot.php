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
        <form id = "form" action = "forgot.php" onsubmit="return isvalid()" method = "POST">
          <h3>Forgot Password</h3></br>
            <label>Username:</label>
            <input type = "text" id = "user" name = "user"></br></br>
            <label>New Password:</label>
            <input type = "password" id = "pass" name = "pass"></br></br>
            <input type = "submit" id = "btn"  value = "Change Password" name = "submit"/><br></br>
            <a href = "index.php">Login</a>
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