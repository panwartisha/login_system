<?php
include "db.php";

// Total Courses
$course = mysqli_query($conn,"SELECT COUNT(*) AS total FROM course");
$courseData = mysqli_fetch_assoc($course);

// Total Students
$student = mysqli_query($conn,"SELECT COUNT(*) AS total FROM students");
$studentData = mysqli_fetch_assoc($student);
?>


<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Dashboard</title>

<link rel="stylesheet" href="style.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="container">

<!---------------- Sidebar ---------------->

<div class="sidebar">

<ul>

<li class="active">
<a href="dashboard.php">
<i class="fa-solid fa-house"></i>
Dashboard
</a>
</li>

<li>
<a href="all_course.php">
<i class="fa-solid fa-book"></i>
Show All Courses
</a>
</li>

<li>
<a href="add_course.php">
<i class="fa-solid fa-book-medical"></i>
Add Course
</a>
</li>

<li>
<a href="add_student.php">
<i class="fa-solid fa-user-plus"></i>
Add Student
</a>
</li>

<li class="">
<a href="show_students.php">
<i class="fa-solid fa-users"></i>
Show Students
</a>
</li>

<li>
    <a href="logout.php" onclick="return confirm('Are you sure you want to logout?')">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>
</li>

</ul>

</div>

<div class="main">

<!------------- Header ------------->

<div class="header">

<div>

<h1>Welcome
</h1>

<p>Dashboard</p>

</div>

<div class="header-right">

<i class="fa-solid fa-bell"></i>

<i class="fa-solid fa-envelope"></i>

<i class="fa-solid fa-circle-user"></i>

</div>


</div>

<div class="cards">

<div class="card">
<h2><?php echo $courseData['total']; ?></h2>
<p>Total Courses</p>
</div>

<div class="card">
<h2><?php echo $studentData['total']; ?></h2>
<p>Total Students</p>
</div>

<div class="card">
<h2>45</h2>
<p>Testimonials</p>
</div>

<div class="card">
<h2>05</h2>
<p>Teachers</p>
</div>

</div>
</div>

</body>
</html>