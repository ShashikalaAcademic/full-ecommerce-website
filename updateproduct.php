<?php

require "connection.php";

session_start();

$product = $_SESSION["p"];

if (isset($product)) {

?>

    <!DOCTYPE html>
    <html>

    <head>
        <title>eShop | Update Product</title>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="icon" href="resources/logo.svg" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="style.css">
    </head>

    <body>

        <div class="container-fluid">
            <div class="row gy-3">
                <div class="col-12">
                    <div class="col-12 mb-2">
                        <h3 class="h2 text-center text-primary">Product Update</h3>
                    </div>

                    <div class="col-lg-12">
                        <div class="row">

                            <span class="text-danger h5" id="msg"></span>
                            <span class="text-primary fw-bold h5" id="msg2"></span>

                            <div class="col-12 col-lg-4">
                                <div class="row">

                                    <div class="col-12">
                                        <label class="form-lable lbl1">Select Product Category</label>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <select class="form-select" id="ca" disabled>

                                            <?php

                                            $category = Database::search("SELECT * FROM `category` WHERE `id`='" . $product["category"] . "'");
                                            $cd = $category->fetch_assoc();

                                            ?>
                                            <option value="0"><?php echo $cd["name"]; ?></option>

                                            <?php

                                            $rs = Database::search("SELECT * FROM `category`");
                                            $n = $rs->num_rows;

                                            for ($x = 0; $x < $n; $x++) {

                                                $d = $rs->fetch_assoc();

                                            ?>

                                                <option value="<?php echo $d["id"]; ?>"><?php echo $d["name"]; ?></option>

                                            <?php

                                            }

                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-4">
                                <div class="row">

                                    <div class="col-12">
                                        <label class="form-lable lbl1">Select Product Brand</label>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <select class="form-select" id="br" disabled>
                                            <?php

                                            $brandmodel11 = Database::search("SELECT * FROM model_has_brand WHERE `id`='" . $product["model_has_brand"] . "'");
                                            $cd = $brandmodel11->fetch_assoc();
                                            $br = Database::search("SELECT * FROM `brand` WHERE `id`='" . $cd["brand_id"] . "'");
                                            $brand = $br->fetch_assoc();


                                            ?>
                                            <option value="<?php echo $brand["id"]; ?>"><?php echo $brand["name"]; ?></option>

                                            <?php

                                            $rs = Database::search("SELECT * FROM `brand`");
                                            $n = $rs->num_rows;

                                            for ($x = 0; $x < $n; $x++) {

                                                $d = $rs->fetch_assoc();

                                            ?>

                                                <option value="<?php echo $d["id"]; ?>"><?php echo $d["name"]; ?></option>

                                            <?php

                                            }

                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-4">
                                <div class="row">

                                    <div class="col-12">
                                        <label class="form-lable lbl1">Select Product Model</label>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <select class="form-select" id="mo" disabled>
                                            <?php

                                            $md = Database::search("SELECT * FROM `model` WHERE `id`='" . $cd["model_id"] . "'");
                                            $model = $md->fetch_assoc();

                                            ?>
                                            <option value="<?php echo $model["id"]; ?>"><?php echo $model["name"]; ?></option>

                                            <?php

                                            $rs = Database::search("SELECT * FROM `model`");
                                            $n = $rs->num_rows;

                                            for ($x = 0; $x < $n; $x++) {

                                                $d = $rs->fetch_assoc();

                                            ?>

                                                <option value="<?php echo $d["id"]; ?>"><?php echo $d["name"]; ?></option>

                                            <?php

                                            }

                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr class="hr-break-1" />

                            <div class="col-12 mb-3">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label lbl1">Add a Title to your Product</label>
                                    </div>
                                    <div class="offset-lg-2 col-12 col-lg-8">
                                        <input class="form-control" type="text" id="ti" value="<?php echo $product["title"]; ?>" />
                                    </div>
                                </div>
                            </div>

                            <hr class="hr-break-1" />

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 col-lg-4">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label lbl1">Select Product Condition</label>
                                            </div>
                                            <?php
                                            $cond = $product["condtion_id"];
                                            $rs4 = Database::search("SELECT * FROM `condition` WHERE `id`='" . $cond . "'");
                                            $cond = $rs4->fetch_assoc();
                                            ?>
                                            <div class="offset-1 col-11 col-lg-3 ms-5 form-check">
                                                <input class="form-check-input" type="radio" value="<?php echo $cond["id"]; ?>" name="flexRadioDefault" id="bn" checked />
                                                <label class="form-check-label" for="bn">
                                                    <?php echo $cond["name"]; ?>
                                                </label>
                                            </div>
                                            <?php
                                            $cond = $product["condtion_id"];
                                            $rss4 = Database::search("SELECT * FROM `condition` WHERE `id`!='" . $cond . "'");
                                            $n4 = $rs4->num_rows;

                                            for ($i = 1; $i <= $n4; $i++) {
                                                $cond2 = $rss4->fetch_assoc();

                                            ?>
                                                <div class="offset-1 col-11 col-lg-3 ms-5 form-check">
                                                    <input class="form-check-input" type="radio" value="<?php echo $cond2["id"]; ?>" name="flexRadioDefault" id="us" />
                                                    <label class="form-check-label" for="us">
                                                        <?php echo $cond2["name"]; ?>
                                                    </label>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label lbl1">Select Product Colour</label>
                                            </div>

                                            <?php

                                            if ($product["colour_id"] == 1) {
                                            ?>
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr1" checked disabled />
                                                            <label class="form-check-label" for="clr1">
                                                                Gold
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr2" disabled />
                                                            <label class="form-check-label" for="clr2">
                                                                Silver
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr3" disabled />
                                                            <label class="form-check-label" for="clr3">
                                                                Graphite
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr4" disabled />
                                                            <label class="form-check-label" for="clr4">
                                                                Pacific Blue
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr5" disabled />
                                                            <label class="form-check-label" for="clr5">
                                                                Jet Black
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr6" disabled />
                                                            <label class="form-check-label" for="clr6">
                                                                Rose Gold
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }

                                            ?>

                                            <?php

                                            if ($product["colour_id"] == 2) {
                                            ?>
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr1" disabled />
                                                            <label class="form-check-label" for="clr1">
                                                                Gold
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr2" checked disabled />
                                                            <label class="form-check-label" for="clr2">
                                                                Silver
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr3" disabled />
                                                            <label class="form-check-label" for="clr3">
                                                                Graphite
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr4" disabled />
                                                            <label class="form-check-label" for="clr4">
                                                                Pacific Blue
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr5" disabled />
                                                            <label class="form-check-label" for="clr5">
                                                                Jet Black
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr6" disabled />
                                                            <label class="form-check-label" for="clr6">
                                                                Rose Gold
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }

                                            ?>

                                            <?php

                                            if ($product["colour_id"] == 3) {
                                            ?>
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr1" disabled />
                                                            <label class="form-check-label" for="clr1">
                                                                Gold
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr2" disabled />
                                                            <label class="form-check-label" for="clr2">
                                                                Silver
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr3" checked disabled />
                                                            <label class="form-check-label" for="clr3">
                                                                Graphite
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr4" disabled />
                                                            <label class="form-check-label" for="clr4">
                                                                Pacific Blue
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr5" disabled />
                                                            <label class="form-check-label" for="clr5">
                                                                Jet Black
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr6" disabled />
                                                            <label class="form-check-label" for="clr6">
                                                                Rose Gold
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }

                                            ?>

                                            <?php

                                            if ($product["colour_id"] == 4) {
                                            ?>
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr1" disabled />
                                                            <label class="form-check-label" for="clr1">
                                                                Gold
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr2" disabled />
                                                            <label class="form-check-label" for="clr2">
                                                                Silver
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr3" disabled />
                                                            <label class="form-check-label" for="clr3">
                                                                Graphite
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr4" checked disabled />
                                                            <label class="form-check-label" for="clr4">
                                                                Pacific Blue
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr5" disabled />
                                                            <label class="form-check-label" for="clr5">
                                                                Jet Black
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr6" disabled />
                                                            <label class="form-check-label" for="clr6">
                                                                Rose Gold
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }

                                            ?>

                                            <?php

                                            if ($product["colour_id"] == 5) {
                                            ?>
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr1" disabled />
                                                            <label class="form-check-label" for="clr1">
                                                                Gold
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr2" disabled />
                                                            <label class="form-check-label" for="clr2">
                                                                Silver
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr3" disabled />
                                                            <label class="form-check-label" for="clr3">
                                                                Graphite
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr4" disabled />
                                                            <label class="form-check-label" for="clr4">
                                                                Pacific Blue
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr5" checked disabled />
                                                            <label class="form-check-label" for="clr5">
                                                                Jet Black
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr6" disabled />
                                                            <label class="form-check-label" for="clr6">
                                                                Rose Gold
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }

                                            ?>

                                            <?php

                                            if ($product["colour_id"] == 6) {
                                            ?>
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr1" disabled />
                                                            <label class="form-check-label" for="clr1">
                                                                Gold
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr2" disabled />
                                                            <label class="form-check-label" for="clr2">
                                                                Silver
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr3" disabled />
                                                            <label class="form-check-label" for="clr3">
                                                                Graphite
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr4" disabled />
                                                            <label class="form-check-label" for="clr4">
                                                                Pacific Blue
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr5" disabled />
                                                            <label class="form-check-label" for="clr5">
                                                                Jet Black
                                                            </label>
                                                        </div>
                                                        <div class="offset-1 offset-lg-0 col-5 col-lg-4 form-check">
                                                            <input class="form-check-input" type="radio" name="clrRadio" id="clr6" checked disabled />
                                                            <label class="form-check-label" for="clr6">
                                                                Rose Gold
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }

                                            ?>


                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4">
                                        <div class="row">
                                            <label class="form-label lbl1">Add Product Quantity</label>
                                            <input class="form-control" type="number" value="<?php echo $product["qty"] ?>" min="0" id="qty" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="hr-break-1" />

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label lbl1">Cost per Item</label>
                                        </div>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text">Rs.</span>
                                            <input type="text" class="form-control" aria-label="Amount (to the nearest rupee)" value="<?php echo $product["price"] ?>" id="cost">
                                            <span class="input-group-text">.00</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label lbl1">Approved Payment Methods</label>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="offset-2 col-2 pm1"></div>
                                                <div class="col-2 pm2"></div>
                                                <div class="col-2 pm3"></div>
                                                <div class="col-2 pm4"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="hr-break-1" />

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label lbl1">Delivery Costs</label>
                                        </div>

                                        <div class="col-12 col-lg-3 offset-lg-1">
                                            <label class="form-label">Delivery Costs Within Colombo</label>
                                        </div>

                                        <div class="col-12 col-lg-7">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">Rs.</span>
                                                <input type="text" class="form-control" aria-label="Amount (to the nearest rupee)" value="<?php echo $product["delivery_fee_colombo"] ?>" id="dwc">
                                                <span class="input-group-text">.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6">
                                    <div class="row mt-lg-4">
                                        <div class="col-12"></div>
                                        <div class="col-12 col-lg-3 offset-lg-1">
                                            <label class="form-label">Delivery Costs Outof Colombo</label>
                                        </div>

                                        <div class="col-12 col-lg-7">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">Rs.</span>
                                                <input type="text" class="form-control" aria-label="Amount (to the nearest rupee)" value="<?php echo $product["delivery_fee_other"] ?>" id="doc">
                                                <span class="input-group-text">.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="hr-break-1" />

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label lbl1">Product Description</label>
                                        </div>
                                        <div class="col-12">
                                            <textarea class="form-control" cols="100" rows="25" id="desc"><?php echo $product["description"] ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <hr class="hr-break-1" />

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label lbl1">Add Product Image</label>
                                        </div>
                                        <div class="col-12">
                                            <?php
                                            $rs6 = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product["id"] . "'  ");
                                            $n6 = $rs6->num_rows;
                                            $imge = $rs6->fetch_assoc();
                                            if ($n6 == 1) {
                                            ?>
                                                <img class="col-5 col-lg-2 ms-2 img-thumbnail border-primary" id="prev" src="<?php echo $imge["code"] ?>" />
                                                <img src="resources/addproductimg.svg" class="col-5 col-lg-2 ms-2 img-thumbnail border-primary" />
                                                <img src="resources/addproductimg.svg" class="col-5 col-lg-2 ms-2 img-thumbnail border-primary" />
                                            <?php
                                            } else {
                                            ?>
                                                <img src="resources/addproductimg.svg" class="col-5 col-lg-2 ms-2 img-thumbnail border-primary" id="prev" />
                                                <img src="resources/addproductimg.svg" class="col-5 col-lg-2 ms-2 img-thumbnail border-primary" />
                                                <img src="resources/addproductimg.svg" class="col-5 col-lg-2 ms-2 img-thumbnail border-primary" />
                                            <?php
                                            }
                                            ?>

                                        </div>
                                        <div class="col-12 col-lg-6 mt-2 ms-2 text-center">
                                            <input type="file" class="d-none" accept="img/*" id="imageUploader" />
                                            <label for="imageUploader" class="col-5 col-lg-4 btn btn-primary" onclick="changeProductImg();">Upload</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <hr class="hr-break-1" />

                <div class="col-12">
                    <label class="form-label lbl1">Notice...</label>
                    <br />
                    <label class="form-label">We are taking 5% of the product from price from every product as a service charge.
                    </label>
                </div>

                <div class="col-12 col-lg-4 offset-lg-4 d-grid mb-2">
                    <button class="btn btn-success search-btn mt-1" onclick="updateProduct();">Update Product</button>
                </div>

                <?php

                require "footer.php";

                ?>
            </div>

        </div>
        <script src="script.js"></script>
    </body>

    </html>
<?php
} else {

?>

    <script>
        alert("You have to Sign In or Register First.");
        window.location = "index.php";
    </script>

<?php
}

?>