<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bdd";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$age = $_POST['age'];
$blood_group = $_POST['blood-group'];
$address = $_POST['address'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);

$sql = "INSERT INTO donors (name, mobile, email, age, blood_group, address, username, password) 
        VALUES ('$name', '$mobile', '$email', $age, '$blood_group', '$address', '$username', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
    header("Location: login.html");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
