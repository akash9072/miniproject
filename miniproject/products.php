<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Categories</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS file -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: left;
            color: #333;
            margin-bottom: 20px;
        }

        .category {
            display: inline-block;
            margin-right: 15px;
            padding: 10px 15px;
            background-color: #000;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .category:hover {
            background-color: #0056b3;
        }

        .product {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s;
        }

        .product img {
            width: 100%;
            max-width: 200px;
            height: auto;
        }

        .product:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .product h4 {
            margin: 10px 0;
            color: #333;
        }

        .product p {
            margin: 5px 0;
            color: #666;
        }

        .add-to-cart {
            background-color: black;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .add-to-cart:hover {
            background-color: black;
        }

        .no-products {
            color: #ff0000;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
	<?php
$con = mysqli_connect("localhost", "root", "", "gadgetshop");
if (!$con) {
    die('Could not connect: ' . mysqli_connect_error());
}
$category = isset($_GET['category']) ? mysqli_real_escape_string($con, $_GET['category']) : '';
// Fetch categories
$qry = "SELECT category_id, categoryname FROM category";
$result = mysqli_query($con, $qry);
if ($result->num_rows > 0) {
    echo "<h2 style='text-align:left;'>Product Categories</h2>";
    while ($row = $result->fetch_assoc()) {
        $categoryId = htmlspecialchars($row["category_id"]);
        $categoryName = htmlspecialchars($row["categoryname"]);
        echo "<a href='products.php?category_id={$categoryId}' class='category'>{$categoryName}</a> ";
    }
} else {
    echo "No categories found.";
}

echo "<br><br>"; // Add some spacing between categories and products

// Get selected category
$selectedCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

// Fetch products based on the selected category
$whereClause = "";
if ($selectedCategoryId) {
    $whereClause = " WHERE category_id = $selectedCategoryId"; // Use category ID to filter
}

$allProductsQry = "SELECT * FROM products" . $whereClause; // Update the SQL query
$allProductsResult = mysqli_query($con, $allProductsQry);

if ($allProductsResult && $allProductsResult->num_rows > 0) {
    while ($productRow = $allProductsResult->fetch_assoc()) {
        echo "<div class='product'>"; // Start product div
        echo "<a href='productdetails.php?product_id=" . htmlspecialchars($productRow['product_id']) . "'>";
        echo '<img src="' . htmlspecialchars($productRow['image_url']) . '" alt="' . htmlspecialchars($productRow['productname']) . '" style="width: 100%; height: auto;">';
        echo "</a>"; // Close the link
        echo "<h4>" . htmlspecialchars($productRow["productname"]) . "</h4>"; // Product name
        echo "<p>" . htmlspecialchars($productRow["description"]) . "</p>"; // Product description
        echo "<p>Price: $" . htmlspecialchars($productRow["price"]) . "</p>"; // Product price
        echo "<form action='cart.php' method='post'>"; // Add form for adding to cart
        echo "<input type='hidden' name='product_id' value='" . htmlspecialchars($productRow['product_id']) . "'>";
        echo "<input type='hidden' name='price' value='" . htmlspecialchars($productRow['price']) . "'>";
        
        echo "<button type='submit' class='add-to-cart'>Add to Cart</button>"; // Styled button
        echo "</form>";
        echo "</div>"; // Close product div
    }
} else {
    echo "<p class='no-products'>No products found.</p>";
}

mysqli_close($con);
?>


