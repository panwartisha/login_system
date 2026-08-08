<?php
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Computer Guru Training Institute</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f9;
}

/* Header */

header{
    background:#0d6efd;
    color:white;
    padding:18px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
}

.logo{
    font-size:30px;
    font-weight:bold;
}

.logo span{
    color:#ffd43b;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:17px;
}

.admin-btn{
    background:#ffc107;
    color:black;
    padding:10px 20px;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
    transition:.3s;
}

.admin-btn:hover{
    background:white;
}

/* Banner */

.banner{

    width:100%;
    height:350px;

    background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
    url("https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1600");

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    color:white;
}

.banner h1{
    font-size:50px;
}

.banner p{
    margin-top:15px;
    font-size:20px;
}

/* Courses */

.title{
    text-align:center;
    margin:50px 0 20px;
    color:#0d6efd;
    font-size:35px;
}

        .container {
            width: 90%;
            margin: 40px auto;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .heading {
            font-size: 35px;
            color: #0d47a1;
        }

        .add-course-btn {
            background: #0d6efd;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: .3s;
        }

        .add-course-btn:hover {
            background: #003b99;
        }

        .course-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 30px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .content {
            padding: 20px;
        }

        .level {
            display: inline-block;
            background: #0d6efd;
            color: #fff;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .content h2 {
            color: #003366;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .short {
            color: #ff6600;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .desc {
            color: #666;
            line-height: 25px;
            margin-bottom: 20px;
        }

        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-weight: bold;
            color: #d55211;
        }

        .btn {
            display: block;
            text-align: center;
            background: #0d6efd;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 30px;
            transition: .3s;
        }

        .btn:hover {
            background: #003b99;
        }

        @media(max-width:768px){

            .top-bar{
                flex-direction: column;
                gap:15px;
            }

            .heading{
                text-align:center;
            }

        }


Responsive

@media(max-width:1000px){

.container{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:700px){

.container{

grid-template-columns:1fr;

}

header{

flex-direction:column;
gap:15px;

}

.banner h1{

font-size:35px;

}

}

</style>

</head>
<body>

<header>

<div class="logo">
Computer <span>Guru</span>
</div>

<nav>

<a href="login.php" class="admin-btn">Admin Login</a>

</nav>

</header>

<div class="banner">

<h1>Computer Guru Training Institute</h1>

<p>Learn Today's Skills For Tomorrow's Career</p>

</div>

<h1 class="title">Our Courses</h1>

<div class="container">

    <div class="course-box">

<?php

$sql = "SELECT * FROM course ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result))
{
?>

        <div class="card">

            <img src="uploads/<?php echo $row['course_image'];?>">

            <div class="content">

                <div class="level">
                    <?php echo $row['course_level'];?>
                </div>

                <h2>
                    <?php echo $row['course_name'];?>
                </h2>


                <p class="desc">
                    <?php echo substr($row['course_description'],0,120); ?>...
                </p>

                <div class="info">

                    <span>📅 <?php echo $row['course_duration']; ?></span>

                    <span> <?php echo $row['class_mode']; ?></span>

                </div>

                <a href="course_detail.php?id=<?php echo $row['id']; ?>" class="btn">
                    View Details
                </a>

            </div>

        </div>

<?php
}
?>

    </div>

</div>

</div>

</body>
</html>