<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM course WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $course_name = $_POST['course_name'];
    $course_short_name = $_POST['course_short_name'];
    $course_level = $_POST['course_level'];
    $course_duration = $_POST['course_duration'];
    $class_mode = $_POST['class_mode'];
    $course_description = $_POST['course_description'];

    $image = $row['course_image'];

    if($_FILES['course_image']['name']!="")
    {
        $image = $_FILES['course_image']['name'];
        $tmp = $_FILES['course_image']['tmp_name'];

        move_uploaded_file($tmp,"uploads/".$image);
    }

    $sql = "UPDATE course SET

    course_name='$course_name',
    course_short_name='$course_short_name',
    course_level='$course_level',
    course_duration='$course_duration',
    class_mode='$class_mode',
    course_description='$course_description',
    course_image='$image'

    WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: all_course.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Edit Course</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

.course-form{
    max-width:800px;
    margin:auto;
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
}

.row{
    display:flex;
    gap:20px;
}

.row .form-group{
    flex:1;
}

.update-btn{
    width:100%;
    padding:14px;
    background:#198754;
    color:#fff;
    border:none;
    border-radius:6px;
    font-size:18px;
    cursor:pointer;
}

.update-btn:hover{
    background:#157347;
}

.course-image{
    width:150px;
    height:100px;
    object-fit:cover;
    border-radius:8px;
    margin-bottom:15px;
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

<li>
<a href="show_students.php">
<i class="fa-solid fa-users"></i>
Show Students
</a>
</li>

<li>
<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>
</li>

</ul>

</div>

<div class="main">

<div class="course-form">

<h2 style="text-align:center;color:#0d6efd;">Edit Course</h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Course Name</label>

<input type="text" name="course_name"
value="<?php echo $row['course_name']; ?>" required>

</div>

<div class="form-group">

<label>Course Short Name</label>

<input type="text" name="course_short_name"
value="<?php echo $row['course_short_name']; ?>" required>

</div>

<div class="row">

<div class="form-group">

<label>Course Level</label>

<select name="course_level">

<option <?php if($row['course_level']=="Beginner") echo "selected"; ?>>Beginner</option>

<option <?php if($row['course_level']=="Intermediate") echo "selected"; ?>>Intermediate</option>

<option <?php if($row['course_level']=="Advanced") echo "selected"; ?>>Advanced</option>

</select>

</div>

<div class="form-group">

<label>Course Duration</label>

<select name="course_duration">

<option <?php if($row['course_duration']=="6 Month") echo "selected"; ?>>6 Month</option>

<option <?php if($row['course_duration']=="12 Month") echo "selected"; ?>>12 Month</option>

</select>

</div>

</div>

<div class="form-group">

<label>Class Mode</label>

<select name="class_mode">

<option <?php if($row['class_mode']=="Online Classes") echo "selected"; ?>>Online Classes</option>

<option <?php if($row['class_mode']=="Offline Classes") echo "selected"; ?>>Offline Classes</option>

</select>

</div>

<div class="form-group">

<label>Current Image</label><br>

<img src="uploads/<?php echo $row['course_image']; ?>" class="course-image">

</div>

<div class="form-group">

<label>Change Image</label>

<input type="file" name="course_image">

</div>

<div class="form-group">

<label>Course Description</label>

<textarea name="course_description" rows="5"><?php echo $row['course_description']; ?></textarea>

</div>

<button type="submit" name="update" class="update-btn">

Update Course

</button>

</form>

</div>

</div>

</div>

</body>

</html>