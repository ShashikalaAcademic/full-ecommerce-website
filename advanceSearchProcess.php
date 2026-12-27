<?php

require "connection.php";

$search_txt = $_POST["s"];
$scategory = $_POST["ca"];
$brand = $_POST["b"];
$model = $_POST["m"];
$condition = $_POST["con"];
$color = $_POST["col"];
$price_from = $_POST["pf"];
$price_to = $_POST["pt"];

$query = Database::search("SELECT *FROM `product` WHERE");

$status = 0;

if (!empty($search_txt)) {


    $query .= " WHERE `title` LIKE '%" . $search_txt . "%'";
    $status = 1;
}
if ($category != "0" && $status == 0) {

    $query .= "WHERE `title` LIKE '%" . $category . "%'";
    $status = 1;
} else if ($category != "0" && $status == 1) {

    $query .= "AND `category`='" . $category . "'";
}
$status2 = 0;

if ($brand != "0" || $mode != "0") {

    $modelHasBrandId = Database::search("SELECT `id` FROM model_has_brand WHERE `brand_id`='" . $brand . "'
    OR `model_id`='" . $model . "'");

    $n - $modelHasBrandId->num_rows;

    if ($n == "1") {
        $f = $modelHasBrandId->fetch_assoc();
        $i = $f["i"];
        $status2 = 1;
    } else {
        $status2 = 0;
    }
} else {

    $status2 = 0;
}

if ($status2 == 1) {
    $query .= "AND `model_has_brand_id`='" . $i . "'";
}

if ($condition != "0" && $status == 0) {
    $query .= " WHERE `condition_id` LIKE '%" . $condition . "%'";
    $status = 1;
} else if ($condition != "0" && $status == 1) {
    $query .= "AND `condition_id='" . $condition . "'";
}

if ($status == 0) {

    if (!empty($price_from) && empty($price_to)) {

        $query .= "WHERE `price` >='" . $price_from . "'";
        $status = 1;
    } else if (empty($price_from) && !empty($price_to)) {
        $query .= "WHERE `price` <='" . $price_from . "'";
    } else if (!empty($price_from) && !empty($price_to)) {
        $query .= "WHERE `price` BETWEEN '" . $price_from . "' AND '" . $price_to . "'";
        $status = 1;
    }
} else if ($status == 0) {

    $query .= "AND `price` >='" . $price_from . "'";
    $status = 1;
} else if (empty($price_from) && !empty($price_to)) {
    $query .= "AND `price` <='" . $price_from . "'";
} else if (!empty($price_from) && !empty($price_to)) {
    $query .= "AND `price` BETWEEN '" . $price_from . "' AND '" . $price_to . "'";
    $status = 1;
}

$query1 = $query;

// echo $query1;
?>
<div class="row">
    <div class="offset-0 offset-lg-1 col-12 col-lg-10 text-center">
        <div class="row">

            <?php

            if ("0" != ($_POST["page"])) {

                $pageno = $_POST["page"];
            } else {
                $pageno = 1;
            }

            $products = Database::search($query);
            $nProducts = $products->num_rows;
            $userProducts = $products->fetch_assoc();

            $results_per_page = 6;
            $number_of_pages = ceil($nProducts / $results_per_page);

            $viewed_resuls_count = ((int)$oageno - 1) * $results_per_page;
            $query1 = "LIMIT" . $results_per_page . "OFFSET" . $viewed_result_count . "'";
            $selectedrs = Database::search($query);
            $srn = $selectedrs->num_rows;

            while ($ps = $selectedrs->fetch_assoc()) {




            ?>


                <div class="card mb-3 mt-3 col-12 col-lg-6">
                    <div class="row">
                        <div class="col-md-4 mt-4">

                            <?php

                            $pimgrs = Database::search("SELECT * FROM images WHERE `product_id`='" . $ps["id"] . "'");
                            $presult - $pimgrs->fetch_assoc();

                            ?>

                            <img src="<?php echo $presult["code"]; ?>" class="img-fluid rounded-start" alt="...">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">

                                <h5 class="card-title fw-bold"><?php echo $ps["title"]; ?></h5>
                                <span class="card-text text-primary fw-bold"><?php echo $ps["price"]; ?></span>
                                <br />
                                <span class="card-text text-success fw-bold fs"><?php echo $ps["qty"]; ?></span>

                                <div class="row">
                                    <div class="col-12">

                                        <div class="row g-1">
                                            <div class="col-12 col-lg-6 d-grid">
                                                <a href="#" class="btn btn-success fs">Buy Now</a>
                                            </div>
                                            <div class="col-12 col-lg-6 d-grid">
                                                <a href="#" class="btn btn-danger fs"><i class="bi bi-heart-fill"></i></a>
                                            </div>
                                            <div class="col-12 col-lg-6 d-grid">
                                                <a href="#" class="btn btn-danger fs">Add Cart</a>
                                            </div>
                                        </div>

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
    <div class="offset-0 offset-lg-4 col-12 col-lg-4 mb-4">
        <div class="row">
            <div class="pagination">
                <a <?php if ($pageno <= 1) {
                        echo "#";
                    } else {

                    ?> onclick="advanceSearch('<?php echo ($pageno - 1); ?>');" <?php

                                                                            }
                                                                                ?>>&laquo;</a>

                <?php
                for ($page = 1; $page <= $number_of_pages; $page++) {

                    if ($page == $pageno) {
                ?>

                        <a onclick="advanceSearch('<?php echo $page; ?>')" class="active"><?php echo $page; ?></a>
                    <?php
                    } else {
                    ?>

                        <a onclick="advanceSearch('<?php echo $page; ?>')"><?php echo $page; ?></a>
                <?php
                    }
                }
                ?>

                <!-- <a href="#">1</a>
                <a class="active" href="#">2</a>
                <a href="#">3</a>
                <a href="#">4</a>
                <a href="#">5</a>
                <a href="#">6</a> -->

                <a <?php if ($pageno >= 1) {
                        echo "#";
                    } else {

                    ?> onclick="advanceSearch('<?php echo ($pageno + 1); ?>');" <?php

                                                                            }
                                                                                ?>>&raquo;</a>
            </div>
        </div>
    </div>

</div>

<?php

?>