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

// Fetch form data if available
$required_blood_group = isset($_POST['required_blood_group']) ? $_POST['required_blood_group'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';

// Build SQL query
$sql = "SELECT name, mobile, email, age, blood_group, address FROM donors";

if ($required_blood_group || $address) {
    $sql .= " WHERE";
    if ($required_blood_group) {
        $sql .= " blood_group='$required_blood_group'";
        if ($address) {
            $sql .= " AND";
        }
    }
    if ($address) {
        $sql .= " address LIKE '%$address%'";
    }
}

$result = $conn->query($sql);

// Display donors
if ($result->num_rows > 0) {
    echo "<h2>Matching Donors</h2>";
    echo "<table border='1'>
            <tr>
                <th>Name</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Age</th>
                <th>Blood Group</th>
                <th>Address</th>
                <th>Request</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['mobile']}</td>
                <td>{$row['email']}</td>
                <td>{$row['age']}</td>
                <td>{$row['blood_group']}</td>
                <td>{$row['address']}</td>
                <td>
                    <form action='make_request.html' method='get'>
                        <button type='submit'>Request</button>
                    </form>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No donors found.";
}

$conn->close();
?>
