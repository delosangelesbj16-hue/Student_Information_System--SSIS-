<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Information System</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<h1>Student Information System</h1>

<div class="container">

<form action="add_student.php" method="POST" onsubmit="return validateForm()">
    <input type="text" name="name" id="name" placeholder="Student Name">
    <input type="text" name="course" id="course" placeholder="Course">
    <input type="number" name="year" id="year" placeholder="Year Level">
    <button>Add Student</button>
</form>

<table>
<tr><th>Name</th><th>Course</th><th>Year</th><th>Action</th></tr>

<?php
$result = $conn->query("SELECT * FROM students");
while($row = $result->fetch_assoc()):
?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['course'] ?></td>
    <td><?= $row['year_level'] ?></td>
    <td>
        <a href="edit_student.php?id=<?= $row['student_id'] ?>">Edit</a> | 
        <a href="delete_student.php?id=<?= $row['student_id'] ?>" onclick="return confirmDelete()">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>

</body>
</html>
