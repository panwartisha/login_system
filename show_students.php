<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Show Students</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

.student-table{
    width:100%;
    margin-top:30px;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.student-table table{
    width:100%;
    border-collapse:collapse;
}

.student-table th{
    background:#0d6efd;
    color:#fff;
    padding:15px;
}

.student-table td{
    padding:5px;
    text-align:center;
    border-bottom:1px solid #eee;
}

.student-table img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:50%;
}

.edit{
    background:#198754;
    color:#fff;
    padding:5px 10px;
    text-decoration:none;
    border-radius:5px;
}

.delete{
    background:#dc3545;
    color:#fff;
    padding:5px 10px;
    text-decoration:none;
    border-radius:5px;

}

</style>

</head>

<body>

<div class="container">

<!-- Sidebar -->

<div class="sidebar">

<ul>

<li>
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

<li class="active">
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

<!-- Main -->

<div class="main">

<div class="header">

<div>
<h1>Show Students</h1>
<p>Student Records</p>
</div>

<div class="header-right">

<i class="fa-solid fa-bell"></i>

<i class="fa-solid fa-envelope"></i>

<i class="fa-solid fa-circle-user"></i>

</div>

</div>

<div class="student-table">

<table>

<tr>

<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Duration</th>
<th>Mobile</th>
<th>Address</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="uploads/<?php echo $row['student_image']; ?>">
</td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['course']; ?></td>

<td><?php echo $row['course_duration']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['address']; ?></td>

<td>

<a class="edit" href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete_student.php?id=<?php echo $row['id']; ?>"
   class="delete"
   onclick="return confirm('Are you sure you want to delete this student?')">
    Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>