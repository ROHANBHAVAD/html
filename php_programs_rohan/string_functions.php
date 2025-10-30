<?php
// Step1
print("Hello\n");

// Step2
print("String Length\n");

// Step3
print(strlen("Hello") . "\n");

// Step4
print("String Word Count\n");

// Step5
print(str_word_count("Hello World") . "\n");

// Step6
print("String Reverse\n");

// Step7
print(strrev("Hello") . "\n");

// Step8
print("String Position\n");

// Step9
print(strpos("Hello World","World") . "\n");

// Step10
print("String Replace\n");

// Step11
print(str_replace("World","PHP","Hello World") . "\n");

// Step12
print("String Upper Case\n");

// Step13
print(strtoupper("hello") . "\n");

// Step14
print("String Lower Case\n");

// Step15
print(strtolower("HELLO") . "\n");

// Step16
print("String Ucfirst\n");

// Step17
print(ucfirst("hello") . "\n");

// Step18
print("String Ucwords\n");

// Step19
print(ucwords("hello world") . "\n");

// Step20
print("Substring\n");

// Step21
print(substr("Hello",1,3) . "\n");

// Step22
print("Strpos\n");

// Step23
print(strpos("str","r") . "\n");

// Step24
print("String Replace: str_replace\n");

// Step25
print(str_replace("word","PHP","str") . "\n");

// Step26
print("Trim('Hello')\n");

// Step27
print(trim("Hello") . "\n");

// Step28
print("String Repeat\n");

// Step29
print(str_repeat("str",3) . "\n");

// Step30
print("str1 = 'Hello'\n");

// Step31
print("str2 = 'World'\n");

// Step32
$str1 = "Hello";
$str2 = "World";
print($str1 . $str2 . "\n");

// Step33
print($str1 . ' ' . $str2 . "\n");

// Step34
print($str1 . ' ' . $str2 . '!' . "\n");

// Step35
$str3 = explode(' ', "Hello World PHP");
print_r($str3);
print("\n");

// Step36
print(implode(' ', $str3) . "\n");

// Step37
print(count($str3) . "\n");

// Step38
print(number_format(1234567) . "\n");

// Step39
print(number_format(1234567, 2) . "\n");

// Step40
print(str_pad('PHP', 10, '*', STR_PAD_LEFT) . "\n");

// Step41
print(str_pad('PHP', 10, '*', STR_PAD_RIGHT) . "\n");

// Step42
print(str_pad('PHP', 10, '*', STR_PAD_BOTH) . "\n");

// Step43
print(nl2br("line1\nline2") . "\n");
?>