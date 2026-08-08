<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM course ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Courses</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#eef2f9;
    overflow-x:hidden;
}

a{
    text-decoration:none;
}

ul{
    list-style:none;
}

.container{
    display:flex;
    min-height:100vh;
}
.sidebar{

    width:260px;
    background:linear-gradient(180deg,#0d6efd,#0a58ca,#084298);
    color:#fff;
    position:fixed;
    top:0;
    left:0;
    bottom:0;
    overflow:auto;
    transition:.4s;
    box-shadow:5px 0px 25px rgba(0,0,0,.15);

}

.sidebar ul{
    margin-top:25px;
}

.sidebar ul li{
    margin:8px 15px;
}

.sidebar ul li a{
    color:#fff;
    display:flex;
    align-items:center;
    padding:14px 18px;
    border-radius:12px;
    transition:.3s;
    font-size:16px;
    font-weight:500;
}

.sidebar ul li a i{

    width:30px;

    font-size:20px;

}

.sidebar ul li:hover a{

    background:#fff;

    color:#0d6efd;

    transform:translateX(6px);

}

.sidebar ul li.active a{

    background:#fff;

    color:#0d6efd;

}

.main{

    margin-left:260px;

    width:calc(100% - 260px);

    padding:35px;

}

h1{
    text-align:center;
    margin:30px;
    color:#0d6efd;
}

.course-container{
    width:100%;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.card{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    height:170px;
    object-fit:cover;
}

.content{
    padding:10px;
}

.content h2{
    font-size:24px;
    margin-bottom:15px;
    color:#0d6efd;
}

.info{
    display:flex;
    justify-content:space-between;
    margin:8px 0;
    font-size:15px;
}

.info b{
    width:40%;
}

.info span{
    width:60%;
}

.description{
     min-height:72px;
    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
    color:#555;
    
}

.btn{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.edit,
.delete{
    flex:1;
    text-align:center;
    padding:8px;
    border-radius:6px;
    color:#fff;
    font-size:15px;
    font-weight:600;
}

.edit{
    background:#198754;
}

.delete{
    background:#dc3545;
}

.back-btn{
    display:inline-block;
    background:#0d6efd;
    color:#fff;
    text-decoration:none;
    padding:10px 20px;
    border-radius:6px;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

.back-btn:hover{
    background:#084298;
    transform:translateY(-2px);
}

@media(max-width:900px){

.container{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:600px){

.container{

grid-template-columns:1fr;

}

}
</style>

</head>

<body>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Dashboard</title>

<!-- <link rel="stylesheet" href="style.css"> -->

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="container">

<!---------------- Sidebar ---------------->

<div class="sidebar">

<ul>

<li>
<a href="dashboard.php">
<i class="fa-solid fa-house"></i>
Dashboard
</a>
</li>

<li class="active">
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

<li >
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

<h1>All Courses</h1>

<div class="course-container">

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="card">

<img src="uploads/<?php echo $row['course_image']; ?>">

<div class="content">

<h2><?php echo $row['course_name']; ?></h2>

<div class="info">
    <b>Short Name :</b>
    <span><?php echo $row['course_short_name']; ?></span>
</div>

<div class="info">
    <b>Level :</b>
    <span><?php echo $row['course_level']; ?></span>
</div>

<div class="info">
    <b>Duration :</b>
    <span><?php echo $row['course_duration']; ?> Months</span>
</div>

<div class="info">
    <b>Mode :</b>
    <span><?php echo $row['class_mode']; ?></span>
</div>

<p class="description">
    <?php echo $row['course_description']; ?>
</p>

<div class="btn">

<a href="edit_course.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>

<a href="delete_course.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Delete this Course?')">Delete</a>

</div>

</div>

</div>

<?php

}

?>

</div>
</div>

</body>
</html>

</body>
</html>