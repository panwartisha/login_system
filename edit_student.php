<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $student_name = $_POST['student_name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $course_duration = $_POST['course_duration'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];

    $image = $row['student_image'];

    if($_FILES['student_image']['name']!="")
    {
        $image = $_FILES['student_image']['name'];
        $tmp = $_FILES['student_image']['tmp_name'];

        move_uploaded_file($tmp,"uploads/".$image);
    }

    $sql = "UPDATE students SET

    student_name='$student_name',
    email='$email',
    course='$course',
    course_duration='$course_duration',
    mobile='$mobile',
    address='$address',
    student_image='$image'

    WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: show_students.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Student</title>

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

.student-photo{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:15px;
}

</style>

</head>

<body>

<div class="container">

<div class="sidebar">

<ul>

<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>

<li><a href="all_course.php"><i class="fa-solid fa-book"></i> Show All Courses</a></li>

<li><a href="add_course.php"><i class="fa-solid fa-book-medical"></i> Add Course</a></li>

<li><a href="add_student.php"><i class="fa-solid fa-user-plus"></i> Add Student</a></li>

<li class="active"><a href="show_students.php"><i class="fa-solid fa-users"></i> Show Students</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

</div>

<div class="main">

<div class="course-form">

<h2 style="text-align:center;color:#0d6efd;">Edit Student</h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Student Name</label>

<input type="text" name="student_name"
value="<?php echo $row['student_name']; ?>">

</div>

<div class="form-group">

<label>Email</label>

<input type="email" name="email"
value="<?php echo $row['email']; ?>">

</div>

<div class="row">

<div class="form-group">

<label>Course</label>

<select name="course">

<?php

$courses=mysqli_query($conn,"SELECT course_name FROM course");

while($c=mysqli_fetch_assoc($courses))
{
?>

<option value="<?php echo $c['course_name']; ?>"

<?php

if($row['course']==$c['course_name']) echo "selected";

?>

>

<?php echo $c['course_name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Duration</label>

<select name="course_duration">

<option <?php if($row['course_duration']=="6 Month") echo "selected"; ?>>6 Month</option>

<option <?php if($row['course_duration']=="12 Month") echo "selected"; ?>>12 Month</option>

</select>

</div>

</div>

<div class="form-group">

<label>Mobile</label>

<input type="text" name="mobile"
value="<?php echo $row['mobile']; ?>">

</div>

<div class="form-group">

<label>Current Photo</label><br>

<img src="uploads/<?php echo $row['student_image']; ?>" class="student-photo">

</div>

<div class="form-group">

<label>Change Photo</label>

<input type="file" name="student_image">

</div>

<div class="form-group">

<label>Address</label>

<textarea name="address" rows="4"><?php echo $row['address']; ?></textarea>

</div>

<button class="update-btn" name="update">

Update Student

</button>

</form>

</div>

</div>

</div>

</body>

</html>