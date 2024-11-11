<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=1">
    <title>The Art Shop | Admin</title>
</head>
<body>
<!--Header-->
<header>
    <h1>The Art Shop Admin</h1>
    <!--    navbar-->
    <nav>
        <button><a href="index.php">Home</a></button>
        <button><a href="admin.php">Admin</a></button>
    </nav>
</header>

<!--PHP Database info-->
<?php

//Connect to MySQL
$host = "devweb2024.cis.strath.ac.uk";// link
$user = "nkb22146";// username
$pass = "eegaiSun2mei";// MySQL password
$dbname = $user;
$conn = new mysqli($host, $user, $pass, $dbname);

if (isset($_POST["password"]) && $_POST["password"] === "WeKnowTheGame24") {

    // Variables

$name = "";
$width = "";
$height = "";
$price = 0;
$description = "";
$requested = date('Y-m-d H:i:s');

    function formCheck(){

    }

    function uploadToDatabase($conn){
        $sql = "INSERT INTO `art` (`artName`, `dateOfComp`, `width`, `height`, `price`, `description`, `image`)".
            " VALUES ('$name', '$requested', '$width', '$height', '$price', '$description', '$image')";

        $conn->query($sql);

    }



    $sql = "SELECT * FROM `artOrders`;";
    uploadToDatabase($conn);
    $result = $conn->query($sql);

    ?>
<h2>Password correct</h2>
<!--    after correct password, rest of website here-->

<button id="add-painting" onclick="toggleAddPainting()">Add Painting</button>
<button id="remove-order">Remove Order</button>

<div id="popupAddPainting" class="overlay-container">
    <form action="admin.php" method="post">
        <p>Name:
            <input type="text" name="name" placeholder="Enter name..">
        </p>
        <p>Width(m):
            <input type="text" name="width" placeholder="Enter width..">
        </p>
        <p>Height(m):
            <input type="text" name="height" placeholder="Enter height..">
        </p>
        <p>Price(£):
            <input type="number" name="price" placeholder="Enter price..">
        </p>
        <p>Description(x characters):
            <input type="text" name="description" placeholder="Enter description..">
        </p>
        <p>Upload image of art (x file size..):
            <input type="file" name="imageUpload">
        </p>
        <button type="submit" name="submitCost" onclick="toggleAddPainting()">Submit</button> <!-- Submit form -->
        <button type="button" name="submitCost" onclick="toggleAddPainting()">Close</button> <!-- Close form -->
    </form>
</div>

<script>
    function toggleAddPainting(){
        const overlay = document.getElementById('popupAddPainting');
            overlay.classList.toggle('show');
    }
</script>

<!--remove paining button?-->
<!--<button id="remove-painting"></button>-->

<table>
    <tr>
        <th>Width(m)</th>
        <th>Height(m)</th>
        <th>Postage</th>
        <th>Email</th>
        <th>Price (ex vat)</th>
        <th>Requested</th>
    </tr>



<?php
} else {
    ?>
<form action="admin.php" method="post">
    <input type="password" name="password">  <!-- change type to password -->
    <input type="submit">
</form>
<?php
}
//Disconnect
$conn->close();
?>
</body>
</html>