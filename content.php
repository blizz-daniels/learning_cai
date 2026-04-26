<!DOCTYPE html>
<html>
<head>
    <title>Week Content</title>
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<h3 align="center"> Student Learning Content </h3>
<div class="container">
    <a href="index.php" class="btn btn-outline-primary mb-2"><-Go Back</a>
    <?php
    if (isset($_GET['week_id'])) {
        // Include the database connection file
        require_once 'db.php';

        $week_id = $_GET['week_id'];

        // Query to fetch content for the selected week
        $content_query = "SELECT * FROM learning_content WHERE week_id = " . $week_id;
        $content_result = $conn->query($content_query);
        
        if ($content_result->num_rows > 0) {
            while ($row = $content_result->fetch_assoc()) {
                echo '<div class="card mb-3  alert-info ">';
                echo '<div class="card-body ">';
                // echo '<h5 class="card-title">Topic: ' . $row['week_id'] . '</h5>';
                echo '<p class="card-text">Title: ' . $row['topic'] . '</p>';
                echo '<p class="card-text">Content: ' . $row['content'] . '</p>';
                if (!empty($row['audio_filepath'])) {
                    // Embed the audio file using an HTML audio element
                    echo '<audio controls>';
                    echo '<source src="' . $row['audio_filepath'] . '" type="audio/mpeg">';
                    echo 'Your browser does not support the audio element.';
                    echo '</audio>';
                } else {
                    echo '<p>No audio available for this content.</p>';
                }
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p>No content found for this week.</p>';
        }
    } else {
        echo '<p>Invalid week selection.</p>';
    }

    //     if ($content_result->num_rows > 0) {
    //         echo '<table class="table table-striped">';
    //         while ($row = $content_result->fetch_assoc()) {
    //             echo '<tr>';
    //             echo '<td>Week ID: ' . $row['week_id'] . '</td>';
    //             echo '<td>Content: ' . $row['content'] . '</td>';
    //             echo '</tr>';
    //             if (!empty($row['audio_filepath'])) {
    //                 echo '<tr>';
    //                 echo '<td colspan="2">';
    //                 // Embed the audio file using an HTML audio element
    //                 echo '<audio controls>';
    //                 echo '<source src="' . $row['audio_filepath'] . '" type="audio/mpeg">';
    //                 echo 'Your browser does not support the audio element.';
    //                 echo '</audio>';
    //                 echo '</td>';
    //                 echo '</tr>';
    //             }
    //         }
    //         echo '</table>';
    //     } else {
    //         echo '<p>No content found for this week.</p>';
    //     }
    // } else {
    //     echo '<p>Invalid week selection.</p>';
    // }





  


    
    ?>
</div>

<!-- Include Bootstrap JS and jQuery (Make sure to include the correct versions) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.min.js"></script>

</body>
</html>
