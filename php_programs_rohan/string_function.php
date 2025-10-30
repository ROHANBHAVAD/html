<?php

$str="Hello World";

print("Hello\n");

print("String Length\n");


print(strlen("Hello") . "\n");


print("String Word Count\n");

print(str_word_count("Hello World") . "\n");


print("String Reverse\n");


print(strrev("Hello") . "\n");


print("String Position\n");

print(strpos("Hello World","World") . "\n");

print("String Replace\n");


print(str_replace("World","PHP","Hello World") . "\n");


print("String Upper Case\n");


print(strtoupper("hello") . "\n");


print("String Lower Case\n");


print(strtolower("HELLO") . "\n");


print("String Ucfirst\n");


print(ucfirst("hello") . "\n");


print("String Ucwords\n");


print(ucwords("hello world") . "\n");


print("Substring\n");


print(substr("Hello",1,3) . "\n");


print("Strpos\n");


print(strpos("str","r") . "\n");


print("String Replace: str_replace\n");

print(str_replace("word","PHP","str") . "\n");

print("Trim('Hello')\n");


print(trim("Hello") . "\n");


print("String Repeat\n");


print(str_repeat("str",3) . "\n");

print("str1 = 'Hello'\n");

print("str2 = 'World'\n");


$str1 = "Hello";
$str2 = "World";
print($str1 . $str2 . "\n");


print($str1 . ' ' . $str2 . "\n");


print($str1 . ' ' . $str2 . '!' . "\n");


$str3 = explode(' ', "Hello World PHP");
print_r($str3);
print("\n");


print(implode(' ', $str3) . "\n");


print(count($str3) . "\n");


print(number_format(1234567) . "\n");


print(number_format(1234567, 2) . "\n");


print(str_pad('PHP', 10, '*', STR_PAD_LEFT) . "\n");


print(str_pad('PHP', 10, '*', STR_PAD_RIGHT) . "\n");


print(str_pad('PHP', 10, '*', STR_PAD_BOTH) . "\n");


print(nl2br("line1\nline2") . "\n");
?>