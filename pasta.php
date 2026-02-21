<?php include ('header.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Menus</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inside Café</title>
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
            flex-wrap: wrap;
            justify-content: space-around;
        }
        .menu-item {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 30%;
            margin: 20px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .menu-item img {
            width: 100%;
            height: auto;
            border-bottom: 1px solid #ddd;
            margin-bottom: 15px;
        }
        .menu-item h3 {
            margin: 0 0 10px;
        }
        .menu-item p {
            font-size: 14px;
            color: #555;
        }
        .price {
            font-size: 16px;
            color: #000;
            font-weight: bold;
            margin: 10px 0;
        }
        .add-to-cart {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .add-to-cart:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Pasta</h1>
        </div>
        <div class="menu">
            <div class="menu-item">
                <img src="p1.webp" alt="Food Item 1">
                <h3>Alfredo</h3>
                <p>An Italian pasta dish made using fresh pasta, vegetables, chicken pieces combined with butter, cream and cheese</p>
                <p class="price">₹195.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            <div class="menu-item">
                <img src="p2.webp" alt="Food Item 2">
                <h3>Arrabiata</h3>
                <p>Arrabiata Pasta is a popular Italian recipe that features a sauce made with spicy red chili peppers and tomatoes. .</p>
                <p class="price">₹199.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            <div class="menu-item">
                <img src="p3.jpg" alt="Food Item 3">
                <h3>Parma Rosso</h3>
                <p>A high protein recipe with a lovely salty Italian ham! Super simple, delicious and healthy</p>
                <p class="price">₹215.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
        </div>
    </div> 
    <p>Return to home - <a href="cakeshop.html" target="_blank">Home Page</a></p>
    <?php include ('footer.php');?>
</body>
</html>
