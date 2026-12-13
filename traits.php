<?php
trait mail{
    public function mail1(string $message){
        return "That is a trait $message";
    }
}
class SMS{
    use mail;
}
$sms=new SMS();
echo $sms->mail1("Iam ahmadullah Hayat message");




?>