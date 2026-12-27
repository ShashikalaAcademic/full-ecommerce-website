<?php

require "connection.php";

$fname   = $_POST["fname"];
$lname   = $_POST["lname"];
$email   = $_POST["email"];
$password = $_POST["password"];
$mobile = $_POST["mobile"];
$gender = $_POST["gender"];

if(empty($fname)){
echo "Please Enter Your First Name.";
}else if(strlen($fname)>50){
echo "first Name Must Be Less Than 50 Characters. ";
}else if(empty($lname)){
echo "Please Enter Your Last Name.";
}else if(strlen($lname)>50){
echo "Last Name Must Be Less Than 50 Characters.";
}else if(empty($email)){
echo "Please Enter your Email Address.";
}else if(strlen($email)>=100){
    echo "Email Must Less Than 100 Characters.";
}else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    echo "Invalid Email Address";
}else if(empty($password)){
    echo "Please Enter Your Password.";
}else if(strlen($password)< 5 || strlen($password)>20){
    echo "Password Length ShouldBe Between 5 to 20.";
}else if(empty($mobile)){
    echo "Please Enter Your Mobile Number.";
}else if(strlen($mobile) !=10) {
    echo "Mobile Number Should Contain 10 Characters";
}else if(preg_match("/07[0,1,2,4,5,6,7,8][0-9]+/",$mobile) == 0){
echo "Invalid Mobile Number";
}else{

$r = Database::search("SELECT * FROM `user` WHERE email = '".$email."' OR mobile='".$mobile."'");
$n = $r->num_rows;
if($n > 0){
echo "User with the Same Email Address Or Mobile Number Already Exists.";
}else{
    
    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

   Database::iud("INSERT INTO `user`(`email`,`fname`,`lname`,`password`,`mobile`,`gender`,`register_date`) VALUES ('".$email."','".$fname."','".$lname."','".$password."','".$mobile."','".$gender."','".$date."')");

   echo "Successfull";

}

}
?>