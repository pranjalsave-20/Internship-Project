<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culinary Studio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5ebe4;
            margin: 0;
            padding: 0;
        }
        .container {
            text-align: center;
            padding: 50px;
        }
        .quote {
            font-size: 24px;
            color: #5a5a5a;
            margin: 20px 0;
        }
        .author {
            font-size: 18px;
            color: #8c8c8c;
        }
        .image {
            margin-top: 30px;
        }
        .image img {
            width: 400px;
            height: auto;
            border-radius: 10px;
        }
        .hr-orange {
            border: 0;
            height: 2px;
            background: orange;
            margin: 20px 0;
        }
        .slider {
            width: 80%;
            margin: auto;
            overflow: hidden;
            text-align: center;
            background-color: #f5ebe4;
        }
        .slides {
            display: flex;
            gap: 10px; /* Adjust gap between images */
            transition: transform 0.5s ease-in-out;
        }
        .slides img {
            width: calc(100% / 3 - 10px); /* Adjust width of images */
            border-radius: 10px;
        }
        .navigation {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }
        .nav-btn {
            border: none;
            background: none;
            cursor: pointer;
            margin: 0 5px;
            font-size: 18px;
        }
        .event-section {
            width: 80%;
            margin: auto;
            padding: 50px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .text-section {
            flex: 1;
            padding-right: 20px;
            text-align: left;
        }
        .text-section h2 {
            color: #5a5a5a;
            font-size: 30px;
            margin-bottom: 20px;
        }
        .text-section p {
            font-size: 18px;
            color: #8c8c8c;
            line-height: 1.6;
        }
        .text-section .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 18px;
            color: #ffffff;
            background-color: #5a5a5a;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .image-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .image-section img {
            width: 300px;
            height: auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<?php include ('header.php'); ?>
    <div class="container">
        <h1>Unlock the secrets of culinary art with our hands-on cooking classes for all ages at our restaurant!</h1>
        <div class="quote">
            <div class="hr-orange"></div>
            <p>"Cooking is an art, but all art requires knowing something about the techniques and materials"</p>
            <div class="hr-orange"></div>
        </div>
        <div class="image">
            <img src="chef.webp" alt="Chef preparing food">
            <h2 style="margin-bottom: 20px;">Book a Slot <a href="contactus.php" style="text-decoration: none;"><button style="padding: 10px; background-color: #007bff; color: #fff; border: none; cursor: pointer;">Contact Us</button></a></h2>

        </div>
        <div class="hr-orange"></div>
        
        <div class="slider">
            <h1 align='center'>Gallery</h1>
            <div class="slides">
                <img src="c1.webp" alt="Chef 1">
                <img src="c2.webp" alt="Chef 2">
                <img src="c3.webp" alt="Chef 3">
                <img src="c4.webp" alt="Chef 4">
                <img src="c5.webp" alt="Chef 5">
                <img src="c6.webp" alt="Chef 6">
            </div>
        </div>
        <div class="navigation">
            <button class="nav-btn" onclick="moveSlide(-1)">&#10094;</button>
            <button class="nav-btn" onclick="moveSlide(1)">&#10095;</button>
        </div>
        <div class="hr-orange"></div>
        <div class="event-section">
            <div class="text-section">
                <h2>Hosting a party? Take a private cooking class for everyone!</h2>
                <p>At our cooking parties, we believe that food brings people together. That's why we've created a space for foodies to come and enjoy cooking and dining experiences with friends and family. Our events are designed to be interactive, engaging and fun, giving you the opportunity to learn new recipes and techniques while making new connections. So come and join us for a culinary adventure that you won't forget!</p>
                <a href="event.php" class="btn">Check Events</a>
            </div>
            <div class="image-section">
                <img src="pp1.png" alt="Cooking Event 1">
                <img src="pp2.webp" alt="Cooking Event 2">
            </div>
        </div>
    </div>
<?php include ('footer.php'); ?>
    <script>
        let slideIndex = 0;

        function showSlide(index) {
            const slides = document.querySelector('.slides');
            const totalSlides = slides.children.length;
            slideIndex = (index + totalSlides) % totalSlides;
            const offset = -slideIndex * (100 / totalSlides);
            slides.style.transform = `translateX(${offset}%)`;
        }

        function moveSlide(direction) {
            showSlide(slideIndex + direction);
        }

        showSlide(slideIndex);
    </script>
</body>
</html>
