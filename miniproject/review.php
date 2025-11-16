<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "gadgetshop");

if (!$con) {
    die('Could not connect: ' . mysqli_connect_error());
}

// Get the product ID from the URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['user_id'])) {
		 $product_id = $_POST['product_id'];
        $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session
        $rating = intval($_POST['rating']);
        $comment = mysqli_real_escape_string($con, $_POST['comment']);

        // Insert the review into the database
        $insert_query = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ('$product_id', '$user_id', '$rating', '$comment')";
        if (mysqli_query($con, $insert_query)) {
            echo "Review submitted successfully!";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    } else {
        echo "You must be logged in to submit a review.";
    }
}

// Fetch existing reviews for the product
$reviews_query = "SELECT r.rating, r.comment, u.username FROM reviews r JOIN user u ON r.user_id = u.user_id WHERE r.product_id = '$product_id'";
$reviews_result = mysqli_query($con, $reviews_query);
 header("Location: products.php");
?>



