<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
Gender:
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<br><br>

Course:
<select name="course">
<option value="">Select Course</option>
  <option value="BSIT">BSIT</option>
  <option value="BSCS">BSCS</option>
  <option value="BSEd">BSEd</option>
  <option value="BSBA">BSBA</option>
</select><br><br>
Hobbies:<br>
  <input type="checkbox" name="hobbies[]" value="Reading"> Reading<br>
  <input type="checkbox" name="hobbies[]" value="Gaming"> Gaming<br>
  <input type="checkbox" name="hobbies[]" value="Sports"> Sports<br>
  <input type="checkbox" name="hobbies[]" value="Music"> Music<br><br>
  Message:<br>
  <textarea name="message" rows="5" cols="30"></textarea><br><br>
<input type="submit" value="Submit">
</form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
  $errors = [];
  
  $name = trim($_POST["name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $gender = $_POST["gender"] ?? "";
  $course = $_POST["course"] ?? "";
  $message = trim($_POST["message"] ?? "");
  $hobbies = $_POST["hobbies"] ?? [];

  if(empty($name)) $errors[] = "Name is required";
  if(empty($email)) $errors[] = "Email is required";
  elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";

  if(empty($gender)) $errors[] = "Gender is required";
  if(empty($course)) $errors[] = "Course is required";
  if(empty($message)) $errors[] = "Message is required";

  if(!empty($errors)) {
  foreach($errors as $error) {
  echo $error . "<br>";
  }
  
  } else {
  echo "<h3>Student Registration Data</h3>";
  echo "Name: " . htmlspecialchars($name) . "<br>";
  echo "Email: " . htmlspecialchars($email) . "<br>";
  echo "Gender: " . htmlspecialchars($gender) . "<br>";
  echo "Course: " . htmlspecialchars($course) . "<br>";
  echo "Hobbies: " . htmlspecialchars(implode(", ", $hobbies)) . "<br>";
  echo "Message: " . htmlspecialchars($message);
  }
}
?>
</body>
</html>