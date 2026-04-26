<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
<?php
$conn = mysqli_connect("localhost","root", "","learning_mgt");
//$con = mysqli_connect('localhost','fizzyfit_fizzy', 'cD608xYGv&ew','fizzyfit_fizzy');

if(mysqli_connect_error()){
    echo "failed to connect to MySQL:" . mysqli_connect_error();
    
}

?>
</body>
</html>
