<?php
$clinicName = "City Care Clinic";
$establishedYear = 2005;
$consultFee = 500.0;
$isOpen = true;

$currentYear = date("Y");
$years = $currentYear - $establishedYear;

echo "<h2>Welcome to $clinicName</h2>";
echo "Established: $establishedYear ($years years in service)<br>";
echo "Consultation Fee: Rs. $consultFee<br>";
if($isOpen){
    echo "Status: Clinic is OPEN today — Walk-ins Welcome";
}else{
    echo "Status: Clinic is CLOSED today — Please call ahead";
}
?>