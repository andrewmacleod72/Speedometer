<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=2">
    <title>The Art Shop | Admin</title>
    <!-- Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Delete? -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
<!--Header-->
<header>
    <div id="logout_button" class="d-grid gap-2 d-md-flex justify-content-md-end">
        <form method="post" action="admin.php">
            <button class="btn btn-primary me-md-2" type="submit" name="logOut">Logout</button>
        </form>
    </div>
    <h1 id="mainHeader" class="display-1">The Art Shop | Admin</h1>
    <!--    navbar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="admin.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<!--PHP Database info-->
<?php
session_start();
//Connect to MySQL
$host = "devweb2024.cis.strath.ac.uk";// link
$user = "nkb22146";// username
$pass = "eegaiSun2mei";// MySQL password
$dbname = $user;
$conn = new mysqli($host, $user, $pass, $dbname);

//Error fields

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//log out handler

if (isset($_POST["logOut"])) {
    unset($_SESSION['userLoggedIn']);
    session_destroy();
    header("Location: admin.php");
    exit;
}


if (isset($_POST["submitAddPainting"]) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = []; // Holds errors
    //image validation
    if (isset($_FILES['imageUpload']) && is_uploaded_file($_FILES['imageUpload']['tmp_name'])) {
        $imageInfo = getimagesize($_FILES['imageUpload']['tmp_name']);
        if ($imageInfo) {
            $image = $conn->real_escape_string(file_get_contents($_FILES['imageUpload']['tmp_name']));
        } else {
            $errors[] = "Uploaded file is not a valid image.";
        }
    } else {
        $errors[] = "Image is required.";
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
        if ($conn->query($sql)){
            echo "Painting added successfully";
            header("Location: admin.php");
            exit;
        } else {
            echo "Painting failed to upload";
            echo "Error: " . $conn->error;
        }
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}

if (isset($_POST["removeOrder"])) {
    $orderID = $_POST["orderID"];
    $sql = "DELETE FROM `artOrders` WHERE `orderID` = $orderID";
    if ($conn->query($sql)) {
        header("Location: admin.php");
        exit;
    }
}

if (isset($_POST["password"]) && $_POST["password"] === "WeKnowTheGame24") {
    $_SESSION['userLoggedIn'] = true;
}

//If user is logged in then...
if (isset($_SESSION['userLoggedIn']) && $_SESSION['userLoggedIn'] === true) {
    $sql = "SELECT * FROM `artOrders`;";
    $result = $conn->query($sql);

    if (isset($_POST["removeOrder"])) {
        $orderID = $_POST["orderID"];
        $sql = "DELETE FROM `artOrders` WHERE `orderID` = $orderID";
        if ($conn->query($sql) === TRUE) {
            echo "Order removed successfully.";
            ?>
            <script> location.reload();</script>
            <?php
        } else {
            echo "Error removing order: " . $conn->error;
        }
}
    ?>
<!--    after correct password, rest of website here-->
<!--    Add painting form-->
<div id="addPainting" class="d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow-sm" style="max-width: 400px; width: 100%;">
    <form id="adminForm" method="post" enctype="multipart/form-data" action="admin.php">
        <h2 class="text-center mb-4">Add Painting</h2>
        <div class="mb-3">
        <p>Name
            <input class="form-control" type="text" name="name" placeholder="Enter name">
        </p>
        </div>
        <div class="mb-3">
        <p>Width
            <input class="form-control was-validated" type="number" min="0" name="width" placeholder="Enter width">
        </p>
        </div>
        <div class="mb-3">
        <p>Height
            <input class="form-control" type="number" min="0" name="height" placeholder="Enter height">
        </p>
        </div>
        <div class="mb-3">
        <p>Price(£)
            <input class="form-control" type="number" min="0" name="price" placeholder="Enter price">
        </p>
        </div>
        <div class="mb-3">
        <p>Description
            <input class="form-control" type="text" name="description" placeholder="Enter description">
        </p>
        </div>
        <div class="mb-3">
        <p>Upload image
            <input class="form-control" type="file" name="imageUpload">
        </p>
        </div>
        <div class="text-center">
        <button type="submit" name="submitAddPainting" class="btn btn-primary w-100">Submit Painting</button><!-- Submit form -->
        </div>
    </form>
    </div>
</div>
<!--    Order table-->
<h3>Orders</h3>
<table class="table table-striped table-hover">
    <thead>
    <tr>
        <th scope="col">Order ID</th>
        <th scope="col">Customer Name</th>
        <th scope="col">Address</th>
        <th scope="col">Phone Number</th>
        <th scope="col">Email</th>
        <th scope="col">Art ID</th>
        <th scope="col">Remove Order</th>
    </tr>
    </thead>
     <?php
//     Prints orders in rows with remove button - > removes order from website and database
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>" .
                "<th scope='col'>" . $row["orderID"] . "</th>" .
                "<td>" . $row["cusName"] . "</td>" .
                "<td>" . $row["cusAddress"] . "</td>" .
                "<td>" . $row["cusNumber"] . "</td>" .
                "<td>" . $row["cusEmail"] . "</td>" .
                "<td>" . $row["artID"] . "</td>" .
                "<td>" .
                "<form method='post' action='admin.php' style='display:inline;'>" .
                "<input type='hidden' name='orderID' value='" . $row["orderID"] . "'>" .
                "<button class='btn btn-danger' type='submit' name='removeOrder'>Remove</button>" .
                "</form>" .
                "</td>" .
                "</tr>";
        }
    } else {
        ?>
<!--            If no orders have been placed, the below h2 tag is displayed-->
        <h2 class="text-center mb-4">No current orders have been placed.</h2>
        <?php
    }
} else {
    ?>
        </table>
<!--    Login form displayed while user session isn't true (i.e when user isn't logged in)-->
    <div id="loginForm" class="d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow-sm" style="max-width: 400px; width: 100%;">
            <h2 class="text-center mb-4">Login</h2>
            <form action="admin.php" method="post">
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter password">
                </div>
                <div class="text-center">
                    <button type="submit" name="submitLogin" class="btn btn-primary w-100">Login</button>
                </div>
            </form>
        </div>
    </div>
        <?php
    }
    //Disconnect
    $conn->close();
    ?>
</body>
</html>