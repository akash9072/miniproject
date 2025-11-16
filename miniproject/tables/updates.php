<?php
// Step 1: Connect to the database
$conn = mysqli_connect("localhost", "root", "", "gadgetshop");

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Step 2: Write the ALTER TABLE query
$sql = "ALTER TABLE user MODIFY user_id INT NOT NULL AUTO_INCREMENT";
$o = "ALTER TABLE login MODIFY login_id INT NOT NULL AUTO_INCREMENT";
$l = "ALTER TABLE category MODIFY category_id INT NOT NULL AUTO_INCREMENT";
$dl = "ALTER TABLE reviews MODIFY review_id INT NOT NULL AUTO_INCREMENT";
$dx = "ALTER TABLE cart MODIFY cart_id INT NOT NULL AUTO_INCREMENT";
$alt = "
    ALTER TABLE cart
    ADD user_id INT NOT NULL,
    ADD CONSTRAINT fk_user_id FOREIGN KEY (user_id) REFERENCES user(user_id);
";

// Step 3: Execute the query
if (mysqli_query($conn, $sql)) {
    echo "user_id column modified to AUTO_INCREMENT successfully";
} else {
    // Handle query failure
    echo "Error: " . mysqli_error($conn);
}
if (mysqli_query($conn, $o)) {
    echo "user_id column modified to AUTO_INCREMENT successfully";
} else {
    // Handle query failure
    echo "Error: " . mysqli_error($conn);
}
if (mysqli_query($conn, $l)) {
    echo "user_id column modified to AUTO_INCREMENT successfully";
} else {
    // Handle query failure
    echo "Error: " . mysqli_error($conn);
}
if (mysqli_query($conn, $dl)) {
    echo "user_id column modified to AUTO_INCREMENT successfully";
} else {
    // Handle query failure
    echo "Error: " . mysqli_error($conn);
}
if (mysqli_query($conn, $dx)) {
    echo "user_id column modified to AUTO_INCREMENT successfully";
} else {
    // Handle query failure
    echo "Error: " . mysqli_error($conn);
}
if (mysqli_query($conn, $alt)) {
    echo "table modified successfully";
} else {
    // Handle query failure
    echo "Error: " . mysqli_error($conn);
}
if (mysqli_query($conn, $sj)) {
    echo "table modified successfully";
} else {
    // Handle query failure
    echo "Error: " . mysqli_error($conn);
}
// Step 4: Close the connection
mysqli_close($conn);
?>
