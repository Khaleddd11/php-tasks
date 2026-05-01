<?php

$filename = "customer.txt";
$errors = [];

// 1. delete bonus
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    

    if (file_exists($filename)) {
        $lines = file($filename); 
        

        if (isset($lines[$id_to_delete])) {
            unset($lines[$id_to_delete]); 
            
          
            $filehandler = fopen($filename, "w");
            foreach ($lines as $line) {
                fwrite($filehandler, $line);
            }
            fclose($filehandler);
        }
    }

    header("Location: customers.php");
    exit;
}


// 2. form submission

if ($_SERVER["REQUEST_METHOD"] == "PT")OS {
    $first_name = trim($_POST['firstname'] ?? '');
    $last_name = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';

    // server side validation
    if (empty($first_name)) { $errors[] = "First name is required."; }
    if (empty($last_name)) { $errors[] = "Last name is required."; }
    if (empty($email)) { $errors[] = "Email is required."; }
    if (empty($gender)) { $errors[] = "Gender is required."; }


    if (empty($errors)) {
        $record = $first_name . "," . $last_name . "," . $email . "," . $gender . PHP_EOL;
        
        $filehandler = fopen($filename, "a");
        fwrite($filehandler, $record);
        fclose($filehandler);

        header("Location: customers.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 02 - customers</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .error { color: red; }
        table { border-collapse: collapse; width: 60%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Add New Customer</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $err) echo "<li>$err</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- HTML Form -->
    <form method="post" action="customers.php">
        <label>First Name:</label><br>
        <input type="text" name="firstname"><br><br>

        <label>Last Name:</label><br>
        <input type="text" name="lastname"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"><br><br>

        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female<br><br>

        <button type="submit">Save Customer</button>
    </form>

    <hr>

    <!--  data table -->
    <h2>Customer List</h2>
    <table>
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // 3. get and dispplay data
            if (file_exists($filename)) {
                $customers = file($filename);
                
                foreach ($customers as $index => $record) {
                    // skip empty lines
                    if (trim($record) == '') continue;


                    $data = explode(",", trim($record));
                    
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($data[0]) . "</td>";
                    echo "<td>" . htmlspecialchars($data[1]) . "</td>";
                    echo "<td>" . htmlspecialchars($data[2]) . "</td>";
                    echo "<td>" . htmlspecialchars($data[3]) . "</td>";
                    // delete button passing the array index
                    echo "<td><a href='customers.php?delete_id=$index'>Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No customers found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>