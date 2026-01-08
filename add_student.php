<?php
include 'db.php';

$name = $_POST['name'];
$course = $_POST['course'];
$year = $_POST['year'];

$conn->query("INSERT INTO students (name, course, year_level)
VALUES ('$name', '$course', $year)");

header("Location: index.php");
?>
