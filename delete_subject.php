<?php

include "config.php";

if(isset($_GET['id']))
{
$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM subjects WHERE id='$id'");
}

header("Location: study_planner.php");

?>