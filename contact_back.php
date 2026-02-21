<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pranjal_20";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $message = $_POST['message'];

    if (empty($id)) {
        // Insert new record
        $sql = "INSERT INTO contactform (name, email, mobile, message) VALUES ('$name', '$email', '$mobile', '$message')";
    } else {
        // Update existing record
        $sql = "UPDATE contactform SET name='$name', email='$email', mobile='$mobile', message='$message' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: contactus.php?success=true");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
