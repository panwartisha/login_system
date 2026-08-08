<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course</title>
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#eef2f9;
    overflow-x:hidden;
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#0d6efd;
}

.wrapper{
    display:flex;
}

.main{
    margin-left:260px;
    width:calc(100% - 260px);
    padding:40px;
}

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
    color:#333;
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:16px;
    outline:none;
    transition:.3s;
}

input:focus,
select:focus,
textarea:focus{
    border-color:#0d6efd;
}

textarea{
    resize:none;
}

.row{
    display:flex;
    gap:20px;
}

.row .form-group{
    flex:1;
}

.button-group{
    display:flex;
    gap:15px;
    margin-top:20px;
}

.add-btn,
.view-btn{
    flex:1;
    text-align:center;
    padding:14px;
    border:none;
    border-radius:6px;
    font-size:18px;
    text-decoration:none;
    cursor:pointer;
}

.add-btn{
    background:#0d6efd;
    color:#fff;
}

.add-btn:hover{
    background:#084dbd;
}

.view-btn{
    background:#28a745;
    color:#fff;
    line-height:28px;
}

.view-btn:hover{
    background:#218838;
}

@media(max-width:768px){

    .container{
        width:100%;
    }

    .row{
        flex-direction:column;
        gap:0;
    }

}

.top-bar{
    width:90%;
    margin:25px auto 10px;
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

</style>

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

<li>
<a href="all_course.php">
<i class="fa-solid fa-book"></i>
Show All Courses
</a>
</li>

<li class="active">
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

        <div class="course-form">

            <h2>Add New Course</h2>

            <form action="submit.php" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Course Name</label>
                        <input type="text" name="course_name" placeholder="Enter Course Name" required>
                    </div>

                    <div class="form-group">
                        <label>Course Short Name</label>
                        <input type="text" name="course_short_name" placeholder="Example: ADCA, DCA, BCA" required>
                    </div>

                    <div class="row">

                        <div class="form-group">
                            <label>Course Level</label>
                            <select name="course_level" required>
                                <option value="">Select Level</option>
                                <option>Beginner</option>
                                <option>Intermediate</option>
                                <option>Advanced</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Course Duration</label>
                            <select name="course_duration" required>
                                <option value="">Select Duration</option>
                                <option>6 Month</option>
                                <option>12 Month</option>
                            </select>
                        </div>

                    </div>

                    <!-- Class Mode -->
                    <div class="form-group">
                        <label>Class Mode</label>
                        <select name="class_mode" required>
                            <option value="">Select Class Mode</option>
                            <option>Online Classes</option>
                            <option>Offline Classes</option>
                        </select>
                    </div>

                    <!-- Course Image -->
                    <div class="form-group">
                        <label>Course Image</label>
                        <input type="file" name="course_image" accept="image/*" required>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label>Course Description</label>
                        <textarea name="course_description" rows="6" placeholder="Write course description..."
                            required></textarea>
                    </div>

                    <div class="button-group">

                        <button type="submit" name="submit" class="add-btn">
                            Add Course
                        </button>

                    </div>

             </form>

        </div>

    </div>

</div>

</body>
</html>