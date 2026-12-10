<?php
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: contact.html');exit;}
if(!empty($_POST['website'])){header('Location: contact.html?sent=1#form');exit;}
function clean($v){return trim(str_replace(["\r","\n"],' ',strip_tags((string)$v)));}
$name=clean($_POST['name']??'');$phone=clean($_POST['phone']??'');$email=clean($_POST['email']??'');
$msg=trim(strip_tags((string)($_POST['message']??'')));
if($name===''||$msg===''||!filter_var($email,FILTER_VALIDATE_EMAIL)){header('Location: contact.html?error=1#form');exit;}
$to='admin@crystalgroups.net';
$body="Name: $name\nPhone: $phone\nEmail: $email\n\nMessage:\n$msg\n";
$headers="From: Crystal Group Website <noreply@crystalgroups.net>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok=@mail($to,'Website enquiry from '.$name,$body,$headers);
header('Location: contact.html?'.($ok?'sent=1':'error=1').'#form');
