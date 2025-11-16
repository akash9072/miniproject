<!DOCTYPE html>
<html>
<head>
    <title>ADMIN SIGN IN</title>
    <style>
        form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
			 font-size: 2em;
            text-align: center;
        }

body {
    font-family: Arial, sans-serif; 
    background-color: #ffffff;
    color: #000000; 
    line-height: 1.6;
}

h1, h2, h3, h4, h5, h6 {
    color: #000000; 
    margin-bottom: 15px;
}



input[type="submit"]:hover {
    background-color: #ffffff; 
    color: #000000; 
    border: 1px solid #000000;
}


input[type="submit"] {
	text-align: center;
            background-color: #000; 
            color: #fff; 
            border: none; 
            padding: 10px 20px; /* Padding around text */
            font-size: 16px; /* Font size */
            cursor: pointer; /* Pointer cursor on hover */
            border-radius: 5px; /* Rounded corners */
            transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth transitions */
        }
        input[type="reset"] {
            background-color: #000; 
            color: #fff; 
            border: none; 
            padding: 10px 20px; /* Padding around text */
            font-size: 16px; /* Font size */
            cursor: pointer; /* Pointer cursor on hover */
            border-radius: 5px; /* Rounded corners */
            transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth transitions */
        }
        input[type="text"]{
			padding: 10px 100px;}
			
			input[type="password"]{
			padding: 10px 100px;}
			
			
label {
            width: 150px; 
            margin-right: 10px;
        }
input[type="reset"]:hover {
    background-color: #ffffff; 
    color: #000000; 
    border: 1px solid #000000;
}
    </style>
</head>
<body>
	
    <form action="" method="post">
        <h2>SIGN IN</h2>
        <h3>Gadget Shop | Admin Log In</h3>
        <hr>
        <label>Username: </label>
        <input type="text" name="username" required /><br><br>
        <label>Password: </label>
        <input type="password" name="password" required /><br><br>
        <input type="submit" name="submit" value="LOGIN">
        <input type="reset" value="Cancel">
        
    </form>
 <?php
session_start();

// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "gadgetshop");

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']); 
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $qr = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $rl = mysqli_query($conn, $qr);
    
    if (mysqli_num_rows($rl) == 1) {
        $_SESSION['username'] = $username;
        header("Location: adminPortal.php"); 
        exit();
    } else {
        header("Location: adlog.php?error=Invalid username or password");
        exit();
    }
}

mysqli_close($conn);
?>

