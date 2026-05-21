<!DOCTYPE html>
<html>
<body>

<h2>GET Form</h2>
<form method="get" action="">
Name: <input type="text" name="name">
<input type="submit" value="Submit">
</form>

<?php
if(isset($_GET['name'])) {
echo "GET Result: " . htmlspecialchars($_GET['name']) . "<br>";
}
?>
</body>
</html>