<?php

// Include album class
require_once('album.class.php');

// Include my custom validator method
require_once('utilities/validator.php');


?>
<!-- Display album details HTML -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="public/images/logo.jpg" type="image/x-icon">
    <title>Add Album:: Process Information</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="public/css/styles.css" />
</head>

<body>
    <div id="container">

    </div>
</body>

</html>
<?php

//check to see if the submit button was clicked
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate user input
    $_POST['title'] = dataValidator($_POST['title'], 'string');
    $_POST['artist'] = dataValidator($_POST['artist'], 'string');
    $_POST['publisher'] = dataValidator($_POST['publisher'], 'string');
    $_POST['genre'] = dataValidator($_POST['genre'], 'string');
    $_POST['albumYear'] = dataValidator($_POST['albumYear'], 'int');
    $_POST['recordLabel'] = dataValidator($_POST['recordLabel'], 'string');
}
// Simple validation
if (
    empty($_POST['title']) ||
    empty($_POST['artist']) ||
    empty($_POST['publisher']) ||
    empty($_POST['genre'])
) {
    echo "<p style='color:red;'>Please fill in all required fields.</p>";
    echo "<a href='addAlbum.php'>Go Back to Fix</a>";
    exit();
}

// Create new Album object
$album = new Album($_POST['title'], $_POST['artist'], $_POST['publisher'], $_POST['genre']);

// Use magic methods for custom fields
$album->__set('Album Year', $_POST['albumYear']);
$album->__set('Record Label', $_POST['recordLabel']);

// Display album details using __toString()
echo "<div id='container'>";
echo $album;
echo "<br><a href='addAlbum.php'>Add Another Album!</a>";
echo "</div>";
?>