<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM students_data");
?>
<h2>Student List</h2>
<a href="add.php">Add Student</a>
<br><br>
<table border="1" cellpadding="10">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th></tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
</tr>
<?php } ?>
</table>