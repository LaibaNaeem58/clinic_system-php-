<?php
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$bloodgroup = $_POST['bloodgroup'];
$contact = $_POST['contact'];
$allergies = $_POST['allergies'];

echo "<h2>Patient Registration Successful!</h2>";
echo "Name: $name<br>";
echo "Age: $age<br>";

// Age category
if($age < 13){
    $category = "Child";
}elseif($age <=17){
    $category = "Teenager";
}elseif($age <=59){
    $category = "Adult";
}else{
    $category = "Senior Citizen";
}
echo "Age Category: $category<br>";
echo "Gender: $gender<br>";
echo "Blood Group: $bloodgroup<br>";
echo "Contact Number: $contact<br>";
echo "Known Allergies: $allergies<br>";
?>