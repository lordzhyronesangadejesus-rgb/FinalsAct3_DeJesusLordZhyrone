<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
Name: <input type="text" name="name"><br><br>
Password: <input type="password" name="password"><br><br>
<input type="submit" value="Submit">
</form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
$name = htmlspecialchars($_POST["name"] ?? "");
echo "Name: " . $name . "<br>";
echo "Password received securely.";
}
?>
</body>
</html>