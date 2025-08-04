<?php
//string is a Data Type and Array of characters
//Make A var For My Name (String)
$name = " Mohamed";

//printing String Characters With Index
echo $name[0] . "\n";
echo $name[1] . "\n";
echo $name[2] . "\n";
echo $name[3] . "\n";
echo $name[4] . "\n";
echo $name[5] . "\n";

//Functions To Work With Strings:
//1.strpos() -- > strign Search
$Position = strpos($name, "h");
echo "Position : " . $Position ."\n";

//2.str_replace() -->  String Repalce
$fix_name = str_replace("Mohamed","Mohamed Abdel Baqi",$name);
echo $fix_name . "\n";

//3.trim($Variable_Name) --> Delete Spaces From The String Specially From Begining and The End Of The String
$trim = trim($fix_name);
echo $trim;

//4.str_split($Variable_Name) --> Transform String To Array
$Array_From_String = str_split($fix_name);
//Don't Use echo To Print Arrays Use Print_r() Instead Of It
print_r($Array_From_String);

//5.Explode("Add Space",$Variable_Name) --> Add Spaces To Variable
$Spaces = explode(" ",$fix_name);
print_r($Spaces);

//The End OF The Lesson
//Thanks To God
//Mohamed Abdel Baqi
//Abdel Baqi Code Art
?>