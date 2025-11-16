<html>
<head>
    <title>Product Categories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
        h2 {
            text-align: left;
            color: #333;
        }
      
       .category {
            display: inline-block; /* Display categories in a line */
            margin-right: 20px; /* Space between categories */
            padding: 10px 15px; /* Padding around category text */
            background-color: #fff; /* White background for categories */
            font-weight: bold; /* Bold text */
            color: #000; /* Black text color */
            text-decoration: none; /* Remove underline from links (if any) */
            border-radius: 5px; /* Rounded corners */
        }
        .category:hover {
            color: #fff; /* White text on hover */
            background-color: #000; /* Black background on hover */
        } 
    </style>
</head>
<body>

<h2 style="text-align:left;">Product Categories</h2>
</form>
<?php
$con=mysqli_connect("localhost","root","",'gadgetshop');
if(!$con)
{
die('could not connect'.mysqli_connect_error());
}
//ysql_select_db("gadgetshop",$con);
$qry="SELECT category_id, categoryname FROM category";
$result=mysqli_query($con,$qry);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Generate the link to the corresponding products page
        $categoryName = htmlspecialchars($row["categoryname"]);
        echo "<a href='products.php?category={$categoryName}' class='category'>{$categoryName}</a>";
    }
} else {
    echo "No categories found.";
}
mysqli_close($con);
?>
