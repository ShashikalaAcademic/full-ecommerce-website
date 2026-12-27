<!DOCTYPE html>
<html>

<head>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <div class="col-12">
        <div class="row mt-1 mb-1">
            <div class="col-12 col-lg-4 offset-lg-1 align-self-start">

                <span class="text-lg-start label1"><b>Welcome</b> |

                    <?php
                    session_start();
                    if (isset($_SESSION["u"])) {
                        $data = $_SESSION["u"];
                    ?>
                        <?php echo $data["fname"]; ?>

                    <?php
                    } else {
                    ?>
                        <a href="index.php">Sing in or Register</a>

                    <?php
                    }

                    ?>


                </span> |
                <span class="text-lg-start label2">Help and Contact</span> |
                <span class="text-lg-start label2" onclick="signOut();">Sing Out</span>
            </div>

            <div class="col-12 col-lg-3 offset-lg-4 align-self-end" style="text-align: center;">
                <div class="row">
                    <div class="col-1 col-lg-3 mt-2">
                        <span class="text-lg-start label2">Sell</span>
                    </div>

                    <div class="col-12 col-lg-6 dropdown">
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton1" 
                            data-bs-toggle="dropdown-item" aria-expanded="false"> 
                            My eShop</button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-1 col-lg-3 ms-5 ms-lg-0 mt-1 cart-icon"></div>
                </div>
            </div>
        </div>
    </div>

    </div>
    <script src="bootstrap.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>