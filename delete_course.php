<?php

include "db.php";

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Course ki image ka naam nikalo
    $result = mysqli_query($conn, "SELECT course_image FROM course WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);

    // Image delete karo
    if($row)
    {
        $image = "uploads/" . $row['course_image'];

        if(file_exists($image))
        {
            unlink($image);
        }
    }

    // Course delete karo
    $delete = mysqli_query($conn, "DELETE FROM course WHERE id='$id'");

    if($delete)
    {
        header("Location: all_course.php");
        exit();
    }
    else
    {
        echo "Course Delete Failed!";
    }
}
else
{
    header("Location: all_course.php");
    exit();
}

?>