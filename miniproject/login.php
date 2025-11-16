<!DOCTYPE html>
<html>
<head>
    <title>Sign IN</title>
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
.register-link {
        display: block;
        text-align: center;
        margin-top: 30px;}
.register-link a {
            color: #000; /* Black text */
            text-decoration: none; /* Remove underline */
            font-size: 16px; 
            font-weight: bold; /* Make it stand out */
           
        }

        .register-link a:hover {
            color: #555; /* Slight color change on hover */
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <form action="" method="post">
        <h2>SIGN IN</h2>
        <hr>
        <label>Username: </label>
        <input type="text" name="username" required /><br><br>
        <label>Password: </label>
        <input type="password" name="password" required /><br><br>
        <input type="submit" name="submit" value="LOGIN">
        <input type="reset" value="Cancel">
        
        <div class="register-link">
            Don't have an account? <a href="/miniproject/registery.php">Register Now!</a>
        </div>
    </form>
 <?php
 session_start();

// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "gadgetshop");

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}
 if(isset($_POST['submit']))
{
$username=$_POST['username'];
 $password =$_POST['password'];
 $qr="SELECT * FROM user WHERE username='$username' AND password='$password'";
$rl=mysqli_query($conn,$qr);
if (mysqli_num_rows($rl) == 1) {
	if ($password === $row['password'])
	     $row = mysqli_fetch_assoc($rl);
	     if ($password === $row['password'])
	     $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['username'] = $username;
        $_SESSION['usertype'] = $row['usertype'];
        header("Location: homepage.php"); 
    } else {
     
        echo" Invalid username or password";
    }
}

mysqli_close($conn);
?>
