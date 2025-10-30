<?php
// Step 1: Basic Output
echo "Step1: Hello<br>";

// Step 2–3: String Length
echo "Step2: String Length<br>";
echo "Step3: " . strlen("Hello") . "<br>";

// Step 4–5: Word Count
echo "Step4: String Word Count<br>";
echo "Step5: " . str_word_count("Hello World") . "<br>";

// Step 6–7: Reverse String
echo "Step6: String Reverse<br>";
echo "Step7: " . strrev("Hello") . "<br>";

// Step 8–9: String Position
echo "Step8: String Position<br>";
echo "Step9: " . strpos("Hello World", "World") . "<br>";

// Step 10–11: String Replace
echo "Step10: String Replace<br>";
echo "Step11: " . str_replace("World", "PHP", "Hello World") . "<br>";

// Step 12–13: Uppercase
echo "Step12: String Upper Case<br>";
echo "Step13: " . strtoupper("hello") . "<br>";

// Step 14–15: Lowercase
echo "Step14: String Lower Case<br>";
echo "Step15: " . strtolower("HELLO") . "<br>";

// Step 16–17: ucfirst
echo "Step16: String Ucfirst<br>";
echo "Step17: " . ucfirst("hello") . "<br>";

// Step 18–19: ucwords
echo "Step18: String Ucwords<br>";
echo "Step19: " . ucwords("hello world") . "<br>";

// Step 20–21: Substring
echo "Step20: Substring<br>";
echo "Step21: " . substr("Hello", 1, 3) . "<br>";

// Step 22–23: strpos
echo "Step22: Strpos<br>";
echo "Step23: " . strpos("str", "r") . "<br>";

// Step 24–25: str_replace
echo "Step24: String Replace<br>";
echo "Step25: " . str_replace("word", "PHP", "str") . "<br>";

// Step 26–27: Trim
echo "Step26: Trim<br>";
echo "Step27: '" . trim(" Hello ") . "'<br>";

// Step 28–29: Repeat
echo "Step28: String Repeat<br>";
echo "Step29: " . str_repeat("str", 3) . "<br>";

// Step 30–31: Concatenation
$str1 = "Hello";
$str2 = "World";
echo "Step30: str1 = '$str1'<br>";
echo "Step31: str2 = '$str2'<br>";
echo "Step32: " . $str1 . $str2 . "<br>";
echo "Step33: " . $str1 . " " . $str2 . "<br>";
echo "Step34: " . $str1 . " " . $str2 . "!<br>";

// Step 35–37: explode, implode, count
$str3 = explode(" ", "Hello World PHP");
echo "Step35: explode<br>";
print_r($str3);
echo "<br>Step36: implode<br>";
echo implode(" ", $str3) . "<br>";
echo "Step37: count<br>";
echo count($str3) . "<br>";

// Step 38–40: number_format
echo "Step38: number_format<br>";
echo number_format(1234567) . "<br>";
echo number_format(1234567, 2) . "<br>";

// Step 41–43: str_pad
echo "Step41: str_pad LEFT<br>";
echo str_pad("PHP", 10, "*", STR_PAD_LEFT) . "<br>";
echo "Step42: str_pad RIGHT<br>";
echo str_pad("PHP", 10, "*", STR_PAD_RIGHT) . "<br>";
echo "Step43: str_pad BOTH<br>";
echo str_pad("PHP", 10, "*", STR_PAD_BOTH) . "<br>";

// Step 44: nl2br
echo "Step44: nl2br<br>";
echo nl2br("line1\nline2") . "<br>";
?>
