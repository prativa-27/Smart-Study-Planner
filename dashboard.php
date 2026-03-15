<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total_subjects = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM subjects WHERE user_id='$user_id'"));

$upcoming = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM subjects WHERE exam_date >= CURDATE() AND user_id='$user_id'"));

$next_exam_query = mysqli_query($conn,"SELECT subject_name,exam_date FROM subjects WHERE exam_date >= CURDATE() ORDER BY exam_date ASC LIMIT 1");

$next_exam = mysqli_fetch_assoc($next_exam_query);

$total_subjects = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM subjects WHERE user_id='$user_id'"));

$completed = 0; // you can update later if you track completed tasks

if($total_subjects > 0){
$progress = ($completed / $total_subjects) * 100;
}else{
$progress = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">

<h2>Study Planner</h2>

<a href="dashboard.php">🏠Dashboard</a>
<a href="add_subject.php">➕Add Subject</a>
<a href="study_planner.php">📅Study Planner</a>
<a href="progress.php">📊 Study Progress</a>
<a href="profile.php">👤 Profile</a>
<a href="logout.php">🚪Logout</a>

</div>

<div class="main main-content">

<h1>Welcome to Smart Study Planner</h1>

<p>You are successfully logged in.</p>


<div class="cards">

<div class="card">
<img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" width="50">
<h3>Total Subjects</h3>
<p><?php echo $total_subjects; ?></p>
</div>

<div class="card">
<img src="https://cdn-icons-png.flaticon.com/512/2921/2921222.png" width="50">
<h3>Upcoming Exams</h3>
<p><?php echo $upcoming; ?></p>
</div>

<div class="card">
<img src="https://cdn-icons-png.flaticon.com/512/747/747310.png" width="50">
<h3>Next Exam</h3>
<p><?php echo $next_exam['exam_date']; ?></p>
</div>

<div class="card">
<img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" width="50">
<h3>Motivation</h3>
<p>Keep Learning!</p>
</div>

</div>

 <div class="motivation-banner">
Stay focused. Stay consistent. Success will follow.
</div>
</body>
</html>