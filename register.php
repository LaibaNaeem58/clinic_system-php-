<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration</title>
</head>
<body>
<h2>Register Patient</h2>
<form action="process_register.php" method="post">
    Full Name: <input type="text" name="name" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    Gender: 
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other<br><br>
    Blood Group:
    <select name="bloodgroup">
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>O+</option><option>O-</option>
        <option>AB+</option><option>AB-</option>
    </select><br><br>
    Contact Number: <input type="text" name="contact" required><br><br>
    Known Allergies:<br>
    <textarea name="allergies"></textarea><br>
    <input type="submit" value="Register Patient">
</form>
</body>
</html>