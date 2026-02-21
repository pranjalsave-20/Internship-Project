<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Photo Upload</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }
        .container {
            background-color: #fff;
            padding: 20px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            color: #333;
        }
        .message {
            margin-bottom: 20px;
            font-size: 16px;
        }
        .message.error {
            color: red;
        }
        .message.success {
            color: green;
        }
        label {
            display: block;
            margin: 15px 0 10px;
            font-size: 16px;
            color: #555;
        }
        input[type="text"],
        input[type="file"] {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Upload Profile Photo</h2>
        <?php
        if (isset($_GET['error'])) {
            echo "<p class='message error'>Error: " . htmlspecialchars($_GET['error']) . "</p>";
        } elseif (isset($_GET['success'])) {
            echo "<p class='message success'>Profile photo uploaded successfully!</p>";
        }
        ?>
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
            <label for="profilePhoto">Select profile photo:</label>
            <input type="file" name="profilePhoto" id="profilePhoto" required>
            <br>
            <input type="submit" value="Upload Photo">
        </form>
    </div>
</body>
</html>
