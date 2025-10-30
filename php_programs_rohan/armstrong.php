//Program to check Armstrong number
<?php
$num=Readline("Enter Your Number");
$sum=0;
$temp=$num;
$digits=strlen((String)$num);

while($temp>0){
$rem=$temp%10;
$sum+=pow($rem,$digits);
$temp=(int)($temp/10);
}
if($sum==$num){
echo"$num is an Armstrong Number";
}
else{
echo"$num is not Armstrong number.";
}?>