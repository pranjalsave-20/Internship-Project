<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="styles.css">
</head>
<?php include 'header.php'; ?>
<body>
    <div class="container">
        <div class="contact-info">
            <h2>Contact Us</h2>
            <ul>
                <li><strong>Call Us:</strong> +91 9623999095</li>
                <li><strong>Location:</strong> MQR5+GM8, Mahim Rd, Palghar, Maharashtra 401404</li>
                <li><strong>Business Hours:</strong> 11 am - 11 pm</li>
            </ul>
        </div>
        <div class="contact-form">
            <h2>Contact Us</h2>
            
            <!-- Check for success message -->
            <?php if (isset($_GET['success']) && $_GET['success'] == 'true'): ?>
                <p style="color: green;">Record created successfully</p>
            <?php endif; ?>
            
            <form id="contactForm" action="contact_back.php" method="post">
                <label for="name">Enter your Name</label>
                <input type="text" id="name" name="name" required>
                
                <label for="email">Enter a valid email address</label>
                <input type="email" id="email" name="email" required>
                
                <label for="mobile">Enter your Mobile Number</label>
                <input type="tel" id="mobile" name="mobile" required pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number" maxlength="10">
                
                <label for="message">Your Message</label>
                <textarea id="message" name="message" required></textarea>
             
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>

    <div class="container">
        <h2>Database Records</h2>
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "pranjal_20";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT id, name, email, mobile, message FROM contactform";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Message</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["id"]. "</td><td>" . $row["name"]. "</td><td>" . $row["email"]. "</td><td>" . $row["mobile"]. "</td><td>" . $row["message"]. "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "0 results";
        }
        $conn->close();
        ?>
    </div>

</body>
</html>
