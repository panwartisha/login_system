<?php

include "db.php";

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Student ki image ka naam nikalo
    $result = mysqli_query($conn, "SELECT student_image FROM students WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);

    // Image delete karo
    if($row)
    {
        $image = "uploads/" . $row['student_image'];

        if(file_exists($image))
        {
            unlink($image);
        }
    }

    // Student record delete karo
    $delete = mysqli_query($conn, "DELETE FROM students WHERE id='$id'");

    if($delete)
    {
        header("Location: show_students.php");
        exit();
    }
    else
    {
        echo "Student Delete Failed!";
    }
}
else
{
    header("Location: show_students.php");
    exit();
}

?>