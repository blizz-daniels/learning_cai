<?php
	include("database.php");
	session_start();
	
	if(isset($_POST['submit']))
	{	
		$name = $_POST['fname'];
		$name = stripslashes($name);
		$name = addslashes($name);

		// $email = $_POST['email'];
		// $email = stripslashes($email);
		// $email = addslashes($email);
		//$full_name = "Arubiewe Wasiu Abiodun";

// Split the full name into an array of words
	$name_parts = explode(' ', $name);

// Access the second element of the array and convert it to lowercase
		$username = strtolower($name_parts[0]);
		
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$numberOfRandoms = 2;
		$randomLength = 4; // You can adjust the length as needed
		$generatedValues = [];

for ($i = 0; $i < $numberOfRandoms; $i++) {
    $randomString = '';
    $uniqueChars = [];

    while (strlen($randomString) < $randomLength) {
        $randomChar = $characters[rand(0, $charactersLength - 1)];

        // Check if the character is not already in the generated string
        if (!in_array($randomChar, $uniqueChars)) {
            $randomString .= $randomChar;
            $uniqueChars[] = $randomChar;
        }
	}
}

		$username = $username . "-" .  $randomString ;
		
		$password = $_POST['password'];
		$password = stripslashes($password);
		$password = addslashes($password);

		$college = $_POST['college'];
		$college = stripslashes($college);
		$college = addslashes($college);
		$str="SELECT user_name from user WHERE user_name='$username'";
		$result=mysqli_query($con,$str);
		
		if((mysqli_num_rows($result))>0)	
		{
            echo "<center><h3><script>alert('Sorry.. This username is already registered !!');</script></h3></center>";
            header("refresh:0;url=login.php");
        }
		else
		{
            $str="insert into user set name='$name',user_name='$username',pass='$password',college='$college'";
			if((mysqli_query($con,$str)))	
			echo "<center><h3><script>alert('Congrats.. You have successfully registered !!');</script></h3></center>";
			header('location: welcome.php?q=1');
		}
    }
?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>Register | Online Quiz System</title>
		<link rel="stylesheet" href="scripts/bootstrap/bootstrap.min.css">
		<link rel="stylesheet" href="scripts/ionicons/css/ionicons.min.css">
		<link rel="stylesheet" href="css/form.css">
        <style type="text/css">
            body{
                  width: 100%;
                  background: url(image/book.png) ;
                  background-position: center center;
                  background-repeat: no-repeat;
                  background-attachment: fixed;
                  background-size: cover;
                }
          </style>
	</head>

	<body>
		<section class="login first grey">
			<div class="container">
				<div class="box-wrapper">				
					<div class="box box-border">
						<div class="box-body">
							<center> <h5 style="font-family: Noto Sans;">Register to </h5><h4 style="font-family: Noto Sans;">Online Quiz System</h4></center><br>
							<form method="post" action="register.php" enctype="multipart/form-data">
                                <div class="form-group">
									<label>Enter Your Full Name:</label>
									<input type="text" name="fname" class="form-control" required />
								</div>

								<!-- <div class="form-group">
									<label>Enter Prefered  Name:</label>
									<input type="text" name="fname" class="form-control" required />
								</div> -->

								<!-- <div class="form-group">
									<label>Enter Your Email Id:</label>
									<input type="email" name="email" class="form-control" required />
								</div> -->
								<div class="form-group">
									<label>Enter Your Password:</label>
									<input type="password" name="password" class="form-control" required />
                                </div>
								<div class="form-group">
									<label>Enter Your College Name:</label>
									<input type="text" name="college" class="form-control" required />
								</div>
                                
								<div class="form-group text-right">
									<button class="btn btn-primary btn-block" name="submit">Register</button>
								</div>
								<div class="form-group text-center">
									<span class="text-muted">Already have an account! </span> <a href="login.php">Login </a> Here..
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>

		<script src="js/jquery.js"></script>
		<script src="scripts/bootstrap/bootstrap.min.js"></script>
	</body>
</html>