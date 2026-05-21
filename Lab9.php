<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
Name: <input type="text" name="name"><br><br>
Message:<br>
<textarea name="message" rows="5" cols="30"></textarea><br><br>
<input type="submit" value="Submit">
</form>

<?php
if(isset($_POST['name']) && isset($_POST['message'])) {

  echo "Name: " . $_POST['name'] . "<br>";
  echo "Message: " . $_POST['message'];
}
?>
</body>
</html>