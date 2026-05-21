<!DOCTYPE html>
<html>
<body>
<form method="post" action="">
Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
<input type="submit" value="Submit">
</form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
if(empty($_POST["name"])) {
echo "Name is required<br>";
}
if(empty($_POST["email"])) {
echo "Email is required<br>";
}
if(!empty($_POST["name"]) && !empty($_POST["email"])) {
echo "Name: " . $_POST["name"] . "<br>";
echo "Email: " . $_POST["email"];
}
}
?>
</body>
</html>