<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
     <style>
		 
          form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 400px;
            margin: 0 auto;
        } 
        h2 {
            text-align: center;
        }

body {
    font-family: Arial, sans-serif; 
    background-color: #ffffff;
    color: #000000; 
    line-height: 1.6;
}

/* Style headings */
h1, h2, h3, h4, h5, h6 {
    color: #000000; 
    margin-bottom: 15px;
}

h1 {
    font-size: 2.5em;
}

h2 {
    font-size: 2em;
}

h3 {
    font-size: 1.75em;
}
button {
    background-color: #000000; /* Black button */
    color: #ffffff; /* White text */
    border: none; /* Remove border */
    padding: 10px 20px; /* Padding */
    cursor: pointer; /* Pointer cursor */
    font-size: 1em; /* Font size */
}

input[type="submit"]:hover {
    background-color: #ffffff; 
    color: #000000; 
    border: 1px solid #000000;
}


.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px; 
}


input[type="submit"] {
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
			input[type="email"]{
			padding: 10px 100px;
			}
			
label {
            width: 150px; /* Fixed width for labels */
            margin-right: 10px; /* Space between label and input */
        }


    </style>
</head>
<body>
    <form action="" method="post">
        <h2>SIGN UP</h2>
        <hr>
        <div>
        <label>Username: </label>
        <input type="text" name="username" required /><br><br>
        </div>
        <div>
        <label>Password: </label>
        <input type="password" name="password" required /><br><br>
        </div>
        <div>
        <label>Email:      </label>
        <input type="email" name="email" required /><br><br>
        </div>
        <div>
        <label>First Name: </label>
        <input type="text" name="firstname" required /><br><br>
        </div>
        <div>
        <label>Last Name: </label>
        <input type="text" name="lastname" required /><br><br>
        </div>
        <div>
        <label for="phone_number">Phone Number:</label>
        <input type="text" id="phone_number" name="phone_number" required /><br><br>
        </div>
        <div>
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required><br><br>
        </div>
        <input type="submit" name="submit" value="Register">
        <input type="reset" value="Cancel">
    </form>
<script>
        function validateForm() {
            // Validate username
            var username = document.getElementById("username").value;
            if (username.length < 3) {
                alert("Username must be at least 3 characters long.");
                return false;
            }

            // Validate password
            var password = document.getElementById("password").value;
            if (password.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }

            // Validate email
            var email = document.getElementById("email").value;
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            // Validate phone number
            var phoneNumber = document.getElementById("phone_number").value;
            var phonePattern = /^[0-9]{10}$/;
            if (!phonePattern.test(phoneNumber)) {
                alert("Phone number must be 10 digits long.");
                return false;
            }

            // All validations passed
            return true;
        }
    </script>
    </script>
    <?php
    if (isset($_POST['submit'])) {
        
        $conn = mysqli_connect("localhost", "root", "", "gadgetshop");
        if (!$conn) {
            die('Couldn\'t connect: ' . mysqli_connect_error());
        }

        // Escape user inputs for security
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
        $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
        $address=$_POST['address'];
       
        $sql = "INSERT INTO user (username, password, email, firstname, lastname,address, phone_number) 
                VALUES ('$username', '$password', '$email', '$firstname', '$lastname', '$address','$phone_number')";
         $sqllog="INSERT INTO login(username,password)VALUES ('$username','$password')";
        if (!mysqli_query($conn, $sql)) {
            die('Error: ' . mysqli_error($conn));
        }
         if (!mysqli_query($conn, $sqllog)) {
            die('Error: ' . mysqli_error($conn));
        }
        echo "Enjoy Shopping!";

        
        mysqli_close($conn);
        header("Location: login.php");
        exit();
    }
    ?>
</body>
</html>

