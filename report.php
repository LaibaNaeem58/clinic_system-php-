<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = strtoupper($_POST['name']);
    $diagnosis = preg_replace('/\s+/', ' ', trim($_POST['diagnosis']));
    $medicines = explode(',', $_POST['medicines']);
    $remarks = $_POST['remarks'];
    $discharge = $_POST['discharge'];

    echo "<h2>PATIENT NAME: $name</h2>";
    echo "<p>Diagnosis Notes: $diagnosis</p>";

    echo "<p>Prescribed Medicines:</p><ol>";
    foreach($medicines as $m){
        echo "<li>".trim($m)."</li>";
    }
    echo "</ol>";

    $words = str_word_count($remarks);
    echo "<p>Doctor's Remarks Word Count: $words</p>";

    $color = ($discharge=="Discharged")?"green":(($discharge=="Under Observation")?"orange":"red");
    echo "<p>Discharge Status: <span style='color:$color;'>$discharge</span></p>";

    echo "<p>Report Generated: ".date("d-M-Y h:i A")."</p>";
}
?>

<form method="post">
Patient Name: <input type="text" name="name"><br><br>
Diagnosis Notes:<br> <textarea name="diagnosis"></textarea><br><br>
Medicines (comma separated): <input type="text" name="medicines"><br><br>
Doctor Remarks:<br><textarea name="remarks"></textarea><br><br>
Discharge Status:
<select name="discharge">
<option>Discharged</option>
<option>Admitted</option>
<option>Under Observation</option>
</select><br><br>
<input type="submit" value="Generate Report">
</form>