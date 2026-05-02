<?php
session_start();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $_SESSION['bp'] = $_POST['bp'];
    $_SESSION['diabetes'] = $_POST['diabetes'];
    $_SESSION['medications'] = $_POST['medications'];
    $_SESSION['surgeries'] = $_POST['surgeries'];
    $_SESSION['weight'] = $_POST['weight'];
    $_SESSION['height'] = $_POST['height'];
    header("Location: step3.php");
}
?>
<form method="post">
Blood Pressure: <input type="text" name="bp"><br><br>
Diabetes: <input type="text" name="diabetes"><br><br>
Current Medications:<textarea name="medications"></textarea><br><br>
Previous Surgeries:<textarea name="surgeries"></textarea><br><br>
Weight(kg): <input type="number" name="weight"><br><br>
Height(cm): <input type="number" name="height"><br><br>
<input type="submit" value="Next"><br>
</form>