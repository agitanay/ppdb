<?php
session_start(); 
include '../koneksi.php';

if (isset($_POST['login'])) {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['id'] = $row['id'];
        $_SESSION['user'] = $row['nama']; 

        header("Location: choose.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../cssA/login.css">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-container">
            <h2>Only Admin 👤</h2>
            
            <?php if(isset($error)): ?>
                <p class="error-msg" style="color: red; font-weight: bold;">Invalid Username or Password!</p>
            <?php endif; ?>

            <form action="" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">LOGIN</button>
            </form>
        </div>
    </div>

</body>
</html>