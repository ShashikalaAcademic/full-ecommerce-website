<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cart | eShop</title>

    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="resources/logo.svg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php require "header.php"; ?>

            <div class="col-12 py-2 " style="background-color: #E3E5E4;">

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Cart</li>
                    </ol>
                </nav>

            </div>

            <div class="col-12 border border-1 border-secondary rounded mb-3">
                <div class="row">
                    <div class="col-12">
                        <label class="form-label fw-bold fs-1">Basket <i class="bi bi-cart3 fs-2"></i></label>
                    </div>

                    <div class="col-12 col-lg-6">
                        <hr class="hr-break-1">
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-lg-6 offset-0 offset-lg-2 mb-3">
                                <input type="text" class="form-control" placeholder="Search in Basket..." />
                            </div>
                            <div class="col-12 col-lg-2 d-grid mb-3">
                                <button class="btn btn-outline-primary">Search</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <hr class="hr-break-1">
                    </div>
                    <!-- empty -->
                    <!-- <div class="col-12">
                        <div class="row">
                            <div class="col-12 emptycart"></div>
                            <div class="col-12 text-center mb-2">
                                <label class="form-label fs-1">You Have no items in your basket...</label>
                            </div>
                            <div class="offset-0 offset-lg-4 col-12 col-lg-4 d-grid mb-4">
                                <a href="" class="btn btn-primary fs-3">Start Shopping</a>
                            </div>

                        </div>
                    </div> -->

                    <!-- empyt -->

                    <!-- have products -->

                    <div class="col-1 col-lg-8 ms-4">
                        <div class="row">
                            <div class="card mb-3 mx-0 col-12">
                                <div class="row g-0">
                                    <div class="col-md-12 mt-3 mb-3">
                                        <div class="row">
                                            <div class="col-12">
                                                <span class="fw-bold text-black-50 fs-5">Seller :</span>&nbsp;
                                                <span class="fw-bold text-black fs-5">Shashikala madumali</span>&nbsp;
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="col-md-4 ">

                                        <img src="resources/mobile image/iphone12.jpg" class="img-fluid rounded-start" style="max-width: 200px;">
                                    </div>
                                    <div class="col-md-5">
                                        <div class="card-body">

                                            <h3 class="card-title">Apple iphone 12</h3>

                                            <span class="fw-bold text-black-50">Colour : Black</span> &nbsp; |

                                            &nbsp; <span class="fw-bold text-black-50">Condition : Brand New</span>
                                            <br>
                                            <span class="fw-bold text-black-50 fs-5">Price :</span>&nbsp;
                                            <span class="fw-bold text-black fs-5">Rs.175000.00</span>
                                            <br>
                                            <span class="fw-bold text-black-50 fs-5">Quantity :</span>&nbsp;
                                            <input type="number" class="mt-3 border border-2 border-secondary fs-4 fw-bold px-3 cardqtytext" value="xxxxxxxxxxxxxxxxxxxxxxxxxx">
                                            <br><br>
                                            <span class="fw-bold text-black-50 fs-5">Delivery Fee :</span>&nbsp;
                                            <span class="fw-bold text-black fs-5">Rs.250.00</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card-body d-grid">
                                            <a class="btn btn-outline-success mb-2">Buy Now</a>
                                            <a class="btn btn-outline-danger mb-2">Remove</a>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="col-md-12 mt-3 mb-3">
                                        <div class="row">
                                            <div class="col-6 col-md-6">
                                                <span class="fw-bold fs-5 text-black-50">Requested Total <i class="bi bi-info-circle"></i></span>
                                            </div>
                                            <div class="col-6 col-md-6 text-end">
                                                <span class="fw-bold fs-5 text-black-50">Rs.175250.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- have products -->
                    <div class="col-12 col-lg-3 ms-4">
                        <div class="row">

                            <div class="col-12">
                                <label class="form-label fs-3 fw-bold">Summary</label>
                            </div>

                            <div class="col-12">
                                <hr />
                            </div>

                            <div class="col-6 mb-3">
                                <span class="fs-6 fw-bold">items (2)</span>
                            </div>

                            <div class="col-6 text-end mb-3">
                                <span class="fs-6 fw-bold">Rs. 200000.00</span>
                            </div>

                            <div class="col-6">
                                <span class="fs-6 fw-bold">Shipping</span>
                            </div>

                            <div class="col-6 text-end ">
                                <span class="fs-6 fw-bold">Rs. 250.00</span>
                            </div>

                            <div class="col-12 mt-3">
                                <hr />
                            </div>

                            <div class="col-6 mt-2">
                                <span class="fs-4 fw-bold">Total</span>
                            </div>

                            <div class="col-6 text-end mt-2">
                                <span class="fs-6 fw-bold">Rs. 200250.00</span>
                            </div>

                            <div class="col-12 mt-3 mb-3 d-grid ">
                                <button class="btn btn-primary fs-5 fw-bold">CHECKOUT</button>
                            </div>

                        </div>
                    </div>


                </div>
            </div>





            <?php require "footer.php"; ?>

        </div>
    </div>



    <script src="script.js"></script>
</body>

</html>