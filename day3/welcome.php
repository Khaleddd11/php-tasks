<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}


if (isset($_GET['logout'])) {
    session_unset(); // clear variables
    session_destroy(); // ddestroy session
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Welcome</title></head>
<body>
    <h2>Welcome to the Server, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    
    <p>You are assigned to room: <strong><?php echo htmlspecialchars($_SESSION['room']); ?></strong></p>
    
    <h3>Your Profile Picture:</h3>
  
    <img src="uploads/<?php echo htmlspecialchars($_SESSION['profile_pic']); ?>" alt="Profile Picture" width="150" style="border: 2px solid #ccc; border-radius: 10px;">
    
    <br><br>
    <a href="welcome.php?logout=true"><button>Logout</button></a>
</body>
</html>