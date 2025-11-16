<?php
$con = mysqli_connect("localhost", "root", "", "gadgetshop");
if (!$con) {
    die('Could not connect: ' . mysqli_connect_error());
}

// Fetch categories
$qry = "SELECT category_id, categoryname FROM category";
$result = mysqli_query($con, $qry);

$selectedCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

if ($result->num_rows > 0) {
    echo "<h2 style='text-align:left;'>Product Categories</h2>";
    while ($row = $result->fetch_assoc()) {
        $categoryId = htmlspecialchars($row["category_id"]);
        $categoryName = htmlspecialchars($row["categoryname"]);
        
        // Highlight selected category and only show products for that category
        if ($selectedCategoryId == $categoryId) {
            echo "<a href='products.php?category_id={$categoryId}' class='category' style='font-weight:bold;'>{$categoryName}</a> ";
        } else {
            echo "<a href='products.php?category_id={$categoryId}' class='category'>{$categoryName}</a> ";
        }
    }
} else {
    echo "No categories found.";
}

echo "<br><br>"; // Add some spacing between categories and products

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
