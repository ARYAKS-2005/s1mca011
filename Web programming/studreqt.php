<html>
<head>
<title>Student Details Form</title>
</head>
<body>
<h2>Student Details Form</h2>
<form method="post" action="">
<label>Name:</label>
<input type="text" name="name" required><br><br>
<label>Email Id:</label>
<input type="email" name="email" required><br><br>
<label>Address:</label>
<textarea name="address" rows="3" cols="20" required></textarea><br><br>
<label>Gender:</label>
<input type="radio" name="gender" value="male" required>Male
<input type="radio" name="gender" value="female">Female
<input type="radio" name="gender" value="other">Other<br><br>
<label>Date of Birth:</label>
<input type="date" name="dob" required><br><br>
<input type="submit" name="submit" value="submit">
</form>
<hr>
<?php
if(isset($_REQUEST['submit'])){
$name=htmlspecialchars($_REQUEST['name']);
$email=htmlspecialchars($_REQUEST['email']);
$address=htmlspecialchars($_REQUEST['address']);
$gender=htmlspecialchars($_REQUEST['gender']);
$dob=htmlspecialchars($_REQUEST['dob']);
echo "<h3>Submitted Student Details:</h3>";
echo "<b>Name:</b>".$name."<br><br>";
echo "<b>Email ID:</b>".$email."<br><br>";
echo "<b>Address:</b>".$address."<br><br>";
echo "<b>Gender:</b>".$gender."<br><br>";
echo "<b>Date of Birth:</b>".$dob."<br><br>";

}
?>
</body>
</html>
