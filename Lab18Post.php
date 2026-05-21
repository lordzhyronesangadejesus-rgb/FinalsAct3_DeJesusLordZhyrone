<!DOCTYPE html>
<html>
<body>

<h2>POST Form</h2>
<form method="post" action="">
Name: <input type="text" name="name">
<input type="submit" value="Submit">
</form>

<?php
if(isset($_GET['name'])) {
echo "POST Result: " . htmlspecialchars($_POST['name']) . "<br>";
}
?>
</body>
</html>