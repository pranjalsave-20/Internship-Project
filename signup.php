<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #f5d6e0, #f8eff5);
        }
        .container {
            display: flex;
            justify-content: center;
            gap: 2rem;
        }
        .form-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 300px;
        }
        .form-container h2 {
            margin-bottom: 1.5rem;
            color: #4a4a4a;
        }
        .form-container input {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-container button {
            width: 100%;
            padding: 0.75rem;
            background: #a64ac9;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 1rem;
            cursor: pointer;
        }
        .form-container button:hover {
            background: #922cb4;
        }
        .form-container a {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: #a64ac9;
            text-decoration: none;
        }
        .form-container a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: red;
            font-size: 0.875rem;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Welcome Back</h2>
            <form id="loginForm">
                <input type="text" id="loginUsername" placeholder="Username" required>
                <input type="password" id="loginPassword" placeholder="Password" required>
                <button type="submit">Login</button>
                <div class="error-message" id="loginErrorMessage"></div>
            </form>
        </div>
        <div class="form-container">
            <h2>Sign up</h2>
            <form id="signUpForm" action="s_back.php" method="post" onsubmit="return showAlert()">
                <input type="text" id="signUpUsername" placeholder="Username" name="Username" required>
                <input type="email" id="signUpEmail" placeholder="Email" name="Email" required>
                <input type="password" id="signUpPassword" placeholder="Password" name="Password" required>
                <input type="password" id="confirmPassword" placeholder="Confirm Password" name="Confirm_Password" required>
                <input type="text" id="phoneNumber" placeholder="Phone Number" name="Phone_Number" required>
                <button type="submit">Sign up</button>
                <div class="error-message" id="signUpErrorMessage"></div>
            </form>
            <a href="index.php">Go to Homepage</a>
        </div>
    </div>

    <script>
        function showAlert() {
            const username = document.getElementById('signUpUsername').value;
            const email = document.getElementById('signUpEmail').value;
            const password = document.getElementById('signUpPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const phoneNumber = document.getElementById('phoneNumber').value;

            alert("Inserted Data:\n" +
                "Username: " + username + "\n" +
                "Email: " + email + "\n" +
                "Password: " + password + "\n" +
                "Confirm Password: " + confirmPassword + "\n" +
                "Phone Number: " + phoneNumber
            );

            return true; // allow the form to submit
        }

        document.getElementById('loginForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const username = document.getElementById('loginUsername').value;
            const password = document.getElementById('loginPassword').value;
            const errorMessage = document.getElementById('loginErrorMessage');

            if (!username || !password) {
                errorMessage.textContent = 'Please fill out all fields.';
                errorMessage.style.display = 'block';
            } else {
                errorMessage.style.display = 'none';
                window.location.href = 'index.php';
            }
        });
    </script>
</body>
</html>
