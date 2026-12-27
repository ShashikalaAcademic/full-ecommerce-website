<?php

require "connection.php";



?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Watchlist | eShop</title>

    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="resources/logo.svg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">


</head>

<body>
    <?php require "header.php";
    if (isset($_SESSION["u"])) {

        $mail = $_SESSION["u"]["email"];

    ?>

        <div class="container-fluid">
            <div class="row">

                <div class="col-12">
                    <div class="row">
                        <div class="col-12 border border-1 border-secondary rounded mb-3 mt-3 ">
                            <div class="row">

                                <div class="col-12">
                                    <label class="form-label fs-1 fw-bold">Watchlist &hearts; </label>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <hr class="hr-break-1">
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="offset-0 offset-lg-2 col-12 col-lg-6 mb-3 ">
                                            <input type="text" class="form-control" placeholder="Search in watchlist">
                                        </div>

                                        <div class="col-12 col-lg-2 d-grid mb-3 ">
                                            <button class="btn btn-outline-primary">Search</button>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 col-lg-12">
                                    <hr class="hr-break-1">
                                </div>
                                <div class="col-11 col-lg-2 border border-start-0 border-top-0 border-bottom-0 border-end border-primary">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Watchlist</li>
                                        </ol>
                                    </nav>
                                    <nav class="nav nav-pills flex-column">
                                        <a class="nav-link active" aria-current="page" href="#">Active</a>
                                        <a class="nav-link" href="#">My watchlist</a>
                                        <a class="nav-link" href="#">My cart</a>
                                        <a class="nav-link disabled">Recently View</a>
                                    </nav>
                                </div>


                                <?php

                                $products = Database::search(("SELECT * FROM `watchlist` WHERE `user_email`='" . $mail . "' "));
                                $productCount = $products->num_rows;

                                if ($productCount == 0) {
                                ?>
                                    <!-- no items -->
                                    <div class="col-12 col-lg-9 ">
                                        <div class="row">
                                            <div class="col-12 emptyview"></div>
                                            <div class="col-12 text-center">
                                                <label class="form-label fs-1 fw-bolder mb-3">
                                                    You have no item in your watchlist yet.
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- no items -->



                                <?php

                                } else {
                                ?>


                                    <div class="col-12 col-lg-9">
                                        <div class="row g-2">

                                        

                                            <div class="card mb-3 mx-0 mx-lg-2  col-12">
                                                <div class="row g-0">
                                                    <div class="col-md-4">

                                                        <img src="resources/mobile image/xperia_10.jpg" class="img-fluid rounded-start">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div class="card-body">
                                                            <h5 class="card-title">Xperia 10</h5>


                                                            <span class="fw-bold text-black-50">Colour : Pacific Blue</span>&nbsp;

                                                            <br />&nbsp;<span class="fw-bold text-black-50">Condition : Brand New</span>

                                                            <br />
                                                            <span class="fw-bold text-black-50 fs-5">Price : </span>&nbsp;
                                                            <span class="fw-bold text-black-50 fs-5">150000</span>
                                                            <br />
                                                            <span class="fw-bold text-black-50 fs-5">Seller : Shashikala madumali</span>&nbsp;
                                                            <br />
                                                            <span class="fw-bold text-black-50 fs-5"> </span>&nbsp;
                                                            <br />
                                                            <span class="fw-bold text-black-50 fs-5"></span></span>&nbsp;


                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 mt-4">
                                                        <div class="card-body d-grid">
                                                            <a href="#" class="btn btn-outline-success mb-2">Buy now</a>
                                                            <a href="#" class="btn btn-outline-warning mb-2">Add Cart</a>
                                                            <a href="#" class="btn btn-outline-danger mb-2" onclick="deleteFromwWatchlist(<?php  echo $product['id']?>);">Remove</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                <?php
                                }




                                ?>







                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>
        </div>
        </div>
        </div>
        </div>
        <?php require "footer.php"; ?>

        <script src="bootstrap.bundle.js"></script>
        <script src="bootstrap.js"></script>
        <script src="script.js"></script>
</body>

</html>
<?php

    } else {
        echo "you have sign in first.";
    }
?>