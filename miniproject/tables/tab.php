<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die('Couldn\'t connect: ' . mysqli_error($conn));
}

// Create the database if it doesn't exist
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS gadgetshop");

// Select the database
mysqli_select_db($conn, "gadgetshop");

// SQL query to create 'login' table
$q = "CREATE TABLE IF NOT EXISTS login (
    login_id INT NOT NULL PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(30) NOT NULL
)";


// SQL query to create 'user' table
$r = "CREATE TABLE IF NOT EXISTS user (
    user_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NOT NULL
)";
$p="INSERT INTO user (username, password, email, firstname, lastname, phone_number, address) 
VALUES ('admin', 'password123', 'admin@example.com', 'Admin', 'User', '1234567890', '123 Admin St')";


// SQL query to create 'category' table
$t="CREATE TABLE IF NOT EXISTS category (
    category_id INT NOT NULL PRIMARY KEY,
    categoryname VARCHAR(30) NOT NULL,
    description VARCHAR(50) NOT NULL)";

//insert data to 'category' table    
$g = "INSERT INTO category(category_id, categoryname, description) VALUES (3, 'MOBILE_PHONES', 'latest smartphones in the market')";
$lp = "INSERT INTO category(category_id, categoryname, description) VALUES (4, 'LAPTOPS', 'latest laptops in the market')";
$op = "INSERT INTO category(category_id, categoryname, description) VALUES (5, 'SMART_WATCHES', 'latest smartWatches in the market')";
$ko = "INSERT INTO category(category_id, categoryname, description) VALUES (6, 'EARPODS', 'latest tws in the market')";


// SQL query to create 'products' table
$w = "CREATE TABLE IF NOT EXISTS products (
    product_id INT NOT NULL PRIMARY KEY,
    category_id INT NOT NULL,
    productname VARCHAR(50) NOT NULL,
    description VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES category(category_id)
)";
$sql="INSERT INTO products (product_id, category_id, productname, description, price, image_url)
VALUES 
(1, 1, 'Google Pixel', 'Display of 6 inch,16GB processor,256GB RAM', 99.99, '/miniproject
/img/Googlepixel.png'),
(2, 1, 'RealMe 13', 'Display of 5 inch,8GB processor,256GB Storage', 15000, '/miniproject/img/Realme.jpg'),
(3, 1, 'VivoX', 'Snapdragon Processor,16GB processor,512GB Storage', 20000, '/miniproject/img/VivoX.jpg'),
(4, 1, 'Oppo Ultra', 'Snapdragon Processor,12GB processor,256GB Storage', 30000, '/miniproject/img/oppoUltra.jpg'),
(5, 1, 'Samsung Galaxy', 'Snapdragon Processor,12GB processor,256GB Storage', 50000, '/miniproject/img/samsungGalaxy.jpg'),
(6, 1, 'Apple Iphone', 'Apple Processor,8GB processor,1TB Storage', 30000, '/miniproject/img/iphone.jpg'),
(7, 1, 'Oneplus', 'Snapdragon Processor,16GB processor,512GB Storage', 10000, '/miniproject/img/oneplus.jpg'),
(8, 1, 'Nothing Phone', 'MediaTek Processor,8GB processor,256GB Storage', 50000, '/miniproject/img/nothing.jpg'),
(9, 2, 'Apple Macbook', 'Apple Processor, 8GB Memory, 256GB Storage', 30000, '/miniproject/img/mac.jpg'),
(10, 2, 'Samsung Book', 'Nvidia Processor, 32GB Memory, 256GB Storage', 20000, '/miniproject/img/samsungbook.jpg'),
(11, 2, 'Acer Aspire', 'Intel Processor, 8GB Memory, 256GB Storage', 15000, '/miniproject/img/acer.jpg'),
(12, 2, 'Lenovo Ideapad', 'Intel Processor, 16GB Memory, 512GB Storage', 22000, '/miniproject/img/lenovo.jpg'),
(13, 2, 'Asus Vivobook', 'Intel Processor, 16GB Memory, 256GB Storage', 15000, '/miniproject/img/asus.jpg'),
(14, 2, 'Acer Aspire', 'Intel Processor, 8GB Memory, 256GB Storage', 15000, '/miniproject/img/acer.jpg'),
(15, 2, 'HP Victus', 'Intel Processor, 16GB Memory, 1TB Storage', 9000, '/miniproject/img/victus.jpg'),
(16, 5, 'Galaxy Watch', 'Call function, fitness, touchscreen', 8000, '/miniproject/img/galaxyWatch.jpg'),
(17, 5, 'Apple Watch', 'Aluminum case, fitness, retina display', 10000, '/miniproject/img/applewatch.jpg'),
(18, 5, 'Google Watch', 'Fitness tracking, stainless steel case', 5000, '/miniproject/img/pixelwatch.jpg'),
(19, 6, 'Apple Airpods', 'Noise cancellation, spacial audio', 12000, '/miniproject/img/airpods.jpg'),
(20, 6, 'Galaxy Buds', 'Active noise cancellation, Gyro sensor', 7000, '/miniproject/img/gbuds.jpg')";


// SQL query to create 'orders' table
$i="CREATE TABLE IF NOT EXISTS orders (
    order_id INT NOT NULL PRIMARY KEY,
    product_id INT NOT NULL,
    category_id INT NOT NULL,
    quantity INT  NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    FOREIGN KEY (category_id) REFERENCES category(category_id))";
 
// SQL query to create 'payments' table
$a= "CREATE TABLE IF NOT EXISTS payments (
    payment_id INT NOT NULL PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    amount DECIMAL(10, 2) NOT NULL,
    card VARCHAR(50) NOT NULL,
    cardno VARCHAR(16) NOT NULL,
    cvv VARCHAR(4) NOT NULL,
    expiry_date DATE NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (user_id) REFERENCES user(user_id)
)";
// SQL query to create 'wishlist' table
$o= "CREATE TABLE IF NOT EXISTS wishlist (
    wishlist_id INT NOT NULL PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(user_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
)";
// SQL query to create 'reviews' table
$v = "CREATE TABLE IF NOT EXISTS reviews (
    review_id INT NOT NULL PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    comment VARCHAR(255) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    FOREIGN KEY (user_id) REFERENCES user(user_id)
)";
// SQL query to create 'cart' table
$b = "CREATE TABLE IF NOT EXISTS cart (
    cart_id INT NOT NULL PRIMARY KEY,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(product_id)
)";

// Execute the queries
if (!mysqli_query($conn, $q)) {
    die('Error creating login table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $r)) {
    die('Error creating user table: ' . mysqli_error($conn));
}

if (!mysqli_query($conn, $t)) {
    die('Error creating products table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $w)) {
    die('Error creating login table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $i)) {
    die('Error creating login table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $a)) {
    die('Error creating login table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $o)) {
    die('Error creating login table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $v)) {
    die('Error creating login table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $b)) {
    die('Error creating table: ' . mysqli_error($conn));
}

if (!mysqli_query($conn, $p)) {
    die('Error creating  table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $g)) {
    die('Error creating table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $lp)) {
    die('Error creating table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $op)) {
    die('Error creating  table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $ko)) {
    die('Error creating table: ' . mysqli_error($conn));
}
if (!mysqli_query($conn, $sql)) {
    die('Error creating  table: ' . mysqli_error($conn));
}
// Success message
echo "Table created successfully";

// Close the connection
mysqli_close($conn);
?>
