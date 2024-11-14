<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=4">
    <title>The Art Shop | Home</title>
</head>

<body>

<!--Header-->
<header>
    <h1>The Art Shop</h1>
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
$errors = []; // Holds errors
$itemsPerPage = 12;
?>

<!--Main Body of Website-->
<main>
    <p>Explanation paragraph.... Lorem ipsum dolor sit amet, consectetur adipisicing elit. A, beatae eum eveniet exercitationem in molestias similique. A, aliquam at debitis delectus ipsa magnam minima neque, officia provident repellat reprehenderit velit.</p>
    <section id="Gallery">
        <h2>Art for Sale</h2>
        <div class="artContainer">
        <?php
        $sql = "SELECT * FROM `art`;";
        $result = $conn->query($sql);


        if ($result->num_rows>0){
            while ($row = $result->fetch_assoc()){
                $image = $row["description"];
                $totalSize = $row["width"] * $row["height"];
                echo "<div class='artItem'>" .
                "<h3>".     $row["artName"]    . "</h3>".
                    '<img src="data:image/jpeg;base64,'.base64_encode($row['image']).'"/>' .
                "<h4>".     $row["width"]    ."</h4>".
                    "<h4>".     $row["height"]    ."</h4>".
                    "<h4>Total size(x*x): ".     $totalSize    ."</h4>".
                    "<h4>Date of completion: ".     $row["dateOfComp"]    ."</h4>".
                "<p>".      $row["description"]    ."</p>".
                    "<button id='orderArt'>Order!</button>".
                    "</div>";
            }
        }
        ?>
            <br>
    </section>
</main>

<!--JavaScript-->
<script>
    function orderArt(){

    }
</script>

<!--Footer-->
<footer>
<!--    temp-->
</footer>
</body>
</html>


