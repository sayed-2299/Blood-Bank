<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bdd";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture form data
$name = $conn->real_escape_string($_POST['name']);
$contact = $conn->real_escape_string($_POST['contact']);
$address = $conn->real_escape_string($_POST['address']);
$required_blood_group = $conn->real_escape_string($_POST['required_blood_group']);

// Insert request into blood_request table
$sql_insert = "INSERT INTO blood_request (name, contact, address, required_blood_group)
               VALUES ('$name', '$contact', '$address', '$required_blood_group')";
if ($conn->query($sql_insert) === TRUE) {
    echo "Request submitted successfully.";
} else {
    echo "Error: " . $sql_insert . "<br>" . $conn->error;
}

$conn->close();
?>
