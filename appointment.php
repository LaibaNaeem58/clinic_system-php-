<?php
$errors = [];
$success = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $pname = $_POST['pname'];
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $reason = $_POST['reason'];
    $emergency = isset($_POST['emergency']) ? "Yes" : "No";

    // Validation
    if(strlen(trim($pname)) < 3){
        $errors[] = "Patient Name must be at least 3 characters.";
    }
    if($date < date("Y-m-d")){
        $errors[] = "Appointment Date cannot be in the past.";
    }
    if(strlen($reason) > 200){
        $errors[] = "Reason for Visit must not exceed 200 characters.";
    }

    if(empty($errors)){
        $success = "Appointment Confirmed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Appointment Booking</title></head>
<body>
<h2>Book Appointment</h2>

<?php
if(!empty($errors)){
    echo "<div style='color:red;'><ul>";
    foreach($errors as $err){
        echo "<li>$err</li>";
    }
    echo "</ul></div>";
}
if($success){
    echo "<div style='color:green;'><b>$success</b></div>";
    echo "Patient Name: $pname<br><br>";
    echo "Doctor: $doctor<br><br>";
    echo "Date: $date<br><br>";
    echo "Time: $time<br><br>";
    echo "Reason: $reason<br><br>";
    echo "Emergency Case: $emergency<br><br>";
}
?>

<form method="post" action="">
    Patient Name: <input type="text" name="pname" value="<?=isset($pname)?$pname:''?>"><br><br>
    Doctor:
    <select name="doctor">
        <option>Dr. Ahmed – Cardiology</option>
        <option>Dr. Sara – Pediatrics</option>
        <option>Dr. Usman – General</option>
        <option>Dr. Nadia – Dermatology</option>
    </select><br><br>
    Appointment Date: <input type="date" name="date" value="<?=isset($date)?$date:''?>"><br><br>
    Appointment Time:
    <select name="time">
        <option>Morning 9am–12pm</option>
        <option>Afternoon 1pm–4pm</option>
        <option>Evening 5pm–8pm</option>
    </select><br><br>
    Reason for Visit:<br><br>
    <textarea name="reason" maxlength="200"><?=isset($reason)?$reason:''?></textarea><br><br>
    Emergency: <input type="checkbox" name="emergency" <?=isset($_POST['emergency'])?'checked':''?>><br><br>
    <input type="submit" value="Book Appointment"><br><br>
</form>
</body>
</html>