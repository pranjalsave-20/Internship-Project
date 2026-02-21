<!DOCTYPE html>
<html lang="en">
<head>
    <title>Menus</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inside Café</title>
    <link rel="stylesheet" type="text/css" href="style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            padding: 50px 0;
        }
        .menu {
            display: flex;
            flex-wrap: nowrap; /* Disable wrapping */
            overflow-x: auto; /* Enable horizontal scrolling */
            scroll-snap-type: x mandatory; /* Enable snap scrolling */
            -webkit-overflow-scrolling: touch; /* Enable smooth scrolling on iOS */
        }
        .product-card {
            flex: 0 0 auto; /* Don't grow, don't shrink, stay fixed size */
            scroll-snap-align: start; /* Snap to start of each item */
            width: 30%;
            margin: 0 10px; /* Add space between cards */
            text-align: center;
            padding: 10px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
       .product-card img {
    width: 100%; /* Set image width to 100% of its container */
    height: auto; /* Maintain aspect ratio */
    border-bottom: 
;
        }
        .product-info {
            margin-top: 10px;
        }
    </style>
</head>
<body>
<?php include ('header.php');?>
<h1 align="center"> All About our Menus </h1>
    <section class="product">
        <div class="menu">
            <div class="product-card">
		<a href="pasta.php">
                <img src="pasta.jpg" alt="Image 1" height="400" width="300">
                <div class="product-info">
                    <h2 class="product-brand">Pasta</h2>
                </div>
            </div>
            <div class="product-card">
		<a href="sandwitch.php">
                <img src="sandwitch.jpg" alt="Image 2">
                <div class="product-info">
                    <h2 class="product-brand">Sandwitch</h2>
                </div>
            </div>
            <div class="product-card">
		<a href="pizza.php">
                <img src="pizza.jpg" alt="Image 3">
                <div class="product-info">
                    <h2 class="product-brand">Pizza</h2>
                </div>
            </div>
            <div class="product-card">
		<a href="Ricebowl.php">
                <img src="ricebowl.jpg" alt="Image 4">
                <div class="product-info">
                    <h2 class="product-brand">RiceBowl</h2>
                </div>
            </div>
            <div class="product-card">
		<a href="Burger.php">
                <img src="burger.webp" alt="Image 5">
                <div class="product-info">
                    <h2 class="product-brand">Burger</h2>
                </div>
            </div>
            <div class="product-card">
		<a href="coldcoffee.php">
                <img src="coldcoffee.jpg" alt="Image 6">
                <div class="product-info">
                    <h2 class="product-brand">Coffee</h2>
                </div>
            </div>
            <div class="product-card">
		<a href="mocktails.php">
	  <img src="mocktails.jpg" alt="Image 7">
                <div class="product-info">
                    <h2 class="product-brand">Mocktails</h2>
                </div>
            </div>
        </div>
    </section>
    <?php include ('Footer.php');?>

    <script>
        // JavaScript for Slider
        let container = document.querySelector('.menu');

        let isDown = false;
        let startX;
        let scrollLeft;

        container.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - container.offsetLeft;
            scrollLeft = container.scrollLeft;
        });
        container.addEventListener('mouseleave', () => {
            isDown = false;
        });
        container.addEventListener('mouseup', () => {
            isDown = false;
        });
        container.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - container.offsetLeft;
            const walk = (x - startX) * 3; // Adjust scrolling speed
            container.scrollLeft = scrollLeft - walk;
        });
    </script>
</body>
</html