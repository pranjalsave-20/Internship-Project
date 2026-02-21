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
            <h1>Sandwich</h1>
        </div>
        <div class="menu">
            <div class="menu-item">
                <img src="veggrill.jpg" alt="Food Item 1">
                <h3>Veg Grill Sandwich</h3>
                <p>his Indian street food favorite is filled with spiced cilantro chutney and delicious vegetables, then grilled to perfection.</p>
                <p class="price">₹101.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            <div class="menu-item">
                <img src="vegcheese.webp" alt="Food Item 2">
                <h3>Veg Cheese Grill Sandwich</h3>
                <p>A grilled cheese sandwich is made by placing a cheese filling, often cheddar or American cheese, between two slices of bread, which is then heated until the bread browns and the cheese melts .</p>
                <p class="price">₹135.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            <div class="menu-item">
                <img src="melted.jpg" alt="Food Item 3">
                <h3>Melted Cheese Sandwich</h3>
                <p>The grilled cheese (sometimes known as a toasted sandwich or cheese toastie) is a hot cheese sandwich typically prepared by heating slices of cheese between slices of bread with a cooking fat such as butter or mayonnaise on a frying pan, griddle, or sandwich toaster, until the bread browns and the cheese melts.</p>
                <p class="price">₹195.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
<div class="menu-item">
                <img src="cheeseburst.jpg" alt="Food Item 2">
                <h3>Cheese Burst Sandwich</h3>
                <p>Our signature Cheese Burst Pizza is also made from the same finest quality 100% mozzarella cheese and it has a liquid filling that contains real cheddar cheese and other dairy products.</p>
                <p class="price">₹229.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
        </div>
    </div> 
    <p>Return to home - <a href="cakeshop.html" target="_blank">Home Page</a></p>
    <?php include ('footer.php');?>
</body>
</html>
