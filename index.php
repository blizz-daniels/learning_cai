<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>::Learning CAI</title>
</head>
<body>
<!DOCTYPE html>
<html>
<head>
    <title>Weeks and Contents</title>
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="custom_css/style.css">
</head>
<body>
<style>
body {
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
  background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 10)), url('images/lmsback1.webp');
  /*background: linear-gradient(to left, rgba(250,250,250,0.1)20%, rgba(255,255,255,0.6)), url('images/LASUED_MAINGATTE.jpg');*/
  background-size: cover;
  background-repeat: no-repeat;
  background-attachment: fixed;
  animation: fadeIn 4s ease-in-out;
}

@keyframes fadeIn {
  0% { opacity: 0; }
  100% { opacity: 1; }
}

.content {
  text-align: center;
  padding: 100px;
  color: white;
}
</style>

<div class=" row tittle mt-5">

<h3 style="color:white;"> <center>Simple Learning Management System (LMS) </center></h3>
<marquee ><p style="color: yellow;"><i> This LMS is created by Arubiewe Wasiu  Abiodun... </i></p></marquee>
</div>
<hr>

<div class="container mt-4">
<div class="row row-cols-1">
        <?php
        // Establish a database connection (change these settings as needed)
        $db_host = 'localhost';
        $db_user = 'root';
        $db_pass = '';
        $db_name = 'learning_mgt';

        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Query to fetch weeks
        $weeks_query = "SELECT id, week_name FROM weeks";
        $weeks_result = $conn->query($weeks_query);

        while ($week = $weeks_result->fetch_assoc()) {
            // Query to fetch content for the current week
            $content_query = "SELECT content FROM learning_content WHERE week_id = " . $week['id'];
            $content_result = $conn->query($content_query);
            $content = $content_result->fetch_assoc();

            // Display the Bootstrap card
            echo '
            <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">' . $week['week_name'] . '</h5> <br>  <br> 
                    <p class="card-text "><a href="mycontent.php?week_id=' . $week['id'] . '">View Learning Content</a></p>
                </div>
            </div>
        </div>
            ';
        }

        $conn->close();
        ?>
    </div>
</div>

<!-- Include Bootstrap JS and jQuery (Make sure to include the correct versions) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.min.js"></script>

</body>
</html>
