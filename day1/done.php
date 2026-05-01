<?php
$gender = $_POST['gender'] ?? '';
$prefix = ($gender == 'male') ? 'Mr.' : (($gender == 'female') ? 'Ms.' : '');

$first_name = htmlspecialchars($_POST['first_name'] ?? '');
$last_name = htmlspecialchars($_POST['last_name'] ?? '');
$address = htmlspecialchars($_POST['address'] ?? '');
$department = htmlspecialchars($_POST['department'] ?? '');

var_dump($_POST);


echo "Thanks " . $prefix . " " . $first_name . " " . $last_name . "<br><br>";

echo "Please review your information: <br>";
echo "Name: " . $first_name . " " . $last_name . "<br>";
echo "Address: " . $address . "<br>";

echo "Your Skills: <br>";

if (is_array($_POST['skills'])) {
    foreach ($_POST['skills'] as $skill){
        echo htmlspecialchars($skill) . "<br>";
    }
} else {
    echo "No skills selected.<br>";
}

echo "Department: " . $department . "<br>";
?>