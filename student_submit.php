<?php

include "db.php";

if(isset($_POST['submit']))
{
    $student_name=$_POST['student_name'];
    $email=$_POST['email'];
    $course=$_POST['course'];
    $course_duration=$_POST['course_duration'];
    $mobile=$_POST['mobile'];
    $address=$_POST['address'];

    $image=$_FILES['student_image']['name'];
    $tmp=$_FILES['student_image']['tmp_name'];

    move_uploaded_file($tmp,"uploads/".$image);

    $sql="INSERT INTO students(student_name,email,course,course_duration,mobile,student_image,address)
    VALUES('$student_name','$email','$course','$course_duration','$mobile','$image','$address')";

    if(mysqli_query($conn,$sql))
    {
        header("Location: show_students.php");
        exit();
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}
?>