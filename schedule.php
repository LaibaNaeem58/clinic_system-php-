<?php
$doctors = [
    ["name"=>"Dr. Ahmed Khan", "specialization"=>"Cardiology", "days"=>["Monday","Wednesday","Friday"], "fee"=>1500, "room"=>"Room 204"],
    ["name"=>"Dr. Sara Ali", "specialization"=>"Pediatrics", "days"=>["Tuesday","Thursday"], "fee"=>1200, "room"=>"Room 102"],
    ["name"=>"Dr. Usman", "specialization"=>"General", "days"=>["Monday","Tuesday","Wednesday"], "fee"=>1000, "room"=>"Room 301"],
    ["name"=>"Dr. Nadia", "specialization"=>"Dermatology", "days"=>["Wednesday","Friday"], "fee"=>1300, "room"=>"Room 202"],
    ["name"=>"Dr. Bilal", "specialization"=>"ENT", "days"=>["Thursday","Friday"], "fee"=>1100, "room"=>"Room 105"]
];

// Display all doctors
echo "<h2>All Doctors</h2>";
echo "<table border='1' cellpadding='5'><tr><th>Name</th><th>Specialization</th><th>Available Days</th><th>Fee</th><th>Room</th></tr>";
foreach($doctors as $d){
    echo "<tr><td>{$d['name']}</td><td>{$d['specialization']}</td><td>".implode(", ",$d['days'])."</td><td>{$d['fee']}</td><td>{$d['room']}</td></tr>";
}
echo "</table>";

// Function to filter by day
function getDoctorsByDay($doctors,$day){
    $result=[];
    foreach($doctors as $d){
        if(in_array($day,$d['days'])){
            $result[] = $d;
        }
    }
    return $result;
}

$wedDoctors = getDoctorsByDay($doctors,"Wednesday");
echo "<h2>Doctors Available on Wednesday</h2>";
echo "<table border='1' cellpadding='5'><tr><th>Name</th><th>Specialization</th><th>Available Days</th><th>Fee</th><th>Room</th></tr>";
foreach($wedDoctors as $d){
    echo "<tr><td>{$d['name']}</td><td>{$d['specialization']}</td><td>".implode(", ",$d['days'])."</td><td>{$d['fee']}</td><td>{$d['room']}</td></tr>";
}
echo "</table>";

// Average fee
$fees = array_column($doctors,'fee');
$avg = array_sum($fees)/count($fees);
echo "<p>Average Consultation Fee: Rs. $avg</p>";
?>