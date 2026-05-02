<?php
session_start();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['dob'] = $_POST['dob'];
    $_SESSION['gender'] = $_POST['gender'];
    $_SESSION['cnic'] = $_POST['cnic'];
    $_SESSION['city'] = $_POST['city'];
    header("Location: step2.php");
}
?>
<form method="post">
Full Name: <input type="text" name="name"><br><br>
DOB: <input type="date" name="dob"><br><br>
Gender: <input type="text" name="gender"><br><br>
CNIC: <input type="text" name="cnic"><br><br>
City: <input type="text" name="city"><br><br>
<input type="submit" value="Next">
</form>