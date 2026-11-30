<!DOCTYPE html>
<html>
<head>
<title> Student name </title>
</head>
<body>

<h2> STUDENT NAMES ARRAY </h2>
<?php

$name = ["neha","been","sona","nayana","sam"];

echo "<h3>Displaying using print_r()</h3>";
print_r($name);
echo"<br><br>";

echo "<h3> Sorting using asort()</h3>";
asort($name);
print_r($name);
echo"<br><br>";


echo "<h3> Sorting using arsort()</h3>";
arsort($name);
print_r($name);

?>
</body>
</html>
