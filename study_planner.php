<?php
session_start();
include "config.php";

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>

<head>

<title>Smart Study Planner</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="planner-container">

<h1>Smart Study Planner</h1>

<h2 class="planner-title">
Exam Schedule & Priority Tracker
</h2>

<!-- EXAM ALERT START -->

<div class="exam-alert-box">

<?php

$today = date("Y-m-d");

$query2 = mysqli_query($conn,
"SELECT subject_name, exam_date
FROM subjects
WHERE user_id='$user_id'
ORDER BY exam_date ASC
LIMIT 1");

if($row2 = mysqli_fetch_assoc($query2)){

$exam_date = $row2['exam_date'];
$subject = $row2['subject_name'];

$diff = floor((strtotime($exam_date) - strtotime($today)) / (60*60*24));

if($diff > 0){

echo "<p class='exam-alert'>
⚠️ <b>$subject</b> exam in <b>$diff days</b>. Start revising now!
</p>";

}

}

?>

</div>

<!-- EXAM ALERT END -->

<div class="exam-tracker">

<table class="tracker-table">

<tr>
<th>Subject</th>
<th>Exam Date</th>
<th>Priority</th>
<th>🗑</th>
</tr>

<?php

$query = mysqli_query($conn,
"SELECT id, subject_name, exam_date, priority 
FROM subjects
WHERE user_id='$user_id'
ORDER BY exam_date ASC");

while($row = mysqli_fetch_assoc($query))
{
echo "<tr>

<td>".$row['subject_name']."</td>
<td>".$row['exam_date']."</td>
<td>Priority ".$row['priority']."</td>

<td>
<a class='delete-btn' href='delete_subject.php?id=".$row['id']."'>
Delete
</a>
</td>

</tr>";
}

?>

</table>

</div>

</div>

<h2 class="planner-title">Daily Study Plan</h2>

<div class="study-plan-box">

<table class="study-table">

<tr>
<th>Time</th>
<th>Subject / Task</th>
<th>Study Focus</th>
</tr>

<?php

$times = [
"8:00 - 9:00 AM",
"9:00 - 10:00 AM",
"10:00 - 11:00 AM",
"4:00 - 5:00 PM",
"6:00 - 7:00 PM"
];

$query = mysqli_query($conn,
"SELECT subject_name, priority 
FROM subjects
WHERE user_id='$user_id'
ORDER BY priority DESC");

$i = 0;

while($row = mysqli_fetch_assoc($query) AND $i < count($times))
{

$focus = "";

if($row['priority'] == 4){
    $focus = "Revise concepts + Practice important questions";
}
elseif($row['priority'] == 3){
    $focus = "Solve previous year exam papers";
}
elseif($row['priority'] == 2){
    $focus = "Read notes and summarize key points";
}
else{
    $focus = "Light revision and review";
}

echo "<tr>

<td>".$times[$i]."</td>

<td>".$row['subject_name']."</td>

<td>".$focus."</td>

</tr>";

$i++;

}

?>

</table>

</div>

<h2 class="quote-title">✨Today's Motivator Quote✨</h2>

<div class="quote-box">

<?php

$quotes = [
"Your brain is your power tool—charge it with effort!",
"Success is the sum of small efforts repeated daily.",
"Push yourself, because no one else will do it for you.",
"Dream big. Start small. Act now.",
"Focus on progress, not perfection.",
"Study hard today so tomorrow becomes easier.",
"Consistency today creates success tomorrow."
];

$randomQuote = $quotes[array_rand($quotes)];

echo "<p class='quote-text'>\"".$randomQuote."\"</p>";

?>

</div>

<h2 class="reminder-title">Study Reminders</h2>

<div class="reminder-box">

<ul class="reminder-list">

<li>💤Sleep 7+ hours before each exam</li>

<li>✏ Carry extra pen and ID on exam day</li>

<li>📚 Revise key concepts daily</li>

<li>🧠Practice important questions regularly</li>

<li>⏰Quiz yourself the night before exams</li>

</ul>

</div>
</body>
</html>