<?php
include "config.php";
session_start();

$success = false;

if(isset($_POST['add']))
{
$user_id = $_SESSION['user_id'];
$subject = $_POST['subject'];
$exam_date = $_POST['exam_date'];
$difficulty = $_POST['difficulty'];
$priority = $_POST['priority'];

$sql = "INSERT INTO subjects(user_id,subject_name,exam_date,difficulty,priority)
VALUES('$user_id','$subject','$exam_date','$difficulty','$priority')";

if(mysqli_query($conn,$sql)){
    $success = true;
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Subject</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="add-subject-container">

<h2 class="add-title">Add Subject</h2>

<?php if($success){ ?>

<div class="success-popup">
Subject Added Successfully!
</div>

<?php } ?>

<form method="POST">

<label>Subject Name</label>
<input type="text" name="subject" required>

<label>Exam Date</label>
<input type="date" name="exam_date" required>

<label>Difficulty (1-5)</label>
<input type="number" name="difficulty" min="1" max="5">

<label>Priority (1-5)</label>
<input type="number" name="priority" min="1" max="5">

<button type="submit" name="add">Add Subject</button>

</form>

<a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</div>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>