<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<p>Kalaba Laban <p>

<?php
$age=40;

echo "You are my G and you are years old $age ";

$Tomato=40;
$mango=100;
$amount=5000;
$quantity=10;
$totaltomato=$Tomato * $quantity;
$totalMango=$mango * $quantity;
$TotalBuget=$totalMango + $totaltomato;
$change=$amount - $TotalBuget;
echo"<br><br>";

echo "So i went to the markert and here are the following things i found :"."<br>"."<br>"
."Total Tomato: ". $totaltomato ."<br>". "Total Mango :" .$totalMango .
"<br>" ." Total Budget :". $TotalBuget." <br>"."Total Amount :".$amount."<br>". "Change :". $change ;

?>
</body>
</html>

