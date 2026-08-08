<?php
include "db.php";

if(isset($_POST['submit']))
{
    $course_name = $_POST['course_name'];
    $course_short_name = $_POST['course_short_name'];
    $course_level = $_POST['course_level'];
    $course_duration = $_POST['course_duration'];
    $class_mode = $_POST['class_mode'];
    $course_description = $_POST['course_description'];

    // Image Upload
    $image = $_FILES['course_image']['name'];
    $temp = $_FILES['course_image']['tmp_name'];

    // uploads folder create if not exists
    if(!is_dir("uploads"))
    {
        mkdir("uploads");
    }

    $new_image = time() . "_" . $image;

    move_uploaded_file($temp, "uploads/" . $new_image);

    // Insert Query
    $sql = "INSERT INTO courses
    (course_name, course_short_name, course_level, course_duration, class_mode, course_description, course_image)
    VALUES
    (
    '$course_name',
    '$course_short_name',
    '$course_level',
    '$course_duration',
    '$class_mode',
    '$course_description',
    '$new_image'
    )";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>
            alert('Course Added Successfully!');
            window.location='show.php';
        </script>";
    }
    else
    {
        echo "<script>
            alert('Error: ".mysqli_error($conn)."');
            window.history.back();
        </script>";
    }
}

mysqli_close($conn);
?>