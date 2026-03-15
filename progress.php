<?php
session_start();
include "config.php";

$user_id = $_SESSION['user_id'];

if(isset($_POST['subject_id']))
{
$id = $_POST['subject_id'];

mysqli_query($conn,
"UPDATE subjects 
SET studied_today = NOT studied_today
WHERE id='$id' AND user_id='$user_id'");
}

$subjects = mysqli_query($conn,"SELECT * FROM subjects WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Study Progress</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="progress-container">

<h2 class="progress-title">Study Progress</h2>

<form method="POST">

<table class="progress-table">

<tr>
<th>Subject</th>
<th>Studied Today</th>
</tr>

<?php

$total = 0;
$studied = 0;

while($row = mysqli_fetch_assoc($subjects))
{
    $total++;

if($row['studied_today'] == 1)
$studied++;
?>

<tr>

<form method="POST">

<td><?php echo $row['subject_name']; ?></td>

<td>
<input type="checkbox"
name="subject_id"
value="<?php echo $row['id']; ?>"
onchange="this.form.submit()"
<?php if($row['studied_today']==1) echo "checked"; ?>>
</td>

</form>

</tr>
<?php
 } 
?>

</table>

<?php

$percentage = 0;

if($total > 0)
$percentage = round(($studied/$total) * 100);

?>

<p class="progress-text">

Today's Progress : <?php echo $percentage; ?>%

</p>

</div>

</div>