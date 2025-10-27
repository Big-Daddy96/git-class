<?php
	include 'db.php';
?>
<html>
<head>
	<title>Add Students</title>
</head>
<body>

<h1>Add Student(s)</h1>
<form method="POST">
Name: <input type="text" name="name" placeholder="Enter Your Full Name"> <br> <br>

Email: <input type="email" name="email" placeholder="Enter Your Email">	<br> <br>

<button type="submit" name="submit">Add Student</button>
</form>

<?php
if (isset($_POST['submit'])) {
	$name=$_POST['name'];
	$email=$_POST['email'];
	
	mysqli_query($con, "INSERT INTO file (name, email) VALUES ('$name', '$email')");
	
	echo "<script>alert('Student Added Successfully')</script>;";
	print "<script>window.location.href='index.php'</script>;";
}
?>

</body>
</html>