<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "gadgetshop");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get product ID from the URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

// Validate product ID
if ($product_id <= 0) {
    die("Invalid product ID.");
}

// Fetch product details using prepared statements
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if a product was found
if ($result->num_rows === 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

// Fetch reviews for the product
$reviews_query = "SELECT * FROM reviews WHERE product_id = '$product_id'";
$reviews_result = mysqli_query($conn, $reviews_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<style>.product-detail {
    display: flex;
    flex-wrap: wrap; /* Allows items to wrap on small screens */
    margin-bottom: 20px;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.product-image {
    flex: 1; /* Allow the image section to take up space */
    max-width: 400px; /* Maximum width for the image */
}

.product-image img {
    width: 100%; /* Image takes full width of its container */
    border-radius: 8px;
}

.product-description {
    flex: 2; /* Allow the description section to take up more space */
    padding-left: 20px; /* Add some space between image and description */
}

h1 {
    margin-bottom: 20px;
}

p {
    margin-bottom: 20px;
}
body {
    background-color: #f4f4f4;
    color: #333;
    line-height: 1.6;
    padding: 20px;
}
label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}
input[type="number"], select, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}
input[type="submit"] {
    background: #333;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1em;
}
input[type="submit"]:hover {
    background: #555;
}
h2 {
    margin-top: 30px;
    border-bottom: 2px solid #ddd;
    padding-bottom: 10px;
    font-size: 1.5em;
}

ul {
    list-style: none;
    padding: 0;
}

li {
    background: #fff;
    padding: 10px;
    border-radius: 4px;
    margin-bottom: 10px;
    border: 1px solid #ddd;
}

strong {
    display: block;
    margin-bottom: 5px;
}

textarea {
    resize: vertical;
}
/* Navbar styles */
.navbar {
    background-color: #333; /* Background color of the navbar */
    padding: 10px 20px; /* Padding for navbar */
}

.navbar-container {
    display: flex; /* Flexbox for alignment */
    justify-content: space-between; /* Space between items */
    align-items: center; /* Center items vertically */
}

.navbar-logo {
    color: #fff; /* Logo text color */
    text-decoration: none; /* Remove underline */
    font-size: 24px; /* Logo font size */
}

.navbar-menu {
    list-style: none; /* Remove bullet points */
    padding: 0; /* Remove padding */
    margin: 0; /* Remove margin */
    display: flex; /* Flexbox for menu items */
}

.navbar-menu li {
    margin-left: 20px; /* Space between menu items */
}

.navbar-menu a {
    color: black; /* Link color */
    text-decoration: none; /* Remove underline */
    font-size: 18px; /* Font size for links */
   transition: color 0.3s; 
      font-family: Arial, sans-serif
            font-weight: bold; 
}

.navbar-menu a:hover {
	color: #ddd;
    text-decoration: none; 
}

</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['productname']); ?></title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>
<body>
<nav class="navbar">
    <div class="navbar-container">
        <a href="homepage.php" class="navbar-logo">GadgetShop</a>
        <ul class="navbar-menu">
            <li><a href="homepage.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
    </div>
</nav>
<div class="product-detail">
    <div class="product-image">
        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['productname']); ?>" width="400">
    </div>
    <div class="product-description">
        <h1><?php echo htmlspecialchars($product['productname']); ?></h1>
        <p>Description: <?php echo htmlspecialchars($product['description']); ?></p>
        <p>Price: $<?php echo htmlspecialchars($product['price']); ?></p>

        <!-- Add to Cart Form -->
        <form action="cart.php" method="post">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" id="quantity" value="1" min="1" required>
            <input type="submit" value="Add to Cart">
        </form>
    </div>
</div>

<h2>Reviews</h2>

<!-- Display Reviews -->
<?php if (mysqli_num_rows($reviews_result) > 0): ?>
    <ul>
        <?php while ($review = mysqli_fetch_assoc($reviews_result)): ?>
            <li>
                <strong>Rating: <?php echo $review['rating']; ?></strong><br>
                <?php echo $review['comment']; ?>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p>No reviews yet. Be the first to review this product!</p>
<?php endif; ?>

<!-- Review Submission Form -->
<h2>Submit a Review</h2>
<form action="review.php" method="post">
    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
    <label for="rating">Rating (1-5):</label>
    <select name="rating" id="rating" required>
        <option value="1">1 - Poor</option>
        <option value="2">2 - Fair</option>
        <option value="3">3 - Good</option>
        <option value="4">4 - Very Good</option>
        <option value="5">5 - Excellent</option>
    </select>
    <br>
    <label for="comment">Comment:</label><br>
    <textarea name="comment" id="comment" rows="4" cols="50" required></textarea>
    <br>
    <input type="submit" value="Submit Review">
</form>

</body>
</html>



<?php
// Close the database connection
mysqli_close($conn);
?>
