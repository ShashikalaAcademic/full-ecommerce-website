<?php

require "connection.php";

session_start();

if (isset($_SESSION["u"])) {

    $fname = $_POST["f"];
    $lname = $_POST["l"];
    $mobile = $_POST["m"];
    $addline1 = $_POST["a1"];
    $addline2 = $_POST["a2"];
    $city = $_POST["c"];
    $img = $_FILES["i"];
    $postalcode = $_POST["pc"];

    if (isset($img)) {

        $allowed_image_extention = array("image/jpg", "image/jpeg", "image/png", "image/svg");
        $fileex = $img["type"];
        //echo $fileex;

        if (!in_array($fileex, $allowed_image_extention)) {

            echo "Please Select The Valid image";
        } else {

            $newimageextention;
            if ($fileex == "image/jpg") {
                $newimageextention = ".jpg";
            } else if ($fileex == "image/jpeg") {
                $newimageextention = ".jpeg";
            } else if ($fileex == "image/png") {
                $newimageextention = ".png";
            } else if ($fileex == "image/svg") {
                $newimageextention = ".svg";
            }

            $file_name = "resources//profiles//" . uniqid() . $newimageextention;
            //echo $file_name;

            move_uploaded_file($img["tmp_name"], $file_name);

            $profilers = Database::search("SELECT * FROM `profile_img` WHERE `user_email` = '" . $_SESSION["u"]["email"] . "'");

            $in = $profilers->num_rows;

            if ($in == 1) {
                //update
                Database::iud("UPDATE `profile_img` SET `code`='" . $file_name . "' WHERE `user_email`= '" . $_SESSION["u"]["email"] . "' ");

                //echo "Profile image updated Successfully.";
            } else {
                //insert
                Database::iud("INSERT INTO `profile_img` (`code`, `user_email`) VALUES 
              (,'" . $file_name . "', '" . $_SESSION["u"]["email"] . "')");
            }
        }
    } else if (empty($img)) {

        echo "Please Select an Image";
    }

    Database::iud("UPDATE `user` SET `fname`='" . $fname . "',   `lname`='" . $lname . "', 
   `mobile`='" . $mobile . "' WHERE `email`='" . $_SESSION["u"]["email"] . "' ");

    if (empty($fname)) {
        echo "Please Enter Your First Name.";
    } else if (strlen($fname) > 50) {
        echo "first Name Must Be Less Than 50 Characters. ";
    } else if (empty($lname)) {
        echo "Please Enter Your Last Name.";
    } else if (strlen($lname) > 50) {
        echo "Last Name Must Be Less Than 50 Characters.";
    } else if (empty($mobile)) {
        echo "Please Enter Your Mobile Number.";
    } else {

        $addresre = Database::search("SELECT * FROM `user_has_address` WHERE `user_email` = '" . $_SESSION["u"]["email"] . "'");
        $nrs = $addresre->num_rows;

        if ($nrs == 1) {
            //update
            Database::iud("UPDATE `user_has_address` SET `line1` = '" . $addline1 . "', `line2` = '" . $addline2 . "',`city_id` = '" . $city . "' WHERE `user_email` = '" . $_SESSION["u"]["email"] . "'");

            //echo "Address Updated Successfully";
        } else {
            //Save-Insert
            Database::iud("INSERT INTO `user_has_address` (`user_email`,`line1`,`line2`, `city_id`,`postal_code`) VALUES ('" . $_SESSION["u"]["email"] . "','" . $addline1 . "','" . $addline2 . "','" . $city . "','" . $postalcode . "')");

            //echo "New Address Added Successfully";

            if (empty($addline1)) {
                echo "Please Enter Your Address Line 1.";
            } else if (empty($addline2)) {
                echo "Please Enter Your Address Line 2.";
            } else if (empty($postcode)) {
                echo "Please Enter Postal Code.";
            } else {
                echo "user Has been Updated.";
            }
        }
    }
} else {

    echo "error";
}
