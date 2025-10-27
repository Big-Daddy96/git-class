<?php include 'db.php'?>
<html>
<head>
	<title>Index</title>
</head>
<body>

<center>
<h1>Welcome To Crude System</h1>
</center>

<h2>Student(s) List</h2>

<a href="Add student.php">Add Student</a> <br><br>
<table border="1" cellpadding="5">

<tr>
	<th>ID</th>
	<th>Name</th>
	<th>Email</th>
	<th>Action</th>	
</tr>

<?php
$result = mysqli_query($con, "SELECT * FROM file");

while ($row = mysqli_fetch_assoc($result)){

echo "<tr>
		<td>{$row['id']}</td>
		<td>{$row['Name']}</td>
		<td>{$row['Email']}</td>
		<td>
			<a href='edit.php?id={$row['id']}'>Edit</a> |
			<a href='delete.php'>Delete</a> 
		</td>
</tr>";
}
?>
</table>
</body>
</html>