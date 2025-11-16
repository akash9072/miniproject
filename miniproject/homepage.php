<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <style>
        /* Your existing styles go here */
        .banner {
            position: relative;
            text-align: center;
            color: white;
        }

        .banner img {
            width: 100%;
            height: auto;
        }

        .banner-text {
            position: absolute;
            top: 33%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        h1 {
            font-size: 4rem;
            margin: 0;
        }

        h2 {
            text-align: left;
            color: #333;
        }

        p {
            font-size: 1.5rem;
        }

        .banner-2 {
            background-color: #333;   
            color: white;             
            font-size: 24px;          
            text-align: center;        
            padding: 15px 0;           
            margin-bottom: 20px;        
            border-radius: 5px;       
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); 
        }

        .banner-2:hover {
            background-color: #555; 
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4); 
        }

        .category {
            display: inline-block; /* Display categories in a line */
            margin-right: 20px; /* Space between categories */
            padding: 10px 40px; /* Padding around category text */
            background-color: #fff; /* White background for categories */
            font-weight: bold; /* Bold text */
            color: #000; /* Black text color */
            text-decoration: none; /* Remove underline from links (if any) */
            border-radius: 5px; /* Rounded corners */
        
             transition: all 0.3s ease;
            
        }

        .category:hover {
            background-color: #333; 
            color: #fff; 
        }

        .styled-img:hover {
            transform: scale(1.1); /* Slight zoom effect */
            box-shadow: 8px 8px 15px rgba(0, 0, 0, 0.7); /* Enhanced shadow on hover */
        }

        .product-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .product {
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            margin: 10px;
            width: 200px; /* Fixed width for uniformity */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            text-align: center;
        }
      .product h4 {
    font-size: 1.3 rem; 
    margin: 10px 0; /* Spacing around product names */}
    
        .product img {
            width: 100%;
            height: auto;
            max-height: 150px;        
     
        }

        .product:hover {
            transform: scale(1.05);
            border-color: #999;
            
   
        }

        .no-products {
            color: #ff0000;
            text-align: center;
        }
.navbar {
            position: absolute; /* Position the navbar */
            left: 20px; /* Position from the left edge */
            top: 20px; /* Position from the top edge */
            background-color: transparent; /* Make the background transparent */
            padding: 10px; /* Padding around the links */
            /* Remove border styles */
        }

        .navbar a {
            color: black; /* Set text color to white */
            text-decoration: none; /* Remove underline */
            margin-left: 15px; /* Space between links */
            padding: 8px 15px; /* Padding around the links */
            border-radius: 3px; /* Rounded corners for links */
            transition: background-color 0.3s; /* Smooth background change */
        }

        .navbar a:first-child {
            margin-left: 0; /* Remove margin for the first link */
        }

        .navbar a:hover {
            background-color: rgba(255, 255, 255, 0.2); /* Light hover effect */}
     .cart-icon {
    position: fixed;  /* Fix the icon to the top-right */
    top: 29px;        /* Adjust this value to control the vertical position */
    right: 35px;      /* Adjust this value to control the horizontal position */
    font-size: 24px;  /* Adjust the icon size */
       /* Cart icon color */
    text-decoration: none; /* Remove underline */
    z-index: 1000;    /* Ensures the icon is always on top */
}

.cart-icon:hover {
    color: #555;      /* Change color on hover */
}
.add-to-cart {
    background-color:#000; ; /* Green background */
    color: #fff; /* White text */
    border: none; /* No border */
    border-radius: 5px; /* Rounded corners */
    padding: 10px 15px; /* Padding around text */
    cursor: pointer; /* Pointer cursor on hover */
    font-size: 1rem; /* Font size */
    transition: background-color 0.3s, transform 0.3s; /* Transition effects */
}

.add-to-cart:hover {
    background-color: #444; /* Darker green on hover */
    transform: scale(1.05); /* Slight zoom effect on hover */
}

.add-to-cart:active {
	background-color: #222;
    transform: scale(0.95); /* Slight shrink effect when clicked */
}



    </style>
</head>
<body>
	<a href="cart.php" class="cart-icon">
        <img src="/miniproject/img/cart.jpg" alt="Cart" style="width: 24px; height: 24px;">
    </a>
	<div class="navbar">
        <a href="homepage.php">Home</a>
        <a href="registery.php">Register</a>
        <a href="login.php">Login</a>
    </div><br><br><br>
    
    <h1>Hello, <?php echo $_SESSION['username']; ?>!</h1>
    <div class="banner">
        <img src="https://images.pexels.com/photos/4523062/pexels-photo-4523062.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Banner Image">
        <div class="banner-text">
            <h1>Welcome to Our Store</h1>
            <p>Get The Latest Gadgets Here!</p>
        </div>
    </div>

    <div class="banner-2">Categories</div>
    <div>
      
            
            <img class="styled-img" src="/miniproject/img/google.jpg" width="180" style="border: 2px solid black; margin: 10px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5); border-radius: 10px;">
            <img class="styled-img" src="/miniproject/img/macbook.jpeg" width="200" height="150" style="border: 2px solid black; margin: 10px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5); border-radius: 10px;">
            <img class="styled-img" src="/miniproject/img/sawatch.jpg" width="180" height="150" style="border: 2px solid black; margin: 10px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5); border-radius: 10px;">
            <img class="styled-img" src="/miniproject/img/galaxyBuds.jpg" width="180" height="150" style="border: 2px solid black; margin: 10px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5); border-radius: 10px;">
     <br><br>

        <?php
$con=mysqli_connect("localhost","root","",'gadgetshop');
if(!$con)
{
die('could not connect'.mysqli_connect_error());
}
//ysql_select_db("gadgetshop",$con);
$qry="SELECT category_id, categoryname FROM category";
$result=mysqli_query($con,$qry);
if($result->num_rows>0){
	

while($row = $result->fetch_assoc()) {
	     $categoryId = $row["category_id"];
        $categoryName = htmlspecialchars($row["categoryname"]);
        
        echo "<a href='products.php?category={$categoryName}' class='category'>{$categoryName}</a>";
        
        
    
    }
  
} else {
    echo "No categories found.";
}
?>
<div class="banner-2">
            All Products
        </div>
        
     
<div class="product-container">
    <?php
    // Fetch all products
    $allProductsQry = "SELECT * FROM products";
    $allProductsResult = mysqli_query($con, $allProductsQry);

    if ($allProductsResult && $allProductsResult->num_rows > 0) {
        while ($productRow = $allProductsResult->fetch_assoc()) {
            echo "<div class='product'>";
            echo "<h4>" . htmlspecialchars($productRow["productname"]) . "</h4>";
            echo "<a href='productdetails.php?product_id=" . htmlspecialchars($productRow['product_id']) . "'>";
            echo '<img src="' . htmlspecialchars($productRow['image_url']) . '" alt="' . htmlspecialchars($productRow['productname']) . '" style="width: 100%; height: auto;">';
            echo "</a>"; // Close the link
            echo "<h4>" . htmlspecialchars($productRow["productname"]) . "</h4>";
            echo "<p>" . htmlspecialchars($productRow["description"]) . "</p>";
            echo "<p>Price: $" . htmlspecialchars($productRow["price"]) . "</p>";
            echo "<form action='cart.php' method='post'>"; // Add form for adding to cart
            echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($productRow['product_id']) . "'>";
            echo "<input type='hidden' name='price' value='" . htmlspecialchars($productRow['price']) . "'>";
            
            echo "<button type='submit' class='add-to-cart'>Add to Cart</button>"; // Styled button
            echo "</form>";
            echo "</div>";
        }
    } else {
        echo "<p class='no-products'>No products found.</p>";
    }
    ?>

</div>

