<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h2>Student Details</h2>

<?php
$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$phone = $_POST['phone'];

echo "Name: $name <br>";
echo "Email id: $email <br>";
echo "Address: $address <br>";
echo "Gender: $gender <br>";
echo "Date of birth: $dob <br>";
echo "Phone Number: $phone <br>";
?>

</body>
</html>
