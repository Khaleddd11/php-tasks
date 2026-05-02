<?php
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $room = $_POST['room'];

    $is_email_valid_1 = filter_var($email, FILTER_VALIDATE_EMAIL);

    $email_pattern = "/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix";
    $is_email_valid_2 = preg_match($email_pattern, $email);

    if (!$is_email_valid_1 || !$is_email_valid_2) {
        $errors[] = "Invalid email format.";
    }

    if (!preg_match("/^[a-z0-9_]{8}$/", $password)) {
        $errors[] = "Password must be exactly 8 characters, lowercase only, and no special characters (except underscore).";
    }

    //  profile pic upload validation
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $file_name = $_FILES['profile_pic']['name'];
        $file_tmp = $_FILES['profile_pic']['tmp_name'];
        

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ["jpeg", "jpg", "png"];

        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = "Only JPG, JPEG, and PNG files are allowed for the profile picture.";
        }
    } else {
        $errors[] = "Please upload a profile picture.";
    }


    if (empty($errors)) {
        $new_image_name = time() . "_" . $file_name;
        move_uploaded_file($file_tmp, "uploads/" . $new_image_name);


        $record = "$username,$email,$password,$room,$new_image_name" . PHP_EOL;
        
        $file = fopen("users.txt", "a");
        fwrite($file, $record);
        fclose($file);

        $success = "Registration successful! You can now <a href='login.php'>Login here</a>.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
    <h2>Register New User</h2>
    
    <?php 
    if (!empty($errors)) {
        foreach ($errors as $error) echo "<p style='color:red;'>$error</p>";
    }
    if ($success) echo "<p style='color:green;'>$success</p>";
    ?>

    <!-- enctype is REQUIRED for file uploads! -->
    <form method="post" action="register.php" enctype="multipart/form-data">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Email:</label><br>
        <input type="text" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br>
        <small>exactly 8 chars, lowercase and underscores only.</small><br><br>

        <label>Room Number:</label><br>
        <select name="room">
            <option value="Application1">Application1</option>
            <option value="Application2">Application2</option>
            <option value="Cloud">Cloud</option>
        </select><br><br>

        <label>Profile Picture:</label><br>
        <input type="file" name="profile_pic" required><br><br>

        <button type="submit">Register</button>
    </form>
</body>
</html>