<?php

require "connection.php";

require "SMTP.php";
require "Exception.php";
require "PHPMailer.php";

use PHPMailer\PHPMailer\PHPMailer;

if(isset($_GET["e"])){
$email = $_GET["e"];

if(empty($email)){
echo "Please enter an valid Email.";
}else{

$rs = Database::search("SELECT * FROM `user` WHERE `email`= '".$email."'");
if($rs->num_rows == 1){

   $code = uniqid();
Database::iud("UPDATE `user` SET `verification_code` = '".$code."' WHERE `email` = '".$email."'");

$mail = new PHPMailer;
$mail->IsSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'madumalishashikala286@gmail.com';
$mail->Password = 'Shashi@123';
$mail->SMTPSecure = 'ssl';
$mail->Port = 465;
$mail->setFrom('madumalishashikala286@gmail.com', 'eShop');
$mail->addReplyTo('madumalishashikala286@gmail.com', 'eShop');
$mail->addAddress($email);
$mail->isHTML(true);
$mail->Subject = 'eShop forgot password verification code';
$bodyContent = '<h1 style = " Color : green">Your Verification code is : '.$code.'<h1/>';
$bodyContent .= '<p>Submit it</p>';
$mail->Body   = $bodyContent;

if(!$mail->send()){
    echo 'Verification code sending failed';
    }else{
        echo 'Successfull';
    }


}else{
    echo "Email address not found.";
}

}
}else{
echo "Please enter your Email address.";
}

?>