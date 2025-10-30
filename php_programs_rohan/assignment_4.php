<!DOCTYPE html>
<html>
<body>
    <form method="post">
        Enter first number: <input type="int" name="num1"><br>
        Enter second number: <input type="int" name="num2"><br>
        <input type="submit" name="Submit" value="Swap"><br>
    </form>

<?php
if(isset($_POST['Submit']))
{
    $a = $_POST['num1'];
    $b = $_POST['num2'];

    echo "Before Swapping : A=".$a.", B=".$b."<br>";
    $temp = $a;
    $a = $b;
    $b = $temp;
    echo "After Swapping : A=".$a.", B=".$b;
}
?>
</body>
</html>
