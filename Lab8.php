<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
Name: <input type="text" name="name"><br><br>
Course:<select name="course">
<option value="BSIT">BSIT</option>
<option value="BSCS">BSCS</option>
<option value="BSEd">BSEd</option>
<option value="BSBA">BSBA</option>
</select><br><br>
<input type="submit" value="Submit">
</form>

<?php
if(isset($_POST['name']) && isset($_POST['course'])) {
echo "Name: " . $_POST['name'] . "<br>";
echo "Course: " . $_POST['course'];
}
?>
</body>
</html>