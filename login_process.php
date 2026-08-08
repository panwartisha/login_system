<?php
session_start();
include "db.php";

if(isset($_POST['login']))
{
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['password'] = $row['password'];

        header("Location: dashboard.php");
        exit();
    }
    else
    {
        echo "<script>
                alert('Invalid Username or Password');
                window.location='login.php';
              </script>";
    }
}
else
{
    header("Location: login.php");
}
?>