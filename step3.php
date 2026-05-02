<?php
session_start();
$weight = $_SESSION['weight'];
$height_m = $_SESSION['height']/100;
$bmi = $weight / ($height_m*$height_m);

if($bmi<18.5){ $category="Underweight"; }
elseif($bmi<25){ $category="Normal"; }
elseif($bmi<30){ $category="Overweight"; }
else{ $category="Obese"; }

echo "<h2>Patient Intake Summary</h2>";
foreach($_SESSION as $key=>$val){
    echo ucfirst($key).": $val<br>";
}
echo "BMI: ".round($bmi,1)." ($category)<br>";

$ref = rand(10000,99999);
echo "<h3>Patient intake complete! Reference Number: $ref</h3>";

session_destroy();
?>