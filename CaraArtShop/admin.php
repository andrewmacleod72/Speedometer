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
$errors = []; // Holds errors

if (isset($_POST["password"]) && $_POST["password"] === "WeKnowTheGame24") {
    $_SESSION['admin_logged_in'] = true;
}

if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitCost'])) {
        if (isset($_FILES['imageUpload']) && is_uploaded_file($_FILES['imageUpload']['tmp_name']) && getimagesize($_FILES['imageUpload']['tmp_name'])) {
            $maxsize = 99999999;
            if ($_FILES['imageUpload']['size'] < $maxsize) {
                $image = file_get_contents($_FILES['imageUpload']['tmp_name']);
            } else {
                $errors[] = "Image file size exceeds the maximum limit.";
            }
        } else {
            $errors[] = "File is not a valid image";
        }

        // Validation checks:
        //          Name
        if (isset($_POST["name"]) && $_POST["name"] !== "") {
            $name = strip_tags($_POST["name"]);
        } else {
            $errors[] = "Name is required";
        }

        //            Width
        if (isset($_POST["width"]) && $_POST["width"] !== "") {
            $width = strip_tags($_POST["width"]);
            if ($width < 0 || $width > 10000) {
                $errors[] = "Width is either empty or invalid - must be between 0 - 10000 mm";
            }
        } else {
            $errors[] = "Width is required";
        }
        //            Height
        if (isset($_POST["height"]) && $_POST["height"] !== "") {
            $height = strip_tags($_POST["height"]);
            if ($height < 0 || $height > 10000) {
                $errors[] = "Height is either empty or invalid - must be between 0 - 10000 mm";
            }
        } else {
            $errors[] = "Height is required";
        }
        //            Price
        if (isset($_POST["price"]) && $_POST["price"] !== "") {
            $price = strip_tags($_POST["price"]);
            if ($price < 0) {
                echo "Price is either empty or invalid - must be greater than 0 pounds";
            }
        } else {
            $errors[] = "Price is required";
        }
        //            Description
        if (isset($_POST["description"]) && $_POST["description"] !== "") {
            $description = strip_tags($_POST["description"]);
        } else {
            $errors[] = "Description is required";
        }

        if (empty($errors)) {
            $date = date('Y-m-d H:i:s'); // current date
            $sql = "INSERT INTO `art` (`artName`, `dateOfComp`, `width`, `height`, `price`, `description`, `image`)" .
                " VALUES ('$name', '$date', '$width', '$height', '$price', '$description', '$image')";
            $conn->query($sql);
        } else {
            foreach ($errors as $error) {
                echo "<p style='color:red;'>$error</p>";
            }
        }
    }
} if (isset($_POST["password"]) && $_POST["password"] === "WeKnowTheGame24"){
    $sql = "SELECT * FROM `artOrders`;";
    $result = $conn->query($sql);

    ?>

<h2>Password correct</h2>
<!--    after correct password, rest of website here-->

<button id="add-painting" onclick="toggleAddPainting()">Add Painting</button>
<button id="remove-order">Remove Order</button>

<div id="popupAddPainting" class="overlay-container">
    <form id="adminForm" action="admin.php" method="post" enctype="multipart/form-data">
        <p>Name:
            <input type="text" name="name" placeholder="Enter name..">
        </p>
        <p>Width(mm):
            <input type="number" min="0" name="width" placeholder="Enter width..">
        </p>
        <p>Height(mm):
            <input type="number" min="0" name="height" placeholder="Enter height..">
        </p>
        <p>Price(£):
            <input type="number" min="0" name="price" placeholder="Enter price..">
        </p>
        <p>Description(x characters):
            <input type="text" name="description" placeholder="Enter description..">
        </p>
        <p>Upload image of art (x file size..):
            <input type="file" name="imageUpload">
        </p>
        <button type="submit" name="submitCost">Submit</button> <!-- Submit form -->
        <button type="button" name="submitCost" onclick="toggleAddPainting()">Close</button> <!-- Close form -->
    </form>
</div>
<script>
    function toggleAddPainting() {
        const overlay = document.getElementById('popupAddPainting');
        overlay.classList.toggle('show');
    }

    document.getElementById('adminForm').addEventListener('submit', function (event) {
        event.preventDefault();

        const formData = new FormData(this);
        fetch('admin.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.text())
            .then(data => {
                console.log(data);
                alert("Painting added successfully!");
                toggleAddPainting();
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

    function removeOrder(){
        let order = prompt("Please enter order ID you would like to remove.", "i.e 3");
        if (order == null || !Number. isInteger(order)){
            default: alert("Please enter order ID you would like to remove.");
        } else {
            return order;
        }
    }
</script>
<h3>Orders</h3>
<table>
    <tr>
        <th>orderID</th>
        <th>Customer Name</th>
        <th>Address</th>
        <th>Phone Number</th>
        <th>Email Address</th>
        <th>Art Piece ID</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>" .
                "<td>" . $row["orderID"] . "</td>" .
                "<td>" . $row["cusName"] . "</td>" .
                "<td>" . $row["cusAddress"] . "</td>" .
                "<td>" . $row["cusNumber"] . "</td>" .
                "<td>" . $row["cusEmail"] . "</td>" .
                "<td>" . $row["artID"] . "</td>" .
                "</tr>";
        }
    }
    } else {
        ?>
        <form action="admin.php" method="post">
            <input type="password" name="password">  <!-- change type to password -->
            <input type="submit">
        </form>
        <?php
    }
    if (removeOrder()) {
        $sqlDelete = "DELETE * FROM `artOrders` WHERE orderID =?;";
    }
    $result = $conn->query($sqlDelete);
    //Disconnect
    $conn->close();
    ?>
</body>
</html>