<?php include ('header.php');?>
<!DOCTYPE html>
<html>
<head>
    <title>Breeze Rooftop Cafe Site</title>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" type="text/css" href="xx.css">
    <style>
        body, html {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .w3-container {
            text-align: center;
        }
        .w3-modal {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }
        .w3-modal-content {
            animation: zoom 0.6s;
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            max-width: 50%; /* Adjust the max-width to control video size */
        }
        .w3-modal-content video {
            width: 100%;
            border-radius: 5px;
        }
        @keyframes zoom {
            from {transform: scale(0)}
            to {transform: scale(1)}
        }
        #slider {
            overflow: hidden;
        }
        #slider figure {
            position: relative;
            width: 500%;
            margin: 0;
            left: 0;
            animation: slider 20s infinite;
        }
        #slider figure img {
            float: left;
            width: 20%;
        }
        @keyframes slider {
            0% { left: 0; }
            20% { left: 0; }
            25% { left: -100%; }
            45% { left: -100%; }
            50% { left: -200%; }
            70% { left: -200%; }
            75% { left: -300%; }
            95% { left: -300%; }
            100% { left: -400%; }
        }
        nav {
            background-color: #333;
            overflow: hidden;
        }
        nav img {
            height: 50px;
            margin: 10px;
            float: left;
        }
        nav a {
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
            float: left;
        }
        nav a:last-child {
            float: right;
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
        .review-button {
            background-color: #ffc107;
            color: #1a1a2e;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            margin-top: 10px;
            display: block;
            margin: 0 auto 20px auto;
        }

        .review-button:hover {
            background-color: #e0a800;
        }

        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
            z-index: 1000;
        }

        .popup .close-button {
            background-color: #e0a800;
            color: #1a1a2e;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            font-size: 0.8em;
            cursor: pointer;
            margin-top: 10px;
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 999;
        }
    </style>
</head>
<body>

<div id="slider">
    <figure>
        <img src="IMG1.jpg" alt="Slide 1">
        <img src="IMG2.jpg" alt="Slide 2">
        <img src="IMG3.jpg" alt="Slide 3">
    </figure>
</div>

<hr height="200" color="black">
<h1 style="text-align: center;">Our Speciality</h1>
<section class="product">
    <button class="pre-btn"><img src="images/arrow.png" alt=""></button>
    <button class="nxt-btn"><img src="images/arrow.png" alt=""></button>
    <div class="product-container">
        <div class="product-card">
            <img src="f1.jpg" alt="Image 1" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f2.jpg" alt="Image 2" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f3.jpg" alt="Image 3" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f4.jpg" alt="Image 4" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f5.jpg" alt="Image 5" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f6.jpg" alt="Image 6" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f7.jpg" alt="Image 7" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f8.jpg" alt="Image 8" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f9.jpg" alt="Image 9" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f10.jpg" alt="Image 10" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f11.jpg" alt="Image 11" height="400" width="300">
        </div>
        <div class="product-card">
            <img src="f12.jpg" alt="Image 12" height="400" width="300">
        </div>
    </div>
</section>

<div class="w3-container">
    <div id="modal01" class="w3-modal" onclick="this.style.display='none'">
        <span class="w3-button w3-hover-red w3-xlarge w3-display-topright">&times;</span>
        <div class="w3-modal-content w3-animate-zoom">
            <video controls>
                <source src="video.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </div>
</div>

<!-- Review Button Section -->
<div class="review-section">
    <button class="review-button" onclick="openPopup()">Leave a Review</button>
</div>



<div class="overlay" id="overlay"></div>
<div class="popup" id="popup">
    <h2>Leave a Review</h2>
    <iframe src="review.php" style="border:0; width:100%; height:300px;"></iframe>
    <button class="close-button" onclick="closePopup()">Close</button>
</div>

<script src="javacs.js"></script>
<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";  
        }
        slideIndex++;
        if (slideIndex > slides.length) {slideIndex = 1}    
        slides[slideIndex-1].style.display = "block";  
        setTimeout(showSlides, 2000); // Change image every 2 seconds
    }

    function openPopup() {
        document.getElementById("popup").style.display = "block";
        document.getElementById("overlay").style.display = "block";
    }

    function closePopup() {
        document.getElementById("popup").style.display = "none";
        document.getElementById("overlay").style.display = "none";
    }
</script>
<?php include ('footer.php');?>
</body>
</html>
