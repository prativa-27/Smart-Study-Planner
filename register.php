<?php
include "config.php";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $course = $_POST['course'];
    $goal = $_POST['goal'];

    $sql = "INSERT INTO users(name,email,password,course,goal)
            VALUES('$name','$email','$password','$course','$goal')";

    if(mysqli_query($conn,$sql)){
        echo "Registration Successful";
        header("Location: login.php");
    }
    else{
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1 class="register-title">Student Registration</h1>

<div class="register-container">

<div class="register-box">

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<label>Course</label>
<input type="text" name="course" placeholder="Example: BBA" required>

<label>Study Goal</label>

<select name="goal" required>
<option value="">Select Goal</option>
<option>Score above 60%</option>
<option>Score above 70%</option>
<option>Score above 80%</option>
<option>Score above 90%</option>
</select>

<button type="submit" name="register">Register</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>