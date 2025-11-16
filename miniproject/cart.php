<?php
session_start();

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Connect to the database
$con = mysqli_connect("localhost", "root", "", "gadgetshop");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['Add_to_Cart'])) {
    
    $product_id = mysqli_real_escape_string($con, $_POST['product_id']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    $user_id = $_SESSION['user_id']; 
    // Check if the product is already in the cart for this user
    $checkcartqry = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $checkcartresult = mysqli_query($con, $checkcartqry);

    if (mysqli_num_rows($checkcartresult) > 0) {
        // If product already exists in cart, update quantity
        $updateQry = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id";
        mysqli_query($con, $updateQry);
    } else {
        // If product is not in the cart, insert a new row
        $insertQry = "INSERT INTO cart ( product_id, quantity, price,user_id,) VALUES ( $product_id, $quantity, $price,$user_id)";
        mysqli_query($con, $insertQry);
    }

    header("Location: viewcart.php");  // Redirect to view cart after adding
    exit();
}

mysqli_close($con);
?>

