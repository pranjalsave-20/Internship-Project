<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pranjal_20";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM contactform WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: contactus.php?success=true"); // Redirect to the same page with a success message
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request";
}

$conn->close();
?>
