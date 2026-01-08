<?php
include 'db.php';

$id = $_GET['id'];

// Get current data
$res = $conn->query("SELECT * FROM students WHERE student_id=$id");
$student = $res->fetch_assoc();

// Update record if form submitted
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $course = $_POST['course'];
    $year = $_POST['year'];

    $conn->query("UPDATE students 
                  SET name='$name', course='$course', year_level=$year 
                  WHERE student_id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>

<div class="container">
<h2>Edit Student</h2>

<form method="POST" onsubmit="return validateForm()">
  <input type="text" name="name" id="name" value="<?= $student['name'] ?>">
  <input type="text" name="course" id="course" value="<?= $student['course'] ?>">
  <input type="number" name="year" id="year" value="<?= $student['year_level'] ?>">
  <button type="submit" name="update">Update</button>
</form>

<a href="index.php">Back</a>
</div>

</body>
</html>
