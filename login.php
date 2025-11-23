 <?php
include("connection.php");
if(isset($_POST['submit'])){
    $username = $_POST['user'];
    $password = $_POST['pass'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM login WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        // Successful login
        echo '<script>
            alert("Login successful!");
            window.location.href = "welcome.php";
        </script>';
    } else {
        // Invalid credentials
        echo '<script>
            alert("Invalid username or password.");
            window.location.href = "index.php";
        </script>';
    }

}
?>
