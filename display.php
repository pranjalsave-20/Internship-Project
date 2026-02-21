<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Photos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            color: #333;
        }
        .profile-photo {
            display: inline-block;
            margin: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
        }
        .profile-photo img {
            display: block;
            width: 150px;
            height: 150px;
            object-fit: cover;
        }
        .username {
            padding: 10px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Profile Photos</h2>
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

        $sql = "SELECT username, photo_path FROM profiles";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='profile-photo'>";
                echo "<img src='" . htmlspecialchars($row['photo_path']) . "' alt='Profile Photo'>";
                echo "<div class='username'>" . htmlspecialchars($row['username']) . "</div>";
                echo "</div>";
            }
        } else {
            echo "No profiles found.";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>
