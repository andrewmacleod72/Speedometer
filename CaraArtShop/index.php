<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=5">
    <!--    <link rel="icon" type="image/png" href="faviconArt.png?v=5"> -->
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
$itemsPerPage = 12;
$errors = [];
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

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $totalSize = $row["width"] * $row["height"];
                    echo "<div class='artItem'>" .
                            "<h3>" . $row["artName"] . "</h3>" .
                            '<img src="data:image/jpeg;base64,' . base64_encode($row['image']) . '"/>' .
                            "<h4>Date of completion: " . $row["dateOfComp"] . "</h4>" .
                            "<p>" . $row["description"] . "</p>" .
                            "<p>£" . $row["price"] . "</p>" .
                            "<button class='orderArt' 
                                data-id='" . $row['artID'] . "'
                                data-name='" . $row['artName'] . "'
                                data-price='" . $row['price'] . "'
                                data-description='" . htmlspecialchars($row['description']) . "'
                                data-date='" . $row['dateOfComp'] . "'>
                             Order!
                            </button>" .
                        "</div>";
                }
            }
            ?>
        </div>
        <br>
    </section>
</main>

<form id="orderForm" action="index.php" method="post">
    <div id="artInfo">
<!--        Painting details auto added-->
    </div>
    <br>
    <input type="hidden" name="artID" value=""> <!-- Pass the artID to the form -->
    <p>Name:
        <input type="text" name="cusName" placeholder="Enter your name..">
    </p>
    <p>Phone Number:
        <input type="text" name="cusPhone" placeholder="Enter your phone number..">
    </p>
    <p>Email:
        <input type="text" name="cusEmail" placeholder="Enter email..">
    </p>
    <p>Postal Address:
        <input type="text" name="postAddress" placeholder="Enter postal address..">
    </p>
    <p>
        <input type="submit" name="submitCost">
    </p>
</form>

<!--JavaScript-->
<script>
    //    Global variables
    const ORDER_BUTTONS = document.querySelectorAll(".orderArt");
    const FORM = document.getElementById("orderForm");
    const ART_INFO = document.getElementById("artInfo");
    const ART_ID_INPUT = FORM.querySelector("input[name='artID']");

    FORM.style.display = "none"; // Initially hidden.

    // Functions
    function Order(event) {
        const button = event.target;

        // Get painting details
        const artID = button.getAttribute("data-id");
        const artName = button.getAttribute("data-name");
        const artPrice = button.getAttribute("data-price");
        const artDescription = button.getAttribute("data-description");
        const artDate = button.getAttribute("data-date");

        ART_ID_INPUT.value = artID;

        // Info to display in div
        ART_INFO.innerHTML = `
                            <p>Name: ${artName}</p>
                            <p>Price: £${artPrice}</p>
                            <p>Description: ${artDescription}</p>
                            <p>Date of Completion:${artDate}</p>
`;
        // Displays form
        FORM.style.display = "block";
        window.scrollTo({ top: FORM.offsetTop, behavior: "smooth" }); // Scrolls down to the form
    }
    ORDER_BUTTONS.forEach(button => {
        button.addEventListener("click", Order); // Event listener for button "Order!"
    });
</script>

<!--UPLOADING ORDER TO DATABASE-->
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST'){

//    name validation
    if (isset($_POST["cusName"]) && $_POST["cusName"] !== "") {
        $name = strip_tags($_POST["cusName"]);
    } else {
        $errors[] = "Name is required";
    }

//    phone number validation
    if (isset($_POST["cusPhone"]) && $_POST["cusPhone"] !== "") {
        $phone = strip_tags($_POST["cusPhone"]);
    } else {
        $errors[] = "Phone number is required.";
    }


//    address validation
    if (isset($_POST["postAddress"]) && $_POST["postAddress"] !== "") {
        $address = strip_tags($_POST["postAddress"]);
    } else {
        $errors[] = "Name is required";
    }

//    email validation
    $email = strip_tags(isset($_POST["cusEmail"]) && ($_POST["cusEmail"] !== "") ? $_POST["cusEmail"] : "");
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    //ArtID
    $artID = $_POST["artID"];
    if (empty($errors)){
        $sql = "INSERT INTO `artOrders` (`cusName`, `cusAddress`, `cusNumber`, `cusEmail`, `artID`)".
            " VALUES ('$name', '$address', '$phone', '$email', '$artID')";
        $result = $conn->query($sql);
        if ($result){
            echo "Order placed";
        } else {
            echo "Order failed to place.";
        }
    } else {
        echo "You have errors";
    }
}

$conn->close();
?>

<!--Footer-->
<footer>
    <h5>Caras Art Shop</h5>
    <p>Created by Andrew Macleod</p>
</footer>
</body>
</html>


