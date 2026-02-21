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
            <h1>Rice Bowls</h1>
        </div>
        <div class="menu">
            <div class="menu-item">
                <img src="korean.webp" alt="Food Item 1">
                <h3>Korean </h3>
                <p>Bibimbap is one of the most well known Korean dishes. A rice bowl topped with all sorts of seasoned sautéed vegetables, marinated meat (usually beef), a fried egg sunny side up, finished with a sprinkle of sesame and generous dollop of a sweet-spicy-savoury Bibimbap sauce</p>
                <p class="price">₹195.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            <div class="menu-item">
                <img src="RB.jpg" alt="Food Item 2">
                <h3>Asian Fried Rice</h3>
                <p>To give your dish that signature fried rice taste, you'll need to drizzle in sesame oil and soy sauce, but feel free to use as much or as little as you wish. You can even mix in things like garlic powder, ginger root, or Sriracha sauce and chili pepper for a bit of a kick..</p>
                <p class="price">₹199.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            <div class="menu-item">
                <img src="mex.jpg" alt="Food Item 3">
                <h3>Mexican Rice</h3>
                <p>One of the main differences between these two rice dishes is that Mexican rice is fluffier and tends not to stick together. Whilst Spanish Rice is known for that rich yellow color, Mexican Rice is best known for its reddish orange hue that it gets from being cooked with cumin.</p>
                <p class="price">₹192.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
<div class="menu-item">
                <img src="pot.jpg" alt="Food Item 2">
                <h3>Veg Pot Rice</h3>
                <p>Use an earthen pot, add the cooked rice in the pot and add the gravy along with its veggies, garnish with some freshly chopped spring onion greens and cook on low flame for 5-10 minutes, it’s the same way we make for assembling biryani.  In case you don’t find an earthen pot, you can do the same layering part in a pan and cover it with a lid, rest everything remains the same.</p>
                <p class="price">₹279.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
        </div>
    </div> 
    <p>Return to home - <a href="cakeshop.html" target="_blank">Home Page</a></p>
    <?php include ('footer.php');?>

</body>
</html>
