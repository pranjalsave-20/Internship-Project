<?php
$servername = "localhost";
$username = "root";
$password = ""; // Update with your MySQL password
$dbname = "user_profiles";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["profilePhoto"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is an actual image or fake image
    $check = getimagesize($_FILES["profilePhoto"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        $uploadOk = 0;
        header("Location: project.php?error=File is not an image.");
        exit();
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        $uploadOk = 0;
        header("Location: project.php?error=File already exists.");
        exit();
    }

    // Check file size
    if ($_FILES["profilePhoto"]["size"] > 5000000) { // 5MB limit
        $uploadOk = 0;
        header("Location: project.php?error=File is too large.");
        exit();
    }

    // Allow certain file formats
    $allowedFormats = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowedFormats)) {
        $uploadOk = 0;
        header("Location: project.php?error=Only JPG, JPEG, PNG & GIF files are allowed.");
        exit();
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        header("Location: project.php?error=Sorry, your file was not uploaded.");
        exit();
    } else {
        if (move_uploaded_file($_FILES["profilePhoto"]["tmp_name"], $target_file)) {
            // Insert record into database using prepared statement
            $stmt = $conn->prepare("INSERT INTO profiles (username, photo_path) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $target_file);

            if ($stmt->execute()) {
                header("Location: project.php?success=1");
                exit();
            } else {
                header("Location: project.php?error=Error uploading file to database.");
                exit();
            }
        } else {
            header("Location: project.php?error=Sorry, there was an error uploading your file.");
            exit();
        }
    }
}

$conn->close();
?>
