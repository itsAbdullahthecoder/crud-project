<?php
include "config.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>CRUD Project</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Student Management System</h2>

<a href="./add.php">Add New Student</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>

<?php

// $result = mysqli_query($conn,"SELECT * FROM students");

// while($row = mysqli_fetch_assoc($result))
// {

$result = mysqli_query($conn,"SELECT * FROM students");

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

 <td><?php echo $row['id']; ?></td>
 <td><?php echo $row['name']; ?></td>
 <td><?php echo $row['email']; ?></td>
 <td><?php echo $row['course']; ?></td>

 <td class="edt_dlt_style">
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

    <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
 </td>

</tr>

<?php
}
?>

</table>

</body>
</html>