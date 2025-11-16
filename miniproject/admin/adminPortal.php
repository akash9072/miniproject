<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: adlog.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
	<style>
        .styled-link {
			
            color: black;            
            text-decoration:none;
            display: inline-block;   
            text-align: center;        
            margin: 10px 0;             
            padding: 40px;  
            font-size: 20px;
            font-weight: bold;
            background-color: #f0f0f8;
            border-radius: 10px;
            transition: background-color 0.3s;
            
        }
        .styled-link:hover {
            background-color: #e0e0e0; /* Change background color on hover */
            color: #000; 
		}
</style>
    <title>Admin Panel</title>
</head>
<body>
    <h1>Admin Portal | Welcome, <?php echo $_SESSION['username']; ?>!</h1>
     <h2>Manage:</h2>

      <a href="manage_categories.php" class="styled-link">Categories</a>
        <a href="manage_products.php" class="styled-link">Products</a>
       <a href="manage_orders.php" class="styled-link">Orders</a>
       <a href="manage_users.php" class="styled-link">Users</a>

</body>
</html>
