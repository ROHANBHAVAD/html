//fibonacci series
<?php
$n=Readline("Enter any Number");
$a=0;
$b=1;
echo"Fibonacci Series :";
for($i=1;$i<=$n;$i++){
	echo "$a  ";
	$c=$a+$b;
	$a=$b;
	$b=$c;
	}
?>
