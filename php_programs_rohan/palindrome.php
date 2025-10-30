<?php
echo"Enter your Number";
	$n=Readline();
	$snumber=(string)$n;
	$rsnumber=strrev($snumber);
if($n==$rsnumber){
	echo"$n is Palindrome Number";
	}
else{
	echo"$n is not Palindrome Number";
	}
?>