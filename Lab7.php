<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
Name: <input type="text" name="name"><br><br>
Gender:<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female<br><br>
<input type="submit" value="Submit">
</form>

<?php
if(isset($_POST['name']) && isset($_POST['gender'])) {
echo "Name: " . $_POST['name'] . "<br>";
echo "Gender: " . $_POST['gender'];
}
?>
</body>
</html>