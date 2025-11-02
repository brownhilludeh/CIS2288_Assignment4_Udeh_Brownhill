<?php
/* 
 * addAlbum.php
 * @author Brownhill Udeh
 * Description: Displays a form for adding a new album.
 * @since 2025-10-31
 * @version 1.0
 * @copyright 2025 Brownhill Udeh - Holland College Assignment 4
 */

require_once('button.class.php');

$button = new Button("Submit Album");
?>

<!-- addAlbum.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="public/images/logo.jpg" type="image/x-icon">
    <title>Add Album:: Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="public/css/styles.css" />
</head>

<body>
    <div id="container">
        <div class="containerf">
            <h2>Add a New Music Album</h2>
            <p>Please fill in all the fields below to add an album.</p>

            <form action="process.php" method="post">
                <div class="mb-3">
                    <label for="title" class="form-label"><strong>Album Title:</strong></label>
                    <input type="text" class="form-control" id="title" name="title" placeholder="Enter album title">
                </div>

                <div class="mb-3">
                    <label for="artist" class="form-label"><strong>Artist:</strong></label>
                    <input type="text" class="form-control" id="artist" name="artist" placeholder="Enter artist name">
                </div>

                <div class="mb-3">
                    <label for="publisher" class="form-label"><strong>Publisher:</strong></label>
                    <input type="text" class="form-control" id="publisher" name="publisher" placeholder="Enter publisher">
                </div>

                <div class="mb-3">
                    <label for="genre" class="form-label"><strong>Genre:</strong></label>
                    <input type="text" class="form-control" id="genre" name="genre" placeholder="Enter genre">
                </div>

                <!-- Custom Fields -->
                <div class="mb-3">
                    <label for="albumYear" class="form-label"><strong>Custom Field 1:</strong></label>
                    <input type="text" class="form-control" id="albumYear" name="albumYear" placeholder="Enter album year">
                </div>

                <div class="mb-3">
                    <label for="recordLabel" class="form-label"><strong>Custom Field 2:</strong></label>
                    <input type="text" class="form-control" id="recordLabel" name="recordLabel" placeholder="Enter record label">
                </div>

                <!-- <input type="submit" value="Submit Album"> -->
                <?php echo $button->display(); ?>
            </form>
        </div>
    </div>
</body>

</html>