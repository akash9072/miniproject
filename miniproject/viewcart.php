<?php
session_start();

// Connect to the database
$con = mysqli_connect("localhost", "root", "", "gadgetshop");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];  // Assuming you've stored the user ID in the session after login

// Fetch cart items for the logged-in user
$cartQry = "SELECT p.productname, c.quantity, c.price, (c.quantity * c.price) AS total_price 
            FROM cart c 
            JOIN products p ON c.product_id = p.product_id 
            WHERE c.user_id = $user_id";
$cartResult = mysqli_query($con, $cartQry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
</head>
<body>
    <h1>Your Cart</h1>
    <?php
    if (mysqli_num_rows($cartResult) > 0) {
        echo "<table border='1'>";
        echo "<tr><th>Product</th><th>Quantity</th><th>Price</th><th>Total</th></tr>";
        $grandTotal = 0;
        while ($row = mysqli_fetch_assoc($cartResult)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['productname']) . "</td>";
            echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
            echo "<td>$" . htmlspecialchars($row['price']) . "</td>";
            echo "<td>$" . htmlspecialchars($row['total_price']) . "</td>";
            echo "</tr>";
            $grandTotal += $row['total_price'];
        }
        echo "<tr><td colspan='3'>Grand Total</td><td>$" . $grandTotal . "</td></tr>";
        echo "</table>";
    } else {
        echo "<p>Your cart is empty.</p>";
    }

    mysqli_close($con);
    ?>
    <a href="checkout.php">Proceed to Checkout</a>
</body>
</html>

