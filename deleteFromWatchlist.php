<?php   

require "connection.php";

$pid=$GET["id"];
// echo $pid;

$watchrs=Database::search("SELECT * FROM `watchlist` WHERE `id` ='".$pid."'");
$watch_numb=$watchrs->num_rows;

if($watch_numb==0){
echo "sorry for the inconvinient......";

}else{

    $watchrow=$watchrs->fetch_assoc();

    $id=$watchrow["product_id"];
    $mail=$watchrow["user_email"];

    // echo $pid;
    // echo $mail;

    Database::iud("INSERT INTO `recent`(`product_id`,`user_email`) VALUE('".$id."','".$mail."')");
    // insert product data to the recent table

Database::iud("DELETE FROM `watchlist` WHERE `id`='".$pid."'");

echo "success";

}

?>