<header>
    <style >
        header {
            position:sticky;
            top:0;
            z-index:1000;

        }
        nav {
            background-color: #333;
            overflow: hidden;
            position: sticky;
            top: 0;
            width: 100%;
            display: flex;
            align-items: center; /* Center vertically */
            justify-content: center; /* Center horizontally */
            z-index: 1000; /* Ensure the navbar stays on top */
        }
        nav img {
            height: 50px;
            margin: 10px;
        }
        nav a {
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
            margin: 0 10px; /* Add space between links */
        }
        footer {
            text-align: center;
            padding: 20px;
            background: #222;
            color: #fff;
        }
        footer a {
            color: #009688;
            text-decoration: none;
            margin: 0 10px;
        }
        footer a:hover {
            text-decoration: underline;
        }
        footer .social-icon {
            width: 20px;
            height: 20px;
            margin: 0 10px;
            vertical-align: middle;
        }
    </style>
    <nav>
        <img src="logo.jpg" alt="Cafe Logo">
        <a href="index.php">Home</a>
        <a href="menus.php">Menus</a>
        <a href="contactus.php">Contact Us</a>
        <a href="event.php">Event</a>
        <a href="studio.php">Culinary Studio</a>
        <a href="signup.php" target="_blank">Login/Sign in</a>
    </nav>
</header>
