<?php
session_start();
include "config.php";

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);

/* TOTAL SUBJECTS */
$total_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM subjects WHERE user_id='$user_id'");
$total_row = mysqli_fetch_assoc($total_query);
$total_subjects = $total_row['total'] ?? 0;

/* SUBJECTS STUDIED TODAY */
$studied_query = mysqli_query($conn,"SELECT COUNT(*) as studied FROM subjects WHERE user_id='$user_id' AND studied_today=1");
$studied_row = mysqli_fetch_assoc($studied_query);
$subjects_studied = $studied_row['studied'] ?? 0;

/* TODAY PROGRESS */
if($total_subjects > 0){
$progress = round(($subjects_studied / $total_subjects) * 100);
}else{
$progress = 0;
}

/* UPCOMING EXAMS */
$exam_query = mysqli_query($conn,"SELECT COUNT(*) as exams FROM subjects WHERE user_id='$user_id' AND exam_date >= CURDATE()");
$exam_row = mysqli_fetch_assoc($exam_query);
$upcoming_exams = $exam_row['exams'] ?? 0;

/* NEXT EXAM DATE */
$next_exam_query = mysqli_query($conn,"SELECT exam_date FROM subjects WHERE user_id='$user_id' AND exam_date >= CURDATE() ORDER BY exam_date ASC LIMIT 1");

if(mysqli_num_rows($next_exam_query) > 0){
$next_exam = mysqli_fetch_assoc($next_exam_query)['exam_date'];
}else{
$next_exam = 0;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="profile-container">

<h1 class="profile-title">User Profile</h1>

<div class="profile-box">

<table class="profile-table">

<tr>
<td>Name</td>
<td><?php echo $user['name']; ?></td>
</tr>

<tr>
<td>Email</td>
<td><?php echo $user['email']; ?></td>
</tr>

<tr>
<td>Course</td>
<td><?php echo $user['course'] ?? "Not Set"; ?></td>
</tr>

<tr>
<td>Study Goal</td>
<td><?php echo $user['goal'] ?? "Not Set"; ?></td>
</tr>

</table>

<h2 class="profile-stats-title">Study Statistics</h2>

<table class="profile-stats-table">

<tr>
<td>Total Subjects</td>
<td><?php echo $total_subjects; ?></td>
</tr>

<tr>
<td>Subjects Studied Today</td>
<td><?php echo $subjects_studied; ?></td>
</tr>

<tr>
<td>Today's Progress</td>
<td><?php echo $progress; ?>%</td>
</tr>

<tr>
<td>Upcoming Exams</td>
<td><?php echo $upcoming_exams; ?></td>
</tr>

<tr>
<td>Next Exam Date</td>
<td><?php echo $next_exam; ?></td>
</tr>

</table>

</div>
</div>

</body>
</html>