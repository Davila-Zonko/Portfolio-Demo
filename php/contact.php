<?php $firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email  = $_POST['email'];
$phone = $_POST['phone'];
$message =$_POST['message'];
$formcontent="From: $firstname \n firstname: $firstname \n lastname: $lastname \n email: $email \n phone: $phone \n message: $message";
$recipient="contact@websitedesignstudents.online";
$subject="Contact Form";
$mailheader="From: $email\r\n";
email($recipient,$subject,$formcontent,$mailheader) or die("error");
echo "THANKS FOR CONTACTING US. WE HAVE RECEIVED YOUR MESSAGE...";

?>