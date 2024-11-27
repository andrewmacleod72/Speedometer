<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=7">
    <!-- Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!--    <link rel="icon" type="image/png" href="faviconArt.png?v=5"> -->
    <title>The Art Shop | Home</title>
</head>

<body>
<!--Header-->
<header>
    <h1 id="mainHeader" class="display-1">The Art Shop</h1>

    <!--    navbar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!--Main Body of Website-->
<main>
    <p id="mainPara" class="lead">Browse our selection of paintings and please don't hesitate to order by clicking the order button below your desired art piece!</p>
    <section id="Gallery">
<!--        <h2>Art for Sale</h2>-->
        <div class="artContainer">
            <?php
            //Connect to MySQL
            $host = "devweb2024.cis.strath.ac.uk";// link
            $user = "nkb22146";// username
            $pass = "eegaiSun2mei";// MySQL password
            $dbname = $user;
            $conn = new mysqli($host, $user, $pass, $dbname);
            $itemsPerPage = 12;
            $errors = [];

            //Pagination
            $start = 0; // Start value for gallery
            $maxDisplayed = 12; // Max items displayed
            $sqlRows = "SELECT * FROM `art`";
            $records = $conn->query($sqlRows);
            $totalRows = $records->num_rows;
            $pages = ceil($totalRows / $maxDisplayed);

            if (isset($_GET['page-nr'])){
                $page = $_GET['page-nr'] -1;
                $start = $page * $maxDisplayed;
            }

            $sql = "SELECT * FROM `art` LIMIT $start, $maxDisplayed";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $totalSize = $row["width"] * $row["height"];
                    echo "<div class='artItem'>" .
                            "<h3>" . $row["artName"] . "</h3>" .
                            '<img class="img-fluid" alt="Art Piece" src="data:image/jpeg;base64,' . base64_encode($row['image']) . '"/>' .
                            "<h4>Date of completion: " . $row["dateOfComp"] . "</h4>" .
                            "<p>" . $row["description"] . "</p>" .
                            "<p>£" . $row["price"] . "</p>" .
                            "<button class='btn btn-success' id='orderArt' 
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
        <div class="pageInfo">
            <?php
            if (!isset($_GET['page-nr'])){
                $currentPage = 1;
            } else {
                $currentPage = $_GET['page-nr'];
            }

            ?>
            <h6 class="display-9">Showing <?php echo $currentPage?> of <?php echo $pages?></h6>
        </div>
        <nav aria-label="pagination_nav">
            <ul class="pagination">
    <?php
              if (isset($_GET['page-nr']) && $_GET['page-nr'] > 1){
                  ?>
                  <li class="page-item"><a class="page-link" href="?page-nr=<?php echo $_GET['page-nr'] - 1?>"><< Previous</a></li>
                      <?php
              }
              if (!isset($_GET['page-nr'])){
                ?>

        <li class="page-item"><a class="page-link" href="?page-nr=2">Next >></a></li>

        <?php
              } else {
                  if ($_GET['page-nr'] >= $pages){
                      ?>
            <?php
                  } else {
                      ?>
                      <li class="page-item"><a class="page-link" href="?page-nr=<?php echo $_GET['page-nr'] + 1?>">Next >></a></li>
            </ul>
        </nav>
            <?php
                  }
              }
            ?>
    </section>
</main>

<form id="orderForm" action="index.php" method="post">
    <div class="d-flex justify-content-center align-items-center">
        <div class="card m-5 p-4 shadow-sm" style="max-width: 70%; width: 100%;">
            <h2 class="text-center mb-4">Order Painting</h2>
            <div id="artInfo" class="text-center mb-4">
                <!--        Painting details auto added-->
            </div>
            <input type="hidden" name="artID" value=""> <!-- Pass the artID to the form -->
            <div class="row">
                <div class="col">
                    <label for="cusName">Name: </label>
                    <input class="form-control" type="text" name="cusName" placeholder="Enter your name.." required>
                </div>
                <div class="col">
                    <label for="cusEmail">Email: </label>
                    <input class="form-control" type="email" name="cusEmail" placeholder="Enter email.." required>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col">
                    <label for="postAddress">Address: </label>
                    <input class="form-control" type="text" name="postAddress" placeholder="Enter postal address.." required>
                </div>
                <div class="col">
                    <label for="cusPhone">Phone number: </label>
                    <input class="form-control" type="text" name="cusPhone" placeholder="Enter your phone number.." required>
                </div>
            </div>
            <div class="row mt-4">
                <input type="submit" class="btn btn-primary w-100" name="submitCost">
            </div>
        </div>
    </div>
</form>

<!--JavaScript-->
<script>
    //    Global variables
    const ORDER_BUTTONS = document.querySelectorAll("#orderArt");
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
                            <p>${artName}</p>
                            <p>£${artPrice}</p>
                            <p>${artDescription}</p>
                            <p>${artDate}</p>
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
        if (preg_match('/^\+?[0-9]{10,15}$/', $phone)) {
            // number validated
        } else {
            $errors[] = "Phone number is invalid.";
        }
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
            echo "<script>alert('Order placed successfully!')</script>";
        } else {
            echo "Order failed to place.";
        }
    } else {
        echo "<script>alert('Unfortunately you have got errors while completing the order form, please re-select painting and try again.')</script>";
    }
}

$conn->close();
?>

<!--Footer-->
<footer class="bg-body-tertiary text-center text-lg-start">
    <div class="text-center p-3" style="background-color: lightgray;">
        Created by Andrew Macleod © 2024 Copyright
    </div>
</footer>
</body>
</html>


