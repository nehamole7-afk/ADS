<html>
<head>
<title>Player Detail</title>
</head>
<body>
<h2>Circket players</h2>
<?php
$Player = array("Virat Kohli", "Rohit Sharma", "Shubman Gill", "Yashasvi Jaiswal", "Sanju Samson");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>batter/Bowler Name</th>";
echo "</tr>";
for ($i = 0; $i < count($Player); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $Player[$i] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>