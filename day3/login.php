<?php
session_start();
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_user = trim($_POST['username']);
    $login_pass = $_POST['password'];
    $is_logged_in = false;

    
    if (file_exists("users.txt")) {
        $users = file("users.txt"); 

        foreach ($users as $user_record) {
            $user_data = explode(",", trim($user_record));
           
            if ($user_data[0] == $login_user && $user_data[2] == $login_pass) {
                
                $_SESSION['username'] = $user_data[0];
                $_SESSION['room'] = $user_data[3];
                $_SESSION['profile_pic'] = $user_data[4];
                
                $is_logged_in = true;
                break; 
            }
        }
    }

    if ($is_logged_in) {
        header("Location: welcome.php");
        exit;
    } else {
        $error_msg = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <h2>User Login</h2>
    <?php if ($error_msg) echo "<p style='color:red;'>$error_msg</p>"; ?>

    <form method="post" action="login.php">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>